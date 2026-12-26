<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use App\Models\RoiCodeModel;
use App\Services\PlanCatalogueService;
use App\Services\PurchaseGatewayService;
use App\Services\PurchaseGuard;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/** Server rules every checkout must apply, whatever the page posted. */
final class CheckoutRulesTest extends CIUnitTestCase
{
    private static function source(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    private function code(array $set = []): array
    {
        return $set + ['project_id' => 3, 'is_active' => 1, 'expires_at' => null, 'usage_limit' => 0, 'times_used' => 0, 'min_units' => 5];
    }

    public function testADiscountCodeIsRefusedWhenExpiredSpentSwitchedOffOrBelowTheMinimum(): void
    {
        $this->assertNull(RoiCodeModel::refusal($this->code(), 3, 5));
        $this->assertStringContainsString('expired', RoiCodeModel::refusal($this->code(['expires_at' => '2000-01-01 00:00:00']), 3, 5));
        $this->assertStringContainsString('usage limit', RoiCodeModel::refusal($this->code(['usage_limit' => 2, 'times_used' => 2]), 3, 5));
        $this->assertStringContainsString('inactive', RoiCodeModel::refusal($this->code(['is_active' => 0]), 3, 5));
        $this->assertStringContainsString('minimum', RoiCodeModel::refusal($this->code(), 3, 4));
        $this->assertNotNull(RoiCodeModel::refusal($this->code(['project_id' => 0]), 3, 5), 'no project on the code');
        $this->assertNotNull(RoiCodeModel::refusal($this->code(), 0, 5), 'no project on the purchase');
    }

    public static function checkoutProvider(): array
    {
        return [
            'web gateway'        => [PaymentController::class, 'initiateGatewayPayment'],
            'web credit note'    => [PaymentController::class, 'createPaymentSubmit'],
            'mobile app pricing' => [PurchaseGatewayService::class, 'price'],
        ];
    }

    /** @dataProvider checkoutProvider */
    public function testEveryCheckoutAppliesTheDiscountCodeRules(string $class, string $method): void
    {
        $this->assertStringContainsString('RoiCodeModel::refusal(', self::source($class, $method));
    }

    public function testPlotProjectsNeedAPlot(): void
    {
        foreach (['plot', 'housing', 'both'] as $type) {
            $this->assertNotNull(PurchaseGuard::plotError(['project_type' => $type], null), $type);
            $this->assertNull(PurchaseGuard::plotError(['project_type' => $type], ['id' => 1]), $type);
        }
        $this->assertNull(PurchaseGuard::plotError(['project_type' => 'unit'], null));
        foreach (['initiateGatewayPayment', 'createPaymentSubmit'] as $method) {
            $this->assertStringContainsString('PurchaseGuard::plotError(', self::source(PaymentController::class, $method), $method);
        }
    }

    public function testACreditNotePurchaseMustLeaveNothingToPayToday(): void
    {
        $this->assertNotNull(PurchaseGuard::creditNoteOnlyError(0, 0, 500000, 0), 'no note at all');
        $this->assertNotNull(PurchaseGuard::creditNoteOnlyError(5000, 100, 500000, 0), 'money claimed without a receipt');
        $this->assertNotNull(PurchaseGuard::creditNoteOnlyError(5000, 0, 500000, null), 'staged or full plan with money owed');
        $this->assertNotNull(PurchaseGuard::creditNoteOnlyError(5000, 0, 500000, 16000), 'note smaller than the first payment');
        $this->assertNull(PurchaseGuard::creditNoteOnlyError(25000, 0, 475000, 0), 'note covers today');
        $this->assertNull(PurchaseGuard::creditNoteOnlyError(500000, 0, 0, null), 'note covers everything');

        $plans = (new ReflectionClass(PlanCatalogueService::class))->newInstanceWithoutConstructor();
        $this->assertNull($plans->dueToday(1, 'milestone', 100, 500000, 0, 5000));
        $this->assertNull($plans->dueToday(1, 'full', 100, 500000, 0, 5000));

        $src = self::source(PaymentController::class, 'createPaymentSubmit');
        $this->assertLessThan(strpos($src, '->insert($data)'), strpos($src, '::creditNoteOnlyError('));
    }

    public function testTheBrokersTotalAndTheRegistrationFeeComeFromTheServer(): void
    {
        $src = self::source(PaymentController::class, 'createPaymentSubmit');
        $this->assertStringContainsString('$bamt = (float) $this->getBrokerRegFee();', $src);
        $this->assertStringContainsString('if (!$isRegistrationPayment && $soldUnits > 0) {', $src);
    }

    public function testTheSaleIdIsLockedUntilTheRowIsInserted(): void
    {
        $this->assertStringContainsString('->nextSaleId()', self::source(PaymentController::class, '_nextSaleId'));
        $this->assertStringContainsString('->lockSaleIds()', self::source(\App\Models\PaymentModel::class, 'nextSaleId'));
        foreach (['initiateGatewayPayment' => '->insert($pendingData)', 'createPaymentSubmit' => '->insert($data)'] as $method => $insert) {
            $src = self::source(PaymentController::class, $method);
            $this->assertGreaterThan(strpos($src, $insert), strpos($src, '->unlockSaleIds()'), $method);
        }
    }

    public function testApprovalUsesThePaymentRowAndOnlyOneApproverWins(): void
    {
        $src = self::source(PaymentController::class, 'markVerifiedPayment');
        $this->assertStringNotContainsString("\$post['units']", $src);
        $this->assertStringNotContainsString("\$post['sale_id']", $src);
        $this->assertStringContainsString("->where('status', 'AVerified')", $src);
        $this->assertStringContainsString('affectedRows() === 1', $src);
    }

    public function testTheCheckoutLineNamesWhatIsBeingBought(): void
    {
        $this->assertSame('House booking at Green City (100 units)', PurchaseGuard::description('housing', ['id' => 1], 'Green City', 100));
        $this->assertSame('Shop plot booking at Green City (1 unit)', PurchaseGuard::description('plot', ['plot_kind' => 'shop'], 'Green City', 1));
        $this->assertSame('Plot booking at Nivara (95 units)', PurchaseGuard::description('plot', ['plot_kind' => 'plot'], 'Nivara', 95));
        $this->assertStringNotContainsString('Plot booking at Nivara Grand', self::source(PaymentController::class, 'initiateGatewayPayment'));
    }
}
