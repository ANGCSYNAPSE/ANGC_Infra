<?php

namespace App\Services;

use App\Models\WebsiteEnquiryModel;

/**
 * Website enquiries: saved for the admin and sent to the Tranquil CRM. Each is
 * independent of the other, so a CRM failure never loses an enquiry. No email is sent unless LEADS_TO is set.
 */
class EnquiryService
{
    /** The fields the website forms send, with the longest value kept. */
    public const FIELDS = [
        'kind' => 20, 'project' => 80, 'name' => 120, 'phone' => 40, 'email' => 160, 'interest' => 60, 'size' => 10,
        'visit_date' => 12, 'visit_window' => 20, 'timeline' => 60, 'heard' => 60, 'message' => 1500, 'page' => 200,
        'source' => 60, 'landing' => 240, 'referrer' => 240, 'ref' => 80, 'utm_source' => 80, 'utm_medium' => 80,
        'utm_campaign' => 80, 'device' => 20, 'lang' => 10,
    ];

    private const LABELS = [
        'project' => 'Project', 'interest' => 'Wants', 'size' => 'Plot size (sq. yd.)', 'visit_date' => 'Visit date',
        'visit_window' => 'Visit time', 'timeline' => 'Buying', 'heard' => 'Found us', 'message' => 'Message', 'page' => 'Page',
    ];

    /** Only the known fields, trimmed, cut to length and without control characters. */
    public static function clean(array $input): array
    {
        $d = [];
        foreach (self::FIELDS as $key => $max) {
            $v       = $input[$key] ?? '';
            $v       = is_scalar($v) ? trim((string) $v) : '';
            $v       = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
            $d[$key] = mb_substr($v, 0, $max);
        }
        if ($d['email'] !== '' && filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
            $d['email'] = '';
        }

        return $d;
    }

    /** The 10-digit Indian mobile in what was typed (with or without +91), or null for anything else. */
    public static function mobile(string $phone): ?string
    {
        return preg_match('/^\s*(?:\+?91[\s-]?)?([6-9]\d{4})[\s-]?(\d{5})\s*$/', $phone, $m) ? $m[1] . $m[2] : null;
    }

    /** The CRM "create lead" request, or null when the number is not a 10-digit Indian mobile. */
    public static function crmQuery(array $d, array $crm): ?array
    {
        $mobile = self::mobile((string) ($d['phone'] ?? ''));
        if ($mobile === null) {
            return null;
        }
        $remark = [];
        foreach (self::LABELS as $key => $label) {
            if (($d[$key] ?? '') !== '') {
                $remark[] = $label . ': ' . $d[$key];
            }
        }

        return [
            'api_key' => $crm['apiKey'], 'country_code' => '91', 'mobile_number' => $mobile,
            'project_id' => $crm['projectId'], 'project_id_type' => 'id', 'source_type' => $crm['sourceType'],
            'sub_source' => 'WebForm', 'campaign_name' => ($d['utm_campaign'] ?? '') ?: 'ANGC Infra Website',
            'customer_name' => $d['name'] ?? '', 'email' => $d['email'] ?? '', 'remark' => implode("\n", $remark),
            'utm_source' => $d['utm_source'] ?? '', 'utm_campaign' => $d['utm_campaign'] ?? '',
        ];
    }

    public static function crmAccepted(int $code, string $body): bool
    {
        $json = json_decode(trim($body), true);
        if ($code >= 400 || ! is_array($json)) {
            return false;
        }

        return in_array(strtolower((string) ($json['status'] ?? '')), ['1', 'true', 'success', 'ok'], true)
            || stripos((string) ($json['msg'] ?? $json['message'] ?? ''), 'duplicate') !== false;
    }

    /** @return array{0:string,1:string} sent | failed | off | skipped, and what the CRM said */
    public function sendToCrm(array $d): array
    {
        $crm = [
            'apiKey'     => (string) env('crm.apiKey'),
            'projectId'  => (string) (env('crm.projectId') ?: '6'),
            'sourceType' => (string) (env('crm.sourceType') ?: '21'),
        ];
        if ($crm['apiKey'] === '') {
            return ['off', 'No CRM key (crm.apiKey) in the server settings file'];
        }
        $query = self::crmQuery($d, $crm);
        if ($query === null) {
            return ['skipped', 'Not a 10-digit Indian mobile number'];
        }

        try {
            // The CRM is slow: it takes about 6 seconds even to refuse a request.
            $options = ['query' => $query, 'timeout' => 30, 'connect_timeout' => 8, 'http_errors' => false];
            $bundle  = (string) env('crm.caBundle');   // only needed on PCs whose antivirus rewrites certificates
            foreach ([$bundle, ROOTPATH . $bundle] as $path) {
                if ($bundle !== '' && is_file($path)) {
                    $options['verify'] = $path;
                    break;
                }
            }
            $endpoint = (string) (env('crm.leadEndpoint') ?: 'https://grandsapphire.tranquilcrmone.in/v2/createlead');
            $response = \Config\Services::curlrequest([], null, null, false)->get($endpoint, $options);
            $code     = $response->getStatusCode();
            $body     = (string) $response->getBody();
            $reply    = mb_substr('HTTP ' . $code . ' ' . str_replace($crm['apiKey'], '***', $body), 0, 255);
            if (self::crmAccepted($code, $body)) {
                return ['sent', $reply];
            }
        } catch (\Throwable $e) {
            $reply = mb_substr(str_replace($crm['apiKey'], '***', $e->getMessage()), 0, 255);
        }
        log_message('error', 'CRM did not accept a website lead: ' . $reply);

        return ['failed', $reply];
    }

    /**
     * True when the enquiry reached at least one place: the database, the CRM or the sales inbox. Once it is saved,
     * `$afterReply` leaves the CRM (and any email) until the visitor already has the answer, so nobody waits for it.
     */
    public function capture(array $d, bool $afterReply = false): bool
    {
        $model = new WebsiteEnquiryModel();
        $id    = null;
        try {
            $id = $model->insert($d, true) ?: null;
        } catch (\Throwable $e) {
            log_message('error', 'Website enquiry not saved: ' . $e->getMessage());
        }
        if ($id !== null && $afterReply) {
            register_shutdown_function(function () use ($d, $id) {
                ignore_user_abort(true);
                set_time_limit(90);
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_write_close();   // or this visitor's next page would wait for the CRM
                }
                if (function_exists('litespeed_finish_request')) {
                    litespeed_finish_request();   // Hostinger
                } elseif (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                $this->deliver($d, $id);
            });

            return true;
        }
        $delivered = $this->deliver($d, $id);

        return $id !== null || $delivered;
    }

    /** Sends a saved (or unsaved) enquiry onwards and records the result. True when the CRM or email took it. */
    private function deliver(array $d, ?int $id): bool
    {
        [$crmStatus, $reply] = $this->sendToCrm($d);
        // Sales email is off. Setting LEADS_TO in the settings file turns it on.
        $to      = (string) env('LEADS_TO');
        $emailed = $to !== '' && $this->emailSales($d, $to);

        if ($id !== null) {
            try {
                (new WebsiteEnquiryModel())->update($id, ['crm_status' => $crmStatus, 'crm_reply' => $reply, 'emailed' => (int) $emailed]);
            } catch (\Throwable $e) {
                log_message('error', 'Website enquiry ' . $id . ' result not saved: ' . $e->getMessage());
            }
        }

        return $crmStatus === 'sent' || $emailed;
    }

    private function emailSales(array $d, string $to): bool
    {
        try {
            $lines = ['New enquiry from the website', '', 'Name: ' . ($d['name'] ?: '(not given)'), 'Phone: ' . $d['phone']];
            if ($d['email'] !== '') {
                $lines[] = 'Email: ' . $d['email'];
            }
            foreach (self::LABELS as $key => $label) {
                if ($d[$key] !== '') {
                    $lines[] = $label . ': ' . $d[$key];
                }
            }
            $digits  = preg_replace('/\D+/', '', $d['phone']);
            $lines[] = '';
            $lines[] = 'Reply on WhatsApp: https://wa.me/' . (strlen($digits) === 10 ? '91' : '') . $digits;

            $email = \Config\Services::email();
            $email->setFrom(config('Email')->fromEmail, 'ANGC Infra website');
            $email->setTo($to);
            if ($d['email'] !== '') {
                $email->setReplyTo($d['email']);
            }
            $email->setSubject('New enquiry: ' . ($d['name'] ?: $d['phone']) . ' (' . $d['project'] . ')');
            $email->setMailType('text');
            $email->setMessage(implode("\n", $lines));

            return (bool) $email->send();
        } catch (\Throwable $e) {
            log_message('error', 'Website enquiry email failed: ' . $e->getMessage());

            return false;
        }
    }
}
