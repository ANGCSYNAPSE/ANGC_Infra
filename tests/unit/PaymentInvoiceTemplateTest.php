<?php

namespace Tests\Unit;

use App\Controllers\SecureFileController;
use App\Services\PaymentReceiptService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The payment INVOICE is a classic sales-invoice layout, distinct from the
 * payment RECEIPT, and rendered from its own template + service method.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * Both download endpoints used to render the same receipt_pdf template (so the
 * invoice looked identical to the receipt), and SecureFileController::paymentInvoice
 * even referenced a non-existent namespace (\AppServices\…). The invoice now has
 * its own invoice_pdf template in the reference style (INVOICE header, Invoice#/
 * dates, Bill To, item table, Sub Total → Total / Amount Paid / Balance Due) and
 * forInvoice() renders it; the controller calls that with the correct namespace.
 *
 * Verified against the staging database (a real Approved/Part sale rendered to a
 * valid PDF that matches the reference layout).
 */
final class PaymentInvoiceTemplateTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testTheInvoiceTemplateExistsInTheReferenceLayout(): void
    {
        $file = APPPATH . 'Views/payments/invoice_pdf.php';
        $this->assertFileExists($file);
        $tpl = file_get_contents($file);

        // Reference landmarks.
        $this->assertStringContainsString('>INVOICE<', $tpl);
        $this->assertStringContainsString('Invoice#', $tpl);
        $this->assertStringContainsString('BILL TO', $tpl);
        $this->assertStringContainsString('Item &amp; Description', $tpl);
        $this->assertStringContainsString('Sub Total', $tpl);
        $this->assertStringContainsString('Balance Due', $tpl);
        $this->assertStringContainsString('Terms &amp; Conditions', $tpl);

        // Indian-rupee money + the GS watermark.
        $this->assertStringContainsString('inr_number', $tpl);
        $this->assertStringContainsString('gs_pdf_watermark_html', $tpl);

        // It is NOT the receipt template.
        $this->assertStringNotContainsString('Amount Received (this payment)', $tpl);
    }

    public function testTheServiceRendersTheInvoiceTemplateWithItsOwnNumberAndFile(): void
    {
        $src = self::method(PaymentReceiptService::class, 'forInvoice');
        $this->assertStringContainsString("view('payments/invoice_pdf'", self::method(PaymentReceiptService::class, 'pdfInvoice'));
        $this->assertStringContainsString('$this->invoiceNo(', $src);
        $this->assertStringContainsString("company_addresses", $src, 'the invoice header carries the company address');

        $this->assertStringContainsString("'INV-'", self::method(PaymentReceiptService::class, 'invoiceNo'));
        $this->assertStringContainsString("'Invoice_'", self::method(PaymentReceiptService::class, 'invoiceFilename'));
    }

    public function testTheInvoiceEndpointCallsForInvoiceWithTheRightNamespace(): void
    {
        $src = self::method(SecureFileController::class, 'paymentInvoice');

        $this->assertStringContainsString('\\App\\Services\\PaymentReceiptService())->forInvoice(', $src);
        $this->assertStringNotContainsString('AppServices\\PaymentReceiptService', $src, 'the broken namespace is gone');
        // The invoice remains gated on the official issue flag.
        $this->assertStringContainsString("empty(\$payment['invoice_sent_at'])", $src);
    }
}
