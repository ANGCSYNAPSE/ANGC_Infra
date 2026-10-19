<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Purchase History → a verified payment receipt, plus a separate official
 * invoice download once Accounts has issued that document to the member.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * A verified payment receives a downloadable receipt. The invoice remains
 * hidden until Accounts sends the official document.
 */
final class PurchaseHistoryReceiptTest extends CIUnitTestCase
{
    private static function view(): string
    {
        return file_get_contents(APPPATH . 'Views/properties/purchasehistory.php');
    }

    public function testReceiptAndInvoiceActionsFollowTheirSeparateRules(): void
    {
        $view = self::view();

        // The button sits in the per-payment child table and carries the row's id.
        $this->assertStringContainsString('$receiptAvailable = in_array($cst, [\'Approved\', \'Part\'], true);', $view);
        $this->assertStringContainsString('$invoiceIssued    = !empty($payment[\'invoice_sent_at\']);', $view);
        $this->assertStringContainsString('<?php if ($receiptAvailable): ?>', $view);
        $this->assertStringContainsString('<?php if ($invoiceIssued): ?>', $view);
        $this->assertStringContainsString('onclick="downloadReceiptFor(<?= (int)$paymentId ?>)"', $view);
        $this->assertStringContainsString('btn-receipt', $view);
        $this->assertStringContainsString('.btn-detail.btn-receipt', $view, 'the receipt button is styled distinctly');

        // It lives inside the payments loop, next to the existing View button.
        $loopStart = strpos($view, 'foreach ($s[\'rows\'] as $n => $payment)');
        $btnPos    = strpos($view, 'downloadReceiptFor(<?= (int)$paymentId ?>)');
        $this->assertNotFalse($loopStart);
        $this->assertNotFalse($btnPos);
        $this->assertGreaterThan($loopStart, $btnPos, 'the Receipt button must be rendered per payment row');
    }

    public function testTheRowUsesProtectedServerIssuedDocuments(): void
    {
        $view = self::view();

        $this->assertStringContainsString("site_url('secure/payment-receipt')", $view);
        $this->assertStringContainsString("site_url('secure/payment-invoice')", $view);
        $this->assertStringContainsString('function downloadPaymentDocument(baseUrl, paymentId)', $view);
        $this->assertStringContainsString('function downloadReceiptFor(id)', $view);
        $this->assertStringContainsString('function downloadInvoiceFor(id)', $view);
        $this->assertStringNotContainsString('id="downloadReceiptBtn"', $view, 'the detail modal has no invoice button');
    }

    public function testTheRowButtonCannotRecreateAnInvoiceInTheBrowser(): void
    {
        $view = self::view();
        $fn   = substr($view, strpos($view, 'function downloadReceiptFor(id) {'), 300);

        $this->assertStringContainsString('downloadPaymentDocument(paymentReceiptBaseUrl, id);', $fn);
        $this->assertStringNotContainsString('buildReceiptPdf', $fn, 'the browser must not create an official invoice');
    }
}
