<?php

namespace Tests\Unit;

use App\Models\PaymentModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Guards the rule "a verified payment pays its sponsor commission, whatever channel it came in by".
 * A verified RTGS payment once paid nothing because the channel was missing from the list.
 *
 * @internal
 */
final class CommissionMethodsTest extends CIUnitTestCase
{
    private function source(string $relative): string
    {
        return (string) file_get_contents(ROOTPATH . $relative);
    }

    public function testEveryChannelAMemberCanPayByEarnsCommission(): void
    {
        // The channels Pay Now accepts, read from the controller so adding one there
        // without adding it to PaymentModel::COMMISSION_METHODS fails this test.
        $src = $this->source('app/Controllers/PaymentController.php');
        $this->assertSame(1, preg_match("/in_array\\(\\\$method, \\[([^\\]]+)\\], true\\)/", $src, $m), 'Pay Now channel list not found');
        preg_match_all("/'([^']+)'/", $m[1], $channels);

        $this->assertNotEmpty($channels[1]);
        foreach ($channels[1] as $channel) {
            $this->assertContains($channel, PaymentModel::COMMISSION_METHODS, "'{$channel}' is a Pay Now channel but earns no commission");
        }
    }

    public function testTheCoreMethodsEarnCommission(): void
    {
        foreach (['Payment Gateway', 'Bank Transfer', 'UPI', 'CouponCode', 'Cheque', 'NEFT', 'RTGS', 'IMPS'] as $method) {
            $this->assertContains($method, PaymentModel::COMMISSION_METHODS);
        }
    }

    public function testMethodsThatPayCommissionElsewhereOrNotAtAllStayOut(): void
    {
        // Income Adjustment mints its own commission; listing it here would pay twice.
        foreach (['Income Adjustment', 'Company EMI - Bank Transfer', 'Company EMI - UPI',
                  '90 Days Plan - UPI', '90 Days Plan - Bank Transfer', '11000 Plan', ''] as $method) {
            $this->assertNotContains($method, PaymentModel::COMMISSION_METHODS);
        }
    }

    public function testTheVerificationUsesTheSharedList(): void
    {
        $src = $this->source('app/Controllers/PaymentController.php');
        $this->assertStringContainsString('PaymentModel::COMMISSION_METHODS', $src);
        $this->assertStringNotContainsString('$payment_method == "Bank Transfer"', $src, 'the old hard-coded method list is back');
    }
}
