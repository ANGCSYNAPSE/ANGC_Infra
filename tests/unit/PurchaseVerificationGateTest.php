<?php

namespace Tests\Unit;

use App\Controllers\AuthController;
use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * "See everything, verify to act" for the purchase page and referral links.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * Unverified members (incl. brokers, whose registration is free) can BROWSE the
 * purchase units and SEE their referral codes, but:
 *   - they cannot purchase until verified (client IS_ACTIVATED gate + a server
 *     guard in createPayment, so a crafted POST cannot bypass it); and
 *   - their referral links are shown but inactive — a signup made under an
 *     unverified member sponsor is refused at registration.
 */
final class PurchaseVerificationGateTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testUnverifiedBrokersSeeTheUnitsButCannotPurchase(): void
    {
        $view = file_get_contents(APPPATH . 'Views/properties/purchase.php');

        // Activation flag + the units card no longer hidden from brokers.
        // Investors may buy before approval; everyone else must be activated (the same rule the server applies).
        $this->assertStringContainsString("const IS_ACTIVATED         = <?= (strtolower((string) session()->get('broker_investor')) === 'investor'", $view);
        $this->assertStringContainsString("['0','1','2','5']", $view);
        $this->assertStringNotContainsString("if (!IS_BROKER || (IS_BROKER && HAS_PAID_INITIAL))\n        document.getElementById('purchaseUnitsCard')", $view);
        // Both purchase entry points gate on activation and send to the profile.
        $this->assertStringContainsString('if (!IS_ACTIVATED) {', $view);
        $this->assertStringContainsString("if (!IS_ACTIVATED && type !== 'registration') {", $view);
        // Both show the verify popup (same look as the dashboard), not an alert.
        $this->assertSame(2, substr_count($view, 'showVerifyProfilePopup();'));
        $this->assertStringContainsString('function showVerifyProfilePopup()', $view);
        $this->assertStringNotContainsString("alert('Please complete and verify your profile", $view);
        // The Broker Registration card is removed from the purchase page.
        $this->assertStringNotContainsString('id="brokerRegistrationCard"', $view);
    }

    public function testTheServerRefusesAnUnverifiedPurchase(): void
    {
        $src = self::method(PaymentController::class, 'createPaymentSubmit');

        $this->assertStringContainsString("in_array((string) (\$user['verified'] ?? '0'), ['0', '1', '2', '5'], true)", $src);
        $this->assertStringContainsString('complete and verify your profile before making a purchase', $src);
    }

    public function testReferralLinksAreGatedUntilTheOwnerVerifies(): void
    {
        $profile = file_get_contents(APPPATH . 'Views/profile/index.php');

        $this->assertStringContainsString('Verify your profile to activate these links.', $profile);
        $this->assertStringContainsString("!\$isVerified ? 'opacity:.6;pointer-events:none;' : ''", $profile);
    }

    public function testSignupUnderAnUnverifiedSponsorIsRefused(): void
    {
        $src = self::method(AuthController::class, 'registerref');

        $this->assertStringContainsString("in_array((string) (\$sponsorRow['verified'] ?? '0'), ['0', '1', '2', '5'], true)", $src);
        $this->assertStringContainsString('This referral link is not active yet', $src);
        // Admin / company sponsors are unaffected (only 'user' role sponsors gate).
        $this->assertStringContainsString("find(\$sponsorRow['role_id'])['name'] ?? '')) === 'user'", $src);
    }
}
