<?php

namespace Tests\Unit;

use App\Controllers\WithdrawalController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The withdrawal payout RECEIPT must show the same TDS as the invoice.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * The receipt derived the TDS rate from the figures on the row —
 * (requested − credit note − released) ÷ base × 100 — so a corrupt
 * amount_released (e.g. a negative value) produced a nonsense "TDS @ 600%" and
 * an impossible transfer total. The invoice was already correct because it used
 * CommissionTaxService. The receipt now uses that same service's result, so the
 * two always agree and Sec 194H is honoured: 0% while commission is within the
 * ₹20,000 threshold, the configured rate (2%) above it.
 */
final class WithdrawalReceiptTdsTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testTheReceiptTemplateUsesTheTaxServiceNotTheReleasedGap(): void
    {
        $view = file_get_contents(APPPATH . 'Views/withdrawals/pdf_receipt.php');

        // Figures come from the shared engine's $tax breakdown.
        $this->assertStringContainsString("\$tax['tds_amount']", $view);
        $this->assertStringContainsString("\$tax['tds_rate']", $view);
        $this->assertStringContainsString("\$tax['net_payable']", $view);

        // The old back-derivation from amount_released is gone.
        $this->assertStringNotContainsString('$wdGap / $wdBase * 100', $view, 'rate must not be derived from the released gap');
        $this->assertStringNotContainsString("\$wdRel", $view, 'amount_released must not drive the TDS line');
    }

    public function testTheControllerPassesTheTaxBreakdownToTheReceipt(): void
    {
        $src = self::method(WithdrawalController::class, 'downloadPdf');

        $this->assertStringContainsString("'tax'          => \$tax", $src);
        $this->assertStringContainsString('CommissionTaxService', $src);
    }

}
