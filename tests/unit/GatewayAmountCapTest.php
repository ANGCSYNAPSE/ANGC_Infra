<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The per-transaction ceiling, and what the member is told when they hit it.
 *
 * Razorpay refuses a single order above the account's cap with
 * 400 "Amount exceeds maximum amount allowed." That reached buyers verbatim,
 * with the raw JSON error body attached — and it was reached by ORDINARY use,
 * because Full Payment charges the whole total by default.
 */
final class GatewayAmountCapTest extends CIUnitTestCase
{
    private PaymentController $controller;

    protected function setUp(): void
    {
        parent::setUp();
        helper('razorpay');

        // The constructor builds models (and therefore a DB connection); none
        // of the methods under test touch them.
        $this->controller = (new ReflectionClass(PaymentController::class))
            ->newInstanceWithoutConstructor();
    }

    /** Call a private/protected method under test. */
    private function call(string $method, array $args = [])
    {
        $m = (new ReflectionClass(PaymentController::class))->getMethod($method);
        $m->setAccessible(true);

        return $m->invokeArgs($this->controller, $args);
    }

    public function testCapIsAPositiveRupeeAmount(): void
    {
        $cap = rzp_max_order_amount();

        $this->assertIsInt($cap);
        $this->assertGreaterThan(0, $cap, 'A cap of zero would block every online payment.');
        // Sanity: the cap is in RUPEES. Reading a paise value here would let
        // amounts 100x too large through to the gateway.
        $this->assertLessThanOrEqual(100000000, $cap);
    }

    public function testAmountsAreClassifiedAgainstTheCap(): void
    {
        $cap = rzp_max_order_amount();

        $this->assertFalse(rzp_amount_exceeds_cap($cap - 1));
        $this->assertFalse(rzp_amount_exceeds_cap($cap), 'The cap itself must be payable.');
        $this->assertTrue(rzp_amount_exceeds_cap($cap + 1));
    }

    /**
     * The real failure from the logs: a 9-unit Full Payment basket at
     * ₹1,10,000/unit is ₹9,90,000, which the gateway rejected every time.
     */
    public function testTheNineUnitFullPaymentBasketIsRecognisedAsOverTheCap(): void
    {
        $basket = 9 * 110000;

        $this->assertTrue(
            rzp_amount_exceeds_cap($basket),
            'A ₹9,90,000 basket must be caught before the gateway sees it.'
        );
    }

    /** The plan initials that are NOT member-chosen must never reach the cap. */
    public static function fixedInitialProvider(): array
    {
        return [
            'Part Pay 1-3 units'  => [21000],
            'Part Pay 4-6 units'  => [31000],
            'Part Pay 7+ units'   => [91000],
            'Company Instl. DP 1-3 units' => [21000],
            'Company Instl. DP 4-6 units' => [33000],
            'Company Instl. DP 7+ units'  => [91000],
            '90-Day Plan initial' => [91000],
            'Broker registration' => [5100],
        ];
    }

    /** @dataProvider fixedInitialProvider */
    public function testFixedPlanInitialsAreAlwaysPayableOnline(int $initial): void
    {
        $this->assertFalse(
            rzp_amount_exceeds_cap($initial),
            "A fixed plan initial of ₹{$initial} must always be chargeable online."
        );
    }

    /**
     * Indian grouping, matching the `toLocaleString('en-IN')` the same pages
     * use for every other figure. A member must not be shown ₹500,000 in one
     * sentence and ₹5,00,000 in the next.
     */
    public static function rupeeFormatProvider(): array
    {
        return [
            'zero'                => [0.0,        '₹0'],
            'hundreds'            => [100.0,      '₹100'],
            'thousands'           => [21000.0,    '₹21,000'],
            'ninety-one thousand' => [91000.0,    '₹91,000'],
            'one lakh ten'        => [110000.0,   '₹1,10,000'],
            'five lakh (the cap)' => [500000.0,   '₹5,00,000'],
            'nine lakh ninety'    => [990000.0,   '₹9,90,000'],
            'one crore'           => [10000000.0, '₹1,00,00,000'],
            'rounds paise up'     => [21000.6,    '₹21,001'],
        ];
    }

    /** @dataProvider rupeeFormatProvider */
    public function testRupeesAreFormattedForDisplay(float $amount, string $expected): void
    {
        $this->assertSame($expected, $this->call('_inr', [$amount]));
    }

    // ── What the member is told when the gateway refuses ──────────────────

    /**
     * The bug as reported: the gateway's own wording, the http code and the
     * raw JSON body all reached the buyer. Nothing technical may survive into
     * the message — it belongs in razorpay-debug.log, which still gets it.
     */
    public function testGatewayErrorsNeverLeakTechnicalDetailToTheMember(): void
    {
        $leaky = [
            [400, 'BAD_REQUEST_ERROR', 'Amount exceeds maximum amount allowed.'],
            [400, 'BAD_REQUEST_ERROR', 'The api key provided is invalid'],
            [401, 'BAD_REQUEST_ERROR', 'Authentication failed'],
            [500, 'SERVER_ERROR',      'The server encountered an error'],
            [400, '',                  ''],
        ];

        foreach ($leaky as [$http, $code, $desc]) {
            $msg = $this->call('_rzpFriendlyError', [$http, $code, $desc]);

            $this->assertIsString($msg);
            $this->assertNotSame('', $msg);
            $this->assertStringNotContainsStringIgnoringCase('BAD_REQUEST_ERROR', $msg);
            $this->assertStringNotContainsStringIgnoringCase('SERVER_ERROR', $msg);
            $this->assertStringNotContainsStringIgnoringCase('api key', $msg);
            $this->assertStringNotContainsStringIgnoringCase('http', $msg);
            $this->assertStringNotContainsString('{', $msg, 'No raw JSON in a member-facing message.');
            $this->assertStringNotContainsString((string) $http, $msg);
        }
    }

    /**
     * The one 400 the member can act on keeps a specific message: it names the
     * limit and the way round it. A generic "please try again" would send them
     * in a loop that cannot succeed.
     */
    public function testTheAmountCeilingIsExplainedSpecifically(): void
    {
        $msg = $this->call('_rzpFriendlyError', [400, 'BAD_REQUEST_ERROR', 'Amount exceeds maximum amount allowed.']);

        $this->assertStringContainsString($this->call('_inr', [(float) rzp_max_order_amount()]), $msg);
        $this->assertStringContainsStringIgnoringCase('bank transfer', $msg);
    }

    public function testTransientGatewayFailuresInviteARetry(): void
    {
        $this->assertStringContainsStringIgnoringCase(
            'try again',
            $this->call('_rzpFriendlyError', [503, 'SERVER_ERROR', 'service unavailable'])
        );
        $this->assertStringContainsStringIgnoringCase(
            'try again',
            $this->call('_rzpFriendlyError', [429, '', 'too many requests'])
        );
    }

    /**
     * A credentials problem is ours, not the member's. They must be pointed at
     * a route that works rather than told to keep retrying one that cannot.
     */
    public function testCredentialFailuresPointTheMemberElsewhere(): void
    {
        $msg = $this->call('_rzpFriendlyError', [401, 'BAD_REQUEST_ERROR', 'Authentication failed']);

        $this->assertStringContainsStringIgnoringCase('bank transfer', $msg);
        $this->assertStringNotContainsStringIgnoringCase('credential', $msg);
        $this->assertStringNotContainsStringIgnoringCase('authentication', $msg);
    }
}
