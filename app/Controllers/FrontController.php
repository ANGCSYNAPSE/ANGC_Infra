<?php 

namespace App\Controllers;


class FrontController extends BaseController
{
    protected $helpers = ['form', 'url'];

    /**
     * Shared payload for public brochure pages.
     *
     * These pages do not render user records. Loading every user (and every
     * column) here previously made each public route wait for an unnecessary,
     * increasingly expensive database query.
     */
    protected function publicPageData(string $title = 'Nivara Grand'): array
    {
        return [
            'title'    => $title,
            'loggedIn' => $this->session->get('isLoggedIn') ? '0' : '1',
        ];
    }

    public function index()
    {
        // The public home page is the ANGC Infra single-page site (React build,
        // copied to public/angc-home.html). If the file is ever missing, fall
        // back to the previous server-rendered page rather than a blank screen.
        $home = FCPATH . 'angc-home.html';
        if (is_file($home)) {
            return $this->response
                ->setHeader('Content-Type', 'text/html; charset=UTF-8')
                ->setBody(file_get_contents($home));
        }

        return view('frontend/index', $this->publicPageData());
    }

    /** JSON used by the static home page's navbar: Login when signed out, Dashboard when signed in. */
    public function authStatus()
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['loggedIn' => (bool) $this->session->get('isLoggedIn')]);
    }

    public function about()
    {
        return view('frontend/about', $this->publicPageData());
    }

    public function contact()
    {
        return view('frontend/contact', $this->publicPageData());
    }

    /** Create a lead in the CRM from the public Contact Us form. */
    public function submitContact()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[120]',
            'email'   => 'required|valid_email|max_length[190]',
            'phone'   => 'required|min_length[10]|max_length[25]',
            'subject' => 'required|min_length[3]|max_length[160]',
            'message' => 'required|min_length[10]|max_length[3000]',
        ];

        if (! $this->validate($rules)) {
            if ($this->request->isAJAX()) {
                $errors = $this->validator->getErrors();
                return $this->contactResult(false, (string) reset($errors), 422);
            }

            return redirect()->to('/contact')->withInput()
                ->with('contact_errors', $this->validator->getErrors());
        }

        $name    = trim((string) $this->request->getPost('name'));
        $email   = trim((string) $this->request->getPost('email'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $subject = trim((string) $this->request->getPost('subject'));
        $message = trim((string) $this->request->getPost('message'));

        // The CRM expects the local mobile number with country_code separately.
        $mobile = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($mobile, '91') && strlen($mobile) === 12) {
            $mobile = substr($mobile, 2);
        }
        if (strlen($mobile) !== 10) {
            if ($this->request->isAJAX()) {
                return $this->contactResult(false, 'Please enter a valid 10-digit mobile number.', 422);
            }

            return redirect()->to('/contact')->withInput()
                ->with('contact_errors', ['phone' => 'Please enter a valid 10-digit mobile number.']);
        }

        // Keep vendor credentials out of source control. Configure these only
        // in .env on each environment, e.g. crm.apiKey and crm.projectId.
        $apiKey   = trim((string) env('crm.apiKey'));
        $endpoint = trim((string) env('crm.leadEndpoint')) ?: 'https://grandsapphire.tranquilcrmone.in/v2/createlead';
        // Configure the Nivara Grand CRM project explicitly for this deployment.
        $projectId = trim((string) env('crm.projectId'));
        if ($apiKey === '' || $projectId === '') {
            log_message('error', '[Contact] CRM API key or project ID is not configured.');
            return $this->contactResult(false, 'Contact service is temporarily unavailable. Please call us instead.', 503);
        }

        try {
            $response = \Config\Services::curlrequest()->get($endpoint, [
                'http_errors' => false,
                'timeout'     => 15,
                'verify'      => $this->crmVerify(),
                'query'       => [
                    'api_key'         => $apiKey,
                    'country_code'    => '91',
                    'mobile_number'   => $mobile,
                    'project_id'      => $projectId,
                    'project_id_type' => 'id',
                    'source_type'     => trim((string) env('crm.sourceType')) ?: '21',
                    // Match Tranquil CRM's documented website-lead source.
                    'sub_source'      => 'WebForm',
                    'campaign_name'   => 'Nivara Grand Website',
                    'customer_name'   => $name,
                    'email'           => $email,
                    'remark'          => 'Subject: ' . $subject . "\n" . $message,
                ],
            ]);
            $payload = $this->parseCrmBody((string) $response->getBody());
            if ($response->getStatusCode() >= 400 || ! is_array($payload)) {
                log_message('error', '[CRM] unreadable reply (HTTP ' . $response->getStatusCode() . '): ' . mb_substr((string) $response->getBody(), 0, 300));
                throw new \RuntimeException('CRM returned HTTP ' . $response->getStatusCode());
            }
            if (! $this->crmOk($payload)) {
                return $this->contactResult(false, (string) ($payload['msg'] ?? $payload['message'] ?? 'We could not submit your enquiry. Please try again.'), 422);
            }
        } catch (\Throwable $e) {
            log_message('error', '[Contact] CRM submission failed: ' . $e->getMessage());
            return $this->contactResult(false, 'Your enquiry could not be submitted right now. Please call us or try again shortly.', 503);
        }

        return $this->contactResult(true, 'Thank you. Your enquiry has been received and our team will get back to you shortly.');
    }

    /**
     * Home-page "Initiate Conversation" modal -> CRM lead.
     *
     * The static React page cannot hold the CRM key, so it posts JSON here and
     * the key/project stay in .env (crm.apiKey, crm.projectId, crm.leadEndpoint,
     * optional crm.sourceType, default 21).
     */
    public function submitInquiry()
    {
        $json = $this->request->getJSON(true);
        $json = is_array($json) ? $json : [];
        $out  = fn(bool $ok, string $msg, int $code = 200) =>
            $this->response->setStatusCode($code)->setJSON(['ok' => $ok, 'message' => $msg]);

        // 6 inquiries a minute per IP is plenty for a human.
        if (! \Config\Services::throttler()->check('inquiry_' . md5($this->request->getIPAddress()), 6, MINUTE)) {
            return $out(false, 'Too many attempts. Please wait a minute and try again.', 429);
        }

        $name  = trim((string) ($json['name'] ?? ''));
        $phone = trim((string) ($json['phone'] ?? ''));
        $email = trim((string) ($json['email'] ?? ''));
        $alloc = trim((string) ($json['allocation'] ?? ''));
        $notes = trim((string) ($json['notes'] ?? ''));
        $ref   = trim((string) ($json['referenceId'] ?? ''));

        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            return $out(false, 'Please enter your full name.', 422);
        }
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $out(false, 'Please enter a valid email address.', 422);
        }
        $mobile = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($mobile, '91') && strlen($mobile) === 12) {
            $mobile = substr($mobile, 2);
        }
        if (strlen($mobile) !== 10) {
            return $out(false, 'Please enter a valid 10-digit mobile number.', 422);
        }

        $apiKey    = trim((string) env('crm.apiKey'));
        $endpoint  = trim((string) env('crm.leadEndpoint')) ?: 'https://grandsapphire.tranquilcrmone.in/v2/createlead';
        $projectId = trim((string) env('crm.projectId'));
        if ($apiKey === '' || $projectId === '') {
            log_message('error', '[Inquiry] CRM API key or project ID is not configured.');
            return $out(false, 'Inquiry service is temporarily unavailable. Please call us instead.', 503);
        }

        $remark = trim(($ref !== '' ? "Ref: {$ref}\n" : '')
            . ($alloc !== '' ? "Capital allocation: {$alloc}\n" : '')
            . ($notes !== '' ? 'Requirements: ' . mb_substr($notes, 0, 2000) : ''));

        try {
            $response = \Config\Services::curlrequest()->get($endpoint, [
                'http_errors' => false,
                'timeout'     => 15,
                'verify'      => $this->crmVerify(),
                'query'       => [
                    'api_key'         => $apiKey,
                    'country_code'    => '91',
                    'mobile_number'   => $mobile,
                    'project_id'      => $projectId,
                    'project_id_type' => 'id',
                    'source_type'     => trim((string) env('crm.sourceType')) ?: '21',
                    'sub_source'      => 'WebForm',
                    'campaign_name'   => 'Nivara Grand Website',
                    'customer_name'   => $name,
                    'email'           => $email,
                    'remark'          => $remark,
                ],
            ]);
            $payload = $this->parseCrmBody((string) $response->getBody());
            if ($response->getStatusCode() >= 400 || ! is_array($payload)) {
                log_message('error', '[CRM] unreadable reply (HTTP ' . $response->getStatusCode() . '): ' . mb_substr((string) $response->getBody(), 0, 300));
                throw new \RuntimeException('CRM returned HTTP ' . $response->getStatusCode());
            }
            if (! $this->crmOk($payload)) {
                $msg = (string) ($payload['msg'] ?? $payload['message'] ?? '');
                // A repeat enquiry is already with the sales team — not a failure for the visitor.
                if (stripos($msg, 'duplicate') !== false) {
                    return $out(true, 'Your inquiry is already with our team. We will be in touch shortly.');
                }
                log_message('error', '[Inquiry] CRM rejected lead: ' . $msg);
                return $out(false, 'We could not submit your inquiry. Please try again or call us.', 422);
            }
        } catch (\Throwable $e) {
            log_message('error', '[Inquiry] CRM submission failed: ' . $e->getMessage());
            return $out(false, 'Your inquiry could not be submitted right now. Please call us or try again shortly.', 503);
        }

        return $out(true, 'Inquiry received.');
    }

    /** Decode the CRM reply, tolerating a BOM or stray text around the JSON. */
    private function parseCrmBody(string $body): ?array
    {
        $body = trim(preg_replace('/^\xEF\xBB\xBF/', '', $body));
        $data = json_decode($body, true);
        if (is_array($data)) {
            return $data;
        }
        $a = strpos($body, '{');
        $b = strrpos($body, '}');
        if ($a !== false && $b !== false && $b > $a) {
            $data = json_decode(substr($body, $a, $b - $a + 1), true);
            if (is_array($data)) {
                return $data;
            }
        }

        return null;
    }

    /** The CRM reports success as status true on the documented API, "success" on newer ones. */
    private function crmOk(array $payload): bool
    {
        $st = $payload['status'] ?? false;

        return $st === true || $st === 1 || in_array(strtolower((string) $st), ['true', '1', 'success', 'ok'], true);
    }

    /**
     * TLS verification for the CRM call. Stays ON. Where PHP has no CA bundle
     * configured (typical on a local Windows install) set crm.caBundle in .env
     * to a CA bundle file; production normally needs nothing.
     */
    private function crmVerify()
    {
        $bundle = trim((string) env('crm.caBundle'));

        return ($bundle !== '' && is_file($bundle)) ? $bundle : true;
    }

    /** Return JSON to the asynchronous contact form, or preserve normal form fallback. */
    private function contactResult(bool $success, string $message, int $statusCode = 200)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($statusCode)->setJSON([
                'ok'         => $success,
                'message'    => $message,
                // CSRF regeneration is enabled, so hand the next valid token
                // back to the page after every asynchronous request.
                'csrf_token' => csrf_hash(),
            ]);
        }

        $redirect = redirect()->to('/contact');

        return $success
            ? $redirect->with('contact_success', $message)
            : $redirect->withInput()->with('contact_error', $message);
    }

    public function cookiePolicy()
    {
        return view('frontend/cookie_policy', $this->publicPageData());
    }

    public function tnc()
    {
        return view('frontend/tnc', $this->publicPageData());
    }

    public function privacy()
    {
        return view('frontend/privacy', $this->publicPageData());
    }

    public function projects()
    {
        return view('frontend/projects', $this->publicPageData());
    }

    /** All public project links describe the Nivara Grand plotting project. */
    public function project(string $variant = 'a')
    {
        return view('frontend/nivara_grand', $this->publicPageData());
    }

    public function faq()
    {
        return view('frontend/faq', $this->publicPageData());
    }

    public function test()
    {
        return view('frontend/test', $this->publicPageData());
    }

    public function refund()
    {
        return view('frontend/refund', $this->publicPageData());
    }

    public function cancellation()
    {
        return view('frontend/cancellation', $this->publicPageData());
    }
}
