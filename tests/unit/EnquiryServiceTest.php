<?php

namespace Tests\Unit;

use App\Services\EnquiryService;
use CodeIgniter\Test\CIUnitTestCase;

/** What is kept from a website enquiry and what the CRM receives. */
final class EnquiryServiceTest extends CIUnitTestCase
{
    private const CRM = ['apiKey' => 'k', 'projectId' => '6', 'sourceType' => '21'];

    public function testOnlyKnownFieldsAreKeptTrimmedAndCut(): void
    {
        $d = EnquiryService::clean(['name' => "  A\x07sha  ", 'email' => 'not-an-email', 'message' => str_repeat('x', 2000), 'status' => 'closed', 'kind' => ['a']]);
        $this->assertSame('Asha', $d['name']);
        $this->assertSame('', $d['email']);
        $this->assertSame(1500, strlen($d['message']));
        $this->assertSame('', $d['kind']);
        $this->assertArrayNotHasKey('status', $d);
    }

    public function testTheCrmGetsATenDigitMobileProjectAndSource(): void
    {
        $query = EnquiryService::crmQuery(EnquiryService::clean(['phone' => '+91 98765 43210', 'interest' => 'Call back']), self::CRM);
        $this->assertSame(['9876543210', '6', '21'], [$query['mobile_number'], $query['project_id'], $query['source_type']]);
        $this->assertStringContainsString('Wants: Call back', $query['remark']);
        $this->assertNull(EnquiryService::crmQuery(['phone' => '12345678'], self::CRM));
    }

    public function testOnlyATenDigitMobileIsAccepted(): void
    {
        foreach (['9876543210', '+91 98765 43210', '+91-98765-43210', '919876543210', ' 98765 43210 '] as $good) {
            $this->assertSame('9876543210', EnquiryService::mobile($good), $good);
        }
        foreach (['', '98765', '98765432101', '09876543210', '1234567890', '+1 987 654 3210', '98765abcde'] as $bad) {
            $this->assertNull(EnquiryService::mobile($bad), $bad);
        }
    }

    public function testNoEnquiryEmailUnlessAnAddressIsSet(): void
    {
        $source = str_replace("\r\n", "\n", (string) file_get_contents(APPPATH . 'Services/EnquiryService.php'));
        $this->assertStringContainsString('$emailed = $to !== \'\' && ', $source);
        $this->assertStringNotContainsString('inquiries@angcinfra.com', $source);
    }

    public function testTheCrmReplyDecidesSentOrFailed(): void
    {
        $this->assertTrue(EnquiryService::crmAccepted(200, '{"status":true,"msg":"Lead punched in the CRM"}'));
        $this->assertTrue(EnquiryService::crmAccepted(200, '{"status":false,"msg":"Duplicate lead"}'));
        $this->assertFalse(EnquiryService::crmAccepted(200, '{"status":false,"msg":"Invalid key"}'));
        $this->assertFalse(EnquiryService::crmAccepted(500, '{"status":true}'));
        $this->assertFalse(EnquiryService::crmAccepted(200, '<html>error</html>'));
    }
}
