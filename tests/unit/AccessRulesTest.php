<?php

namespace Tests\Unit;

use App\Filters\AccessFilter;
use CodeIgniter\Test\CIUnitTestCase;

/** Who may run which action (Config\Access + App\Filters\AccessFilter). */
final class AccessRulesTest extends CIUnitTestCase
{
    private const MEMBER = ['loggedIn' => true, 'role_id' => 3, 'kind' => 'member', 'verified' => 3];
    private const VISITOR = ['loggedIn' => false, 'role_id' => 0, 'kind' => '', 'verified' => 0];

    private function may(array $who, string $action, bool $owns = false): bool
    {
        [$c, $m] = explode('::', $action);
        $rule = AccessFilter::ruleFor(config('Access')->rules, $c, $m);

        return $rule === null || AccessFilter::allows($rule, $who, static fn (): bool => $owns);
    }

    private function staff(int $role, int $verified): array
    {
        return ['loggedIn' => true, 'role_id' => $role, 'kind' => 'staff', 'verified' => $verified];
    }

    public function testMembersAndVisitorsCannotRunStaffActions(): void
    {
        foreach (['User::verifyUser', 'User::rejectUser', 'User::upgradeUserRank', 'User::resetPassword', 'User::getRecords',
            'Profile::markAccountsUser', 'Profile::markVerifier', 'Profile::blackListUser', 'Profile::userVerified',
            'Payment::markBogussPayment', 'Payment::markPartsPayment', 'Payment::markDetailsVerified', 'Payment::markVerifiedPayment',
            'Withdrawal::processRequest', 'Withdrawal::completeWithdrawal', 'Withdrawal::ma',
            'Registry::approveBooking', 'Registry::toggleAvailability', 'Registry::rescheduleBooking',
            'Role::update', 'Permission::updatePermission', 'Setting::toggleSetting',
            'CompanySetting::addBankAccount', 'Admin::backup', 'Rank::update', 'Project::create', 'ProjectPlot::store',
            'Coupon::store', 'UserList::store', 'ProjectAccess::grant', 'Kyc::adminManualIdentity', 'Kyc::adminManualBank', 'PrivateFiles::move', 'Property::update',
        ] as $action) {
            $this->assertFalse($this->may(self::MEMBER, $action), "member must not run {$action}");
            $this->assertFalse($this->may(self::VISITOR, $action), "visitor must not run {$action}");
        }
    }

    public function testMembersKeepTheirOwnActions(): void
    {
        foreach (['Payment::createPayment', 'Payment::topupManual', 'Payment::csrfToken', 'Property::purchaseProperty',
            'Property::registryProcess', 'Withdrawal::newWithdrawalRequest', 'Withdrawal::index', 'Profile::update',
            'Profile::userSubmitVerify', 'User::updateUser', 'Userbank::store', 'Dashboard::index'] as $action) {
            $this->assertTrue($this->may(self::MEMBER, $action), "member needs {$action}");
        }
        $this->assertTrue($this->may(self::VISITOR, 'Payment::gatewayWebhook'));
        $this->assertTrue($this->may(self::VISITOR, 'Profile::redirect'));
        $this->assertFalse($this->may(self::VISITOR, 'Payment::createPayment'));
    }

    public function testARecordIsOpenOnlyToItsOwner(): void
    {
        foreach (['Withdrawal::downloadPdf', 'Payment::getPaymentDetails', 'Profile::viewuser', 'Network::getTree'] as $action) {
            $this->assertTrue($this->may(self::MEMBER, $action, true), $action);
            $this->assertFalse($this->may(self::MEMBER, $action, false), $action);
        }
    }

    public function testEachStaffRoleDoesItsOwnJobOnly(): void
    {
        $a = $this->staff(5, 8);
        $b = $this->staff(6, 8);
        $this->assertTrue($this->may($a, 'Payment::markDetailsVerified'));
        $this->assertFalse($this->may($a, 'Payment::markVerifiedPayment'));
        $this->assertTrue($this->may($b, 'Payment::markVerifiedPayment'));
        $this->assertFalse($this->may($b, 'Withdrawal::processRequest'));
        $this->assertTrue($this->may($this->staff(7, 9), 'Profile::userVerified'));
        $this->assertTrue($this->may($this->staff(3, 9), 'Profile::userVerified'), 'verifier marked the old way');
        $this->assertFalse($this->may(['kind' => 'member'] + $this->staff(3, 9), 'Profile::userVerified'));
        $this->assertTrue($this->may($this->staff(8, 13), 'Withdrawal::processRequest'));
        $this->assertTrue($this->may($this->staff(9, 14), 'Withdrawal::completeWithdrawal'));
        $this->assertTrue($this->may($this->staff(10, 15), 'Registry::approveBooking'));
        $this->assertFalse($this->may($this->staff(10, 15), 'Registry::updateStatus'));
        $this->assertTrue($this->may($this->staff(4, 7), 'UserList::store'));
        $this->assertFalse($this->may($this->staff(4, 7), 'Role::update'));
        $this->assertTrue($this->may($this->staff(1, 4), 'Role::update'));
    }

    /** A misspelt method name would silently lock members out (or leave a rule doing nothing). */
    public function testEveryRuleNamesRealCode(): void
    {
        foreach (array_keys(config('Access')->rules) as $key) {
            [$controller, $method] = explode('::', $key) + [1 => null];
            $class = "App\\Controllers\\{$controller}Controller";
            $this->assertTrue(class_exists($class), "no controller for rule {$key}");
            if ($method !== null) {
                $this->assertTrue(method_exists($class, $method), "no method for rule {$key}");
            }
        }
    }

    public function testTheFilterRunsOnEveryRequest(): void
    {
        $this->assertContains('access', config('Filters')->globals['before']);
    }
}
