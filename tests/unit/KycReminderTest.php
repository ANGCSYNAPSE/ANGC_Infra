<?php

namespace Tests\Unit;

use App\Services\KycReminder;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class KycReminderTest extends CIUnitTestCase
{
    private function investor(array $over = []): array
    {
        return $over + ['broker_investor' => 'Investor', 'kyc_status' => 'not_started', 'online_kyc_enabled' => 1];
    }

    public function testAnInvestorWithAVerifiedPurchaseAndNoKycIsPrompted(): void
    {
        $r = KycReminder::decide($this->investor(), true);
        $this->assertNotNull($r);
        $this->assertTrue($r['online']);
        $this->assertStringEndsWith('profile#online-kyc', $r['url']);
    }

    public function testPendingKycIsStillPrompted(): void
    {
        $this->assertNotNull(KycReminder::decide($this->investor(['kyc_status' => 'pending']), true));
    }

    public function testNoPromptBeforeAPurchaseIsVerified(): void
    {
        $this->assertNull(KycReminder::decide($this->investor(), false));
    }

    public function testNoPromptOnceKycIsVerified(): void
    {
        $this->assertNull(KycReminder::decide($this->investor(['kyc_status' => 'verified']), true));
    }

    public function testBrokersAreNeverPrompted(): void
    {
        $this->assertNull(KycReminder::decide($this->investor(['broker_investor' => 'Broker']), true));
        $this->assertNull(KycReminder::decide($this->investor(['broker_investor' => '']), true));
    }

    public function testDocumentModeMembersAreSentToTheKycDocumentsTab(): void
    {
        $r = KycReminder::decide($this->investor(['online_kyc_enabled' => 0]), true);
        $this->assertNotNull($r);
        $this->assertFalse($r['online']);
        $this->assertStringEndsWith('profile#kyc', $r['url']);
    }

    public function testAMissingOnlineKycSettingDefaultsToOnline(): void
    {
        $user = ['broker_investor' => 'investor', 'kyc_status' => 'not_started'];
        $this->assertTrue(KycReminder::decide($user, true)['online']);
    }
}
