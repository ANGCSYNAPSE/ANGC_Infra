<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Every JSON reply from a payment POST must carry the rotated CSRF token.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * CodeIgniter regenerates the CSRF hash on every POST it accepts (Security
 * $regenerate = true). A reply that omits the new hash leaves the page holding
 * a spent one, and the member's NEXT action dies with "The action you requested
 * is not allowed" — with no way forward but a reload that loses the purchase.
 *
 * It was reached by doing nothing unusual at all: opening the Razorpay window
 * and closing it without paying fired the abandon POST, which rotated the token
 * and threw the reply away. Press Pay Now again, or submit the bank-transfer
 * form, and the purchase was dead.
 *
 * So this is a CONTRACT, not a detail: every exit from these endpoints hands
 * back a usable token. The test reads the real source of each method and
 * checks each setJSON() payload for itself, because the failure mode is a
 * single early `return` added later that quietly forgets.
 */
final class PaymentCsrfContractTest extends CIUnitTestCase
{
    /** Endpoints reached by POST from the purchase and pay-now pages. */
    private const CSRF_PROTECTED_POST_ENDPOINTS = [
        'initiateGatewayPayment',
        'gatewayAbandon',
        'topupInitiate',
        'topupCallback',
        'topupManual',
    ];

    /** The source text of one method, from the file on disk. */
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

    /**
     * Every `setJSON([...])` payload in the given source, as raw text.
     * Scanned with balanced brackets rather than a regex, so a payload
     * containing arrays or calls is still captured whole.
     *
     * @return list<string>
     */
    private static function jsonPayloads(string $source): array
    {
        $payloads = [];
        $offset   = 0;

        while (($start = strpos($source, 'setJSON(', $offset)) !== false) {
            $i     = $start + strlen('setJSON(');
            $depth = 1;
            $len   = strlen($source);

            while ($i < $len && $depth > 0) {
                $c = $source[$i];
                if ($c === '(' || $c === '[') {
                    $depth++;
                } elseif ($c === ')' || $c === ']') {
                    $depth--;
                }
                $i++;
            }

            $payloads[] = substr($source, $start, $i - $start);
            $offset     = $i;
        }

        return $payloads;
    }

    public static function endpointProvider(): array
    {
        return array_map(static fn ($m) => [$m], self::CSRF_PROTECTED_POST_ENDPOINTS);
    }

    /**
     * @dataProvider endpointProvider
     */
    public function testEveryJsonReplyCarriesAFreshCsrfToken(string $method): void
    {
        $payloads = self::jsonPayloads(self::methodSource($method));

        $this->assertNotEmpty($payloads, "{$method} should answer with JSON");

        foreach ($payloads as $i => $payload) {
            $this->assertMatchesRegularExpression(
                '/csrf/i',
                $payload,
                "{$method}: reply #{$i} returns no CSRF token, so the page that receives it "
                . "is left holding a spent one and the member's next click fails with "
                . '"The action you requested is not allowed".' . "\n\n" . $payload
            );
        }
    }

    /**
     * The recovery route for the one case the contract above cannot cover: a
     * POST whose reply never arrived. The token is spent either way, so the
     * page has to be able to ask for the current one.
     */
    public function testARecoveryEndpointExistsForAPageThatLostItsToken(): void
    {
        $this->assertTrue(
            method_exists(PaymentController::class, 'csrfToken'),
            'A page that misses a reply has no other way back to a working token.'
        );

        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertMatchesRegularExpression(
            '/csrf-token.*PaymentController::csrfToken/',
            $routes,
            'The recovery endpoint must be routed, or it cannot be reached.'
        );

        // GET only: fetching a token must never itself rotate one.
        $this->assertMatchesRegularExpression(
            '/\$routes->get\s*\(\s*\'csrf-token\'/',
            $routes,
            'Reading the token must not be a POST, which would rotate what it reports.'
        );
    }

    /**
     * The abandon call fires when a member closes the Razorpay window without
     * paying — the single most ordinary way to reach this bug.
     */
    public function testTheAbandonCallOnThePurchasePageConsumesItsReply(): void
    {
        $view = file_get_contents(APPPATH . 'Views/properties/purchase.php');

        $start = strpos($view, "site_url('payments/gateway-abandon')");
        $this->assertNotFalse($start, 'The abandon call should still exist.');

        // The chain that follows the fetch, up to the end of the statement.
        $tail = substr($view, $start, 800);

        // Deliberately narrow. `refreshCsrf(` with an argument means the PARSED
        // REPLY was fed back into the form. A bare refreshCsrfFromServer() in
        // the catch is the fallback for a reply that never came, and must not
        // be mistaken for the reply actually being consumed — which is the
        // difference between fixed and still broken.
        $this->assertMatchesRegularExpression(
            '/\brefreshCsrf\(\s*[A-Za-z_$]/',
            $tail,
            'The abandon POST rotates the CSRF token, so its reply must be read and '
            . 'the form updated — otherwise closing the payment window without paying '
            . 'breaks the very next Pay Now or Bank Transfer submission.'
        );

        $this->assertStringContainsString(
            'r.json(',
            $tail,
            'The reply has to be parsed before the token can be taken out of it.'
        );
    }
}
