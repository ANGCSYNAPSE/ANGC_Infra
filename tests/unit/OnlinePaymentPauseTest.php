<?php

namespace Tests\Unit;

use App\Services\RazorpayService;
use CodeIgniter\Test\CIUnitTestCase;

/** While online payment is paused no Razorpay order can be created from the web or the app. */
final class OnlinePaymentPauseTest extends CIUnitTestCase
{
    private function source(string $file): string
    {
        return str_replace("\r\n", "\n", (string) file_get_contents(APPPATH . $file));
    }

    public function testPaymentIsOffUnlessTheSettingSaysTrue(): void
    {
        foreach (['', 'false', '0', 'no'] as $value) {
            $_ENV['payments.onlineEnabled'] = $value;
            $this->assertFalse(RazorpayService::onlineEnabled(), var_export($value, true));
        }
        unset($_ENV['payments.onlineEnabled']);
        $this->assertFalse(RazorpayService::onlineEnabled(), 'not set');
        $_ENV['payments.onlineEnabled'] = 'true';
        $this->assertTrue(RazorpayService::onlineEnabled());
        unset($_ENV['payments.onlineEnabled']);
    }

    public function testEveryWayOfCreatingAnOrderChecksIt(): void
    {
        $web = $this->source('Controllers/PaymentController.php');
        $start = strpos($web, 'function initiateGatewayPayment');
        $this->assertLessThan(strpos($web, "'/orders'", $start), strpos($web, 'onlineEnabled()', $start));
        // The app's instalment order is always refused (offline only), so it needs no pause check.
        foreach (['Services/RazorpayService.php', 'Services/PurchaseGatewayService.php'] as $file) {
            $this->assertStringContainsString('onlineEnabled()', $this->source($file), $file);
        }
    }
}
