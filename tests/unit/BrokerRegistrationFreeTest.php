<?php

namespace Tests\Unit;

use App\Controllers\AuthController;
use App\Controllers\ProfileController;
use App\Controllers\SettingController;
use App\Controllers\UserController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Free broker registration + the credit-note block being liftable by an admin.
 *
 * ── THE BUGS / CHANGES THESE GUARD ───────────────────────────────────────────
 * 1. A credit-note-expired broker was blocked (is_blocked_for_cn = 1) with NO
 *    code anywhere that cleared it — so "activating" the account from admin
 *    changed only `status` and the login still refused them (Gitesh's case).
 *    Every admin activation path now also clears the flag.
 * 2. The login block quoted a fixed ₹8,100 penalty — the legacy broker
 *    registration fee. Registration is free now, so that figure is removed.
 * 3. Broker registration fee can be 0 (free): the setting accepts 0, the
 *    reader honours 0, and a Broker who completes their profile is activated
 *    (verified = 3) without any payment.
 */
final class BrokerRegistrationFreeTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    // ── Credit-note block is liftable ──────────────────────────────────────

    public function testEveryAdminActivationPathClearsTheCreditNoteBlock(): void
    {
        $this->assertStringContainsString("\$upd['is_blocked_for_cn'] = 0;", self::method(UserController::class, 'setStatus'));
        $this->assertStringContainsString("'is_blocked_for_cn' => 0,", self::method(UserController::class, 'verifyUser'));
        $this->assertStringContainsString("\$updateData['is_blocked_for_cn'] = 0;", self::method(UserController::class, 'updateUser'));
    }

    public function testTheLoginBlockNoLongerQuotesTheStalePenaltyAmount(): void
    {
        $src = self::method(AuthController::class, 'authenticate');

        $this->assertStringContainsString('blocked due to an expired credit note', $src);
        $this->assertStringNotContainsString('8100', $src, 'the stale legacy-fee figure must be gone');
    }

    // ── Fee can be 0 (free registration) ───────────────────────────────────

    public function testTheFeeSettingAcceptsZero(): void
    {
        $src = self::method(SettingController::class, 'updateBrokerFee');

        $this->assertStringContainsString("'broker_registration_fee' => 'required|is_natural'", $src);
        $this->assertStringNotContainsString('greater_than_equal_to[100]', $src, 'the ₹100 floor is removed');
    }

    public function testTheFeeReaderHonoursZero(): void
    {
        $src = self::method(UserController::class, 'list'); // cheap touch to ensure class loads
        $this->assertIsString($src);

        $reader = self::method(\App\Controllers\PaymentController::class, 'getBrokerRegFee');
        $this->assertStringContainsString('(int)$row[\'value\'] >= 0', $reader, '0 must be honoured, not treated as "unset"');
    }

    public function testAFreeBrokerIsActivatedOnProfileCompletionWithoutPayment(): void
    {
        $src = self::method(ProfileController::class, 'update');

        $this->assertStringContainsString('$regIsFree = $isBroker && $this->brokerRegistrationIsFree();', $src);
        $this->assertStringContainsString('statusAfterProfileSave((int) $user[\'verified\'], $regIsFree)', $src);
        // Free broker → verified 3 (active), not 2 (payment pending).
        $this->assertSame(3, \App\Models\UserModel::statusAfterProfileSave(2, true));
        $this->assertSame(2, \App\Models\UserModel::statusAfterProfileSave(2, false));
        // …and only an account ready to pay is sent to the payment page.
        $this->assertStringContainsString("redirect()->to(\$statusNow === '2' ? '/properties/purchase' : '/profile')", $src);

        $helper = self::method(ProfileController::class, 'brokerRegistrationIsFree');
        $this->assertStringContainsString("getSetting('broker_registration_fee')", $helper);
        $this->assertStringContainsString('(int) $val === 0', $helper);
    }

    // ── Purchase page shows FREE, not a ₹ charge ───────────────────────────

    public function testThePurchasePageUsesTheServerFeeAndShowsFreeWhenZero(): void
    {
        $view = file_get_contents(APPPATH . 'Views/properties/purchase.php');

        // The fee is no longer hardcoded 5100 — it comes from the controller.
        $this->assertStringNotContainsString('const BROKER_REG_FEE       = 5100;', $view);
        $this->assertStringContainsString('const BROKER_REG_FEE       = <?= (int) ($brokerRegFee ?? 5100) ?>;', $view);
        // The Broker Registration "Pay & Activate" card is removed — an unverified
        // broker browses the units and is shown the verify popup on purchase.
        $this->assertStringNotContainsString('id="brokerRegistrationCard"', $view);
        $this->assertStringNotContainsString('Pay &amp; Activate', $view);
        $this->assertStringContainsString('function showVerifyProfilePopup()', $view);

        // The controller feeds the real fee, honouring 0.
        $src = self::method(\App\Controllers\PropertyController::class, 'currentBrokerRegFee');
        $this->assertStringContainsString("getSetting('broker_registration_fee')", $src);
        $this->assertStringContainsString('(int) $val >= 0', $src);
    }

    public function testTheProfileAccountStatusDoesNotDemandPaymentFromBrokers(): void
    {
        $profile = file_get_contents(APPPATH . 'Views/profile/index.php');

        // A broker at "payment pending" (v=2) sees a verify-profile message,
        // not "First Payment Required / Pay Now".
        $this->assertStringContainsString("\$v == '2' && strtolower((string) (\$user['broker_investor'] ?? '')) === 'broker'", $profile);
        $this->assertStringContainsString('There is no registration fee.', $profile);
    }

    public function testTheDashboardHasAVerifyProfilePopupForUnverifiedMembers(): void
    {
        $view = file_get_contents(APPPATH . 'Views/dashboard/index.php');

        $this->assertStringContainsString('id="verifyProfileOverlay"', $view);
        $this->assertStringContainsString("in_array((string) \$verifiedStatus, ['0', '1', '2', '5'], true)", $view);
        $this->assertStringContainsString('Verify your profile', $view);
        $this->assertStringContainsString("site_url('profile')", $view);
    }

    // ── Unverified members SEE everything; actions gated ───────────────────

    public function testUnverifiedMembersGetTheFullDashboardNotAccessRestricted(): void
    {
        $view = file_get_contents(APPPATH . 'Views/dashboard/index.php');

        // The member dashboard renders for any member, not only verified ∈ [3,6,7].
        $this->assertStringContainsString("} else if (\$role === 'user') {", $view);
        $this->assertStringNotContainsString("\$role === 'user' && in_array(\$verifiedStatus, \$uarray)", $view);
        // A broker at "payment pending" is pointed to the profile, not a payment.
        $this->assertStringContainsString("session()->get('broker_investor')) === 'broker'", $view);
    }

    public function testTheMemberSidebarShowsForEveryMemberState(): void
    {
        $menu = file_get_contents(APPPATH . 'Views/layouts/sidemenu.php');

        $this->assertStringContainsString('$uarray = [0,1,2,3,5,6,7,11];', $menu);
        // The old paid-only gate is gone, and the duplicate un-paid Property menu
        // is retired (handled by the single member nav block).
        $this->assertStringContainsString('$uarray = [];   // never (handled by the member nav block below)', $menu);
    }
}
