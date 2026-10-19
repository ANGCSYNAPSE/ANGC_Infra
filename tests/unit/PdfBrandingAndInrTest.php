<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * The withdrawal invoice/receipt carry the GS watermark and show amounts in
 * Indian rupees; the payment receipt carries the watermark too.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * - inr_number() formats in the Indian numbering system (lakh/crore grouping),
 *   not the Western thousands grouping.
 * - The watermark is embedded as a JPEG data URI. This is deliberate: Dompdf
 *   embeds JPEGs without the GD extension, which is not guaranteed on the host
 *   (a PNG watermark threw "PHP GD extension is required").
 * - Both withdrawal PDF templates drop the watermark and use inr_number().
 * - The jsPDF payment receipt adds the watermark image.
 */
final class PdfBrandingAndInrTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('pdf');
    }

    public function testIndianNumberGrouping(): void
    {
        $this->assertSame('22,00,000.00', inr_number(2200000));
        $this->assertSame('1,00,000.00', inr_number(100000));
        $this->assertSame('999.00', inr_number(999));
        $this->assertSame('1,000.00', inr_number(1000));
        $this->assertSame('1,23,45,678.90', inr_number(12345678.9));
        $this->assertSame('-50,000.00', inr_number(-50000));
        $this->assertSame('20,000', inr_number(20000, 0));
        // The rupee helper prefixes the entity so Dompdf renders ₹.
        $this->assertSame('&#8377; 22,00,000.00', inr(2200000));
    }

    public function testTheWatermarkIsAJpegDataUriForGdFreeDompdf(): void
    {
        $this->assertFileExists(FCPATH . 'assets/images/gs-watermark.jpg', 'the watermark asset must ship');

        $uri = gs_watermark_datauri();
        $this->assertStringStartsWith('data:image/jpeg;base64,', $uri, 'JPEG, not PNG — PNG needs the GD extension in Dompdf');

        $html = gs_pdf_watermark_html();
        $this->assertStringContainsString('position:fixed', $html);
        $this->assertStringContainsString('z-index:-100', $html, 'the watermark must sit behind the content');
        $this->assertStringContainsString('data:image/jpeg;base64,', $html);
    }

    public function testTheInvoiceTemplateUsesTheWatermarkAndIndianRupees(): void
    {
        $tpl = file_get_contents(APPPATH . 'Views/withdrawals/pdfreceipt.php');

        $this->assertStringContainsString('gs_pdf_watermark_html(', $tpl);
        $this->assertStringContainsString('inr_number($netAmt)', $tpl);
        $this->assertStringContainsString('inr_number($grossAmt)', $tpl);
        // Money amounts no longer use the Western number_format for these fields.
        $this->assertStringNotContainsString('number_format($netAmt, 2)', $tpl);
        $this->assertStringNotContainsString('number_format($grossAmt, 2)', $tpl);
    }

    public function testTheReceiptTemplateUsesTheWatermarkAndIndianRupees(): void
    {
        $tpl = file_get_contents(APPPATH . 'Views/withdrawals/pdf_receipt.php');

        $this->assertStringContainsString('gs_pdf_watermark_html(', $tpl);
        $this->assertStringContainsString('inr_number($wdNet)', $tpl);
        $this->assertStringContainsString('inr_number($wdBase)', $tpl);
        $this->assertStringNotContainsString('number_format($wdNet, 2)', $tpl);
    }

    public function testThePaymentReceiptAddsTheWatermarkImage(): void
    {
        $view = file_get_contents(APPPATH . 'Views/properties/purchasehistory.php');

        $this->assertStringContainsString("base_url('assets/images/gs-watermark.jpg')", $view);
        $this->assertStringContainsString("doc.addImage(wmData, 'JPEG'", $view);
        // Drawn before the header band so content sits on top.
        $wmPos     = strpos($view, 'doc.addImage(wmData');
        $headerPos = strpos($view, "doc.rect(0, 0, pageW, 90, 'F')");
        $this->assertNotFalse($wmPos);
        $this->assertNotFalse($headerPos);
        $this->assertLessThan($headerPos, $wmPos, 'the watermark must be drawn first');
    }

    /** The helper is autoloaded on every controller. */
    public function testThePdfHelperIsAutoloaded(): void
    {
        $helpers = (new \ReflectionClass(\App\Controllers\BaseController::class))
            ->getDefaultProperties()['helpers'];
        $this->assertContains('pdf', $helpers);
    }
}
