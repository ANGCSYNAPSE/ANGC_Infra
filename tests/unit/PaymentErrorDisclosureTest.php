<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Nothing technical reaches the member when a payment fails.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * A failed purchase used to show the buyer the gateway's raw reply:
 *
 *     Error: Payment gateway error: Amount exceeds maximum amount allowed.
 *     {"http_code":400,"rzp_code":"BAD_REQUEST_ERROR", ... "raw_body":"{\"error\" ...
 *
 * It came from a `debug` key that every failure path attached to its JSON and
 * the page rendered as a footnote — to everyone, not just to a developer. One
 * path put the first eight characters of the live API key in it.
 *
 * The detail is not lost: _rzpLog() writes every failure to
 * writable/logs/razorpay-debug.log in full, and admins keep gateway-diag.
 * Only the buyer's copy is trimmed to a sentence.
 */
final class PaymentErrorDisclosureTest extends CIUnitTestCase
{
    /** Methods that answer a member's payment attempt. */
    private const MEMBER_FACING_PAYMENT_ENDPOINTS = [
        'initiateGatewayPayment',
        'gatewayAbandon',
        'topupInitiate',
        'topupCallback',
        'topupManual',
    ];

    private static function methodSource(string $method): string
    {
        $r     = (new ReflectionClass(PaymentController::class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice(
            $lines,
            $r->getStartLine() - 1,
            $r->getEndLine() - $r->getStartLine() + 1
        ));
    }

    public static function endpointProvider(): array
    {
        return array_map(static fn ($m) => [$m], self::MEMBER_FACING_PAYMENT_ENDPOINTS);
    }

    /**
     * @dataProvider endpointProvider
     */
    public function testNoDebugPayloadIsSentToTheBrowser(string $method): void
    {
        $this->assertStringNotContainsString(
            "'debug'",
            self::methodSource($method),
            "{$method} attaches a debug payload to its reply. That payload is rendered "
            . 'to the member, so gateway internals — and on one path the API key prefix — '
            . 'end up on screen. Log it with _rzpLog() instead.'
        );
    }

    /**
     * @dataProvider endpointProvider
     */
    public function testExceptionMessagesAreNotHandedToTheMember(string $method): void
    {
        $source = self::methodSource($method);

        $this->assertDoesNotMatchRegularExpression(
            "/'message'\s*=>[^,\n]*\\\$e->getMessage\(\)/",
            $source,
            "{$method} puts a raw exception message in a member-facing reply. "
            . 'It says nothing useful to them and can disclose internals; log it instead.'
        );
    }

    /**
     * The gateway's own wording must be translated, never concatenated. The
     * reported error was literally the description Razorpay returned.
     */
    public function testTheGatewayDescriptionIsNeverConcatenatedIntoAMessage(): void
    {
        $source = self::methodSource('initiateGatewayPayment');

        $this->assertStringNotContainsString(
            'Payment gateway error: ',
            $source,
            'The gateway description was pasted straight into the member-facing message.'
        );

        // The decoded description may still be READ — it is what the friendly
        // mapper switches on, and what the log line records.
        $this->assertStringContainsString(
            '_rzpFriendlyError(',
            $source,
            'Gateway rejections must go through the friendly-message mapper.'
        );
    }

    /**
     * The purchase page must not render a debug footnote even if one ever
     * reappears in a reply — belt as well as braces, since the page is the
     * thing the member actually looks at.
     */
    public function testThePurchasePageRendersNoDebugFootnote(): void
    {
        $view = file_get_contents(APPPATH . 'Views/properties/purchase.php');

        $this->assertStringNotContainsString(
            'result.debug',
            $view,
            'The page still renders a debug footnote, which is how the raw gateway '
            . 'JSON reached the member in the first place.'
        );
    }
}
