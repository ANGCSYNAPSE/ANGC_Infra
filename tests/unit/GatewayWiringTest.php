<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/** The Razorpay webhook must be reachable without a login, and every gateway path must settle in one place. */
final class GatewayWiringTest extends CIUnitTestCase
{
    private function source(string $file): string
    {
        return str_replace("\r\n", "\n", (string) file_get_contents(APPPATH . $file));
    }

    public function testTheWebhookRouteIsOutsideTheLoggedInPaymentsGroup(): void
    {
        $routes = $this->source('Config/Routes.php');
        $this->assertSame(1, substr_count($routes, 'PaymentController::gatewayWebhook'));
        $this->assertStringContainsString("\$routes->post('payments/gateway-webhook', 'PaymentController::gatewayWebhook');\n", $routes);
        $this->assertLessThan(strpos($routes, "\$routes->group('payments'"), strpos($routes, "'payments/gateway-webhook'"));
    }

    public function testTheWebhookIsExemptFromCsrfAndMaintenance(): void
    {
        $globals = (new \Config\Filters())->globals['before'];
        $this->assertContains('payments/gateway-webhook', $globals['csrf']['except']);
        $this->assertContains('payments/gateway-webhook', $globals['maintenance']['except']);
        $this->assertContains('cron/payments/abandonStale', $globals['maintenance']['except']);
    }

    public function testEveryGatewayPathSettlesThroughOneService(): void
    {
        $web = $this->source('Controllers/PaymentController.php');
        foreach (['gatewayCallback', 'cronAbandonStale', 'topupCallback', 'gatewayWebhook', 'gatewayReconcile'] as $method) {
            $start = strpos($web, "function {$method}(");
            $next  = strpos($web, "\n    public function ", $start + 20);
            $this->assertStringContainsString('->settle(', substr($web, $start, $next - $start), $method);
        }
        $this->assertStringContainsString('->settle(', $this->source('Controllers/Api/PaymentController.php'));
        $this->assertStringContainsString('->settle(', $this->source('Services/PurchaseGatewayService.php'));
    }

    public function testAMissingWebhookSecretIsNotAcknowledged(): void
    {
        $this->assertMatchesRegularExpression('/webhook secret|WEBHOOK_SECRET not configured.*?setStatusCode\(503\)/s',
            $this->source('Controllers/PaymentController.php'));
    }

    public function testBuyingNeedsALogin(): void
    {
        $checkout = $this->source('Controllers/CheckoutController.php');
        $this->assertStringNotContainsString('->insert(', $checkout, '/buy must never create an account');
        $this->assertStringNotContainsString('->save(', $checkout);
        $this->assertStringContainsString("redirect()->to('login')", $checkout);
        $this->assertStringNotContainsString('buy/begin', $this->source('Config/Routes.php'));
    }
}
