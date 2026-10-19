<?php

namespace Tests\Unit;

use App\Services\NotificationLinkResolver;
use CodeIgniter\Test\CIUnitTestCase;

final class NotificationLinkResolverTest extends CIUnitTestCase
{
    public function testExistingMemberEventsOpenTheirExactPayment(): void
    {
        foreach ([
            'payment_submitted' => 'payment-submitted-42',
            'payment_details_verified' => 'payment-details-verified-42',
            'payment_verified' => 'payment-verified-42',
            'payment_rejected' => 'payment-rejected-42',
            'payment_amount_corrected' => 'payment-corrected-42-20500',
            'payment_topup' => 'payment-topup-42',
        ] as $kind => $key) {
            $this->assertSame(site_url('properties/purchasehistory') . '#payment-42', NotificationLinkResolver::resolve([
                'kind' => $kind, 'dedup_key' => $key, 'link' => site_url('dashboard'),
            ]));
        }
    }

    public function testInstalmentsSharingASaleDoNotOpenTheSameEntry(): void
    {
        $first = NotificationLinkResolver::resolve([
            'kind' => 'payment_topup', 'dedup_key' => 'payment-topup-42', 'title' => 'Instalment received - GSIPL-A00039',
        ]);
        $second = NotificationLinkResolver::resolve([
            'kind' => 'payment_topup', 'dedup_key' => 'payment-topup-43', 'title' => 'Instalment received - GSIPL-A00039',
        ]);
        $this->assertNotSame($first, $second);
        $this->assertSame('payment-43', parse_url($second, PHP_URL_FRAGMENT));
    }

    public function testStaffEventsKeepTheirVerificationQueue(): void
    {
        foreach ([
            ['payment_submitted', 'payment-submitted-42-staff', 'payments/received'],
            ['payment_details_verified', 'payment-details-verified-42-staff', 'payments/bankconfirm'],
            ['payment_topup', 'payment-topup-42-staff', 'payments/received'],
            ['payment_reuploaded', 'payment-reuploaded-42-123456-staff', 'payments/received'],
        ] as [$kind, $key, $path]) {
            $this->assertSame(site_url($path), NotificationLinkResolver::resolve([
                'kind' => $kind, 'dedup_key' => $key, 'link' => site_url($path),
            ]));
        }
    }

    public function testUnrelatedAndUnidentifiableNoticesKeepTheirDestination(): void
    {
        foreach ([
            ['kind' => 'manual_admin', 'dedup_key' => 'payment-verified-42'],
            ['kind' => 'payment_verified', 'dedup_key' => null],
            ['kind' => 'payment_verified', 'dedup_key' => 'payment-verified-0'],
            ['kind' => 'payment_verified', 'dedup_key' => 'payment-verified-42-invalid'],
            ['kind' => 'payment_reminder', 'dedup_key' => 'remind:S1:today'],
        ] as $notice) {
            $this->assertSame('/custom-destination', NotificationLinkResolver::resolve($notice + ['link' => '/custom-destination']));
        }
        $this->assertNull(NotificationLinkResolver::resolve(['kind' => 'manual_admin']));
    }
}