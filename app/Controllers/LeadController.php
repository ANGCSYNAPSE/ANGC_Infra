<?php

namespace App\Controllers;

use App\Services\EnquiryService;

/**
 * POST /api/lead.php — every enquiry form on the website. The page shows "Thank you" only when this answers
 * {"ok":true}; otherwise it offers WhatsApp and a call, so no enquiry is lost.
 */
class LeadController extends BaseController
{
    public function store()
    {
        if ((int) $this->request->getServer('CONTENT_LENGTH') > 20000) {
            return $this->answer(413);
        }
        // Honeypot: a real visitor never fills this. Look successful, store nothing.
        if (! empty($this->request->getPost('company'))) {
            return $this->answer(200);
        }
        $d      = EnquiryService::clean((array) $this->request->getPost());
        $mobile = EnquiryService::mobile($d['phone']);
        if ($mobile === null) {
            return $this->answer(422);
        }
        $d['phone'] = $mobile;   // one format in the admin list and the CRM
        // Shared phone-network addresses are common, so the limit is generous.
        if (! service('throttler')->check('lead_' . md5((string) $this->request->getIPAddress()), 20, 600)) {
            return $this->answer(429);
        }

        return $this->answer((new EnquiryService())->capture($d, true) ? 200 : 500);
    }

    private function answer(int $status)
    {
        return $this->response->setStatusCode($status)
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['ok' => $status === 200]);
    }
}
