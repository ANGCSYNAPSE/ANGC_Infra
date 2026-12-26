<?php namespace App\Controllers;

use App\Models\SettingModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;

class SettingController extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        // Load the model
        $this->settingModel = new SettingModel();
    }

    /**
     * Displays the general settings management dashboard.
     */
    public function index()
    {
        // Fetch the required settings by their keys
        $settings = [
            'maintenance_mode' => $this->settingModel->getSetting('maintenance_mode'),
            'app_status'       => $this->settingModel->getSetting('app_status'),
            // Show/hide the admin dashboard "Registry Overview — Distribution"
            // section. Default OFF (hidden) until there is meaningful data.
            'registry_chart_enabled' => $this->settingModel->getSetting('registry_chart_enabled') ?? 'false',
            // Is the T&C deactivation/forfeiture clause in force? Off by
            // default — the overdue notices announced it for a long time while
            // nothing carried it out.
            'deactivation_policy_enabled' => $this->settingModel->getSetting('deactivation_policy_enabled') ?? 'false',
            // Master switch for the Company-Broker capability (register/convert as
            // a company, GST invoicing, company teams). Default OFF — gates the
            // onboarding entry points only; existing companies keep their treatment.
            'company_broker_enabled' => $this->settingModel->getSetting('company_broker_enabled') ?? 'false',
            'tds_receivable'   => $this->settingModel->getSetting('tds_receivable') ?? '0.00',
            'tds_payable'      => $this->settingModel->getSetting('tds_payable') ?? '0.00',
            'gst_deductable'   => $this->settingModel->getSetting('gst_deductable') ?? '0.00',
            // Broker registration fee — configurable so it's never hardcoded.
            // Default 5100 if the row doesn't exist yet.
            'broker_registration_fee' => $this->settingModel->getSetting('broker_registration_fee') ?? '5100',
            // Per-unit admin cost deducted for each unit when a refund is done.
            // Default 0 if the row doesn't exist yet.
            'refund_admin_cost_per_unit' => $this->settingModel->getSetting('refund_admin_cost_per_unit') ?? '0',
            // Lifetime income rate (percent of daily sales pool). 0 = switched off.
            // Default 1 (the historical 1%) if the row doesn't exist yet.
            // The company/master account that never earns commission (its share
            // rolls into the Company pool). Defaults to user id 1.
            'company_account_user_id' => $this->settingModel->getSetting('company_account_user_id') ?? '1',
            // Refundable-commission cap %. Commission earned above this (the top
            // band, e.g. 14.5%→18%) is retained on a refund — not clawed back and
            // not shown on the distribution. Defaults to 14.5.
            'commission_refundable_cap_percent' => $this->settingModel->getSetting('commission_refundable_cap_percent') ?? '14.5',
            // Referral QR & share sheet — the QR-code + share-via buttons on the
            // user's referral link. Default ON for everyone; admins can switch it
            // off globally here. Stored 'true'/'false'; absent = on.
            'referral_share_enabled' => $this->settingModel->getSetting('referral_share_enabled') ?? 'true',
        ];

        // Fetch tax history
        $db = \Config\Database::connect();
        $tax_history = $db->table('tax_rates_history')->orderBy('effective_date', 'DESC')->get()->getResultArray();

        // ── Per-project settings ──────────────────────────────────────────────
        // One project at a time, chosen with ?project= (defaults to the first).
        // For each per-project key the view gets the effective value, the company
        // value behind it, and whether this project is inheriting — so "set to
        // the same number on purpose" is distinguishable from "never configured".
        $projects  = (new \App\Models\ProjectModel())->orderBy('id', 'ASC')->findAll();
        $projectId = (int) ($this->request->getGet('project') ?? 0);
        $validIds  = array_map(static fn($p) => (int) $p['id'], $projects);
        if (!in_array($projectId, $validIds, true)) {
            $projectId = $validIds[0] ?? 0;
        }

        $projectSettings = $projectId > 0
            ? (new \App\Services\ProjectSettingService())->forProject($projectId)
            : [];

        // Unit price of the selected project, so the refund admin cost can be
        // shown as a share of what a unit actually costs. A flat ₹10,000 read as
        // reasonable until you saw it was two thirds of a Nova Grid plot.
        $selectedProject = null;
        foreach ($projects as $p) {
            if ((int) $p['id'] === $projectId) { $selectedProject = $p; break; }
        }

        $data = [
            'title'           => 'Application Settings',
            'settings'        => $settings,
            'tax_history'     => $tax_history,
            'projects'        => $projects,
            'projectId'       => $projectId,
            'selectedProject' => $selectedProject,
            'projectSettings' => $projectSettings,
            'alerts'          => view('layouts/_alerts'), // Assuming this view partial exists
        ];

        return view('settings/appsettings', $data);
    }

    /** True if the logged-in user is a full admin. */
    private function isAdminUser(): bool
    {
        return (int) session()->get('verified') === 4
            || strtolower((string) session()->get('role_name')) === 'admin';
    }

    /**
     * Integrations settings — WhatsApp API + SMS provider credentials.
     * Stored as key-value settings now, for use by the app in coming days.
     */
    public function integrations()
    {
        $keys = [
            // WhatsApp
            'whatsapp_enabled', 'whatsapp_provider', 'whatsapp_api_url', 'whatsapp_api_token',
            'whatsapp_phone_number_id', 'whatsapp_business_account_id',
            // SMS
            'sms_enabled', 'sms_provider', 'sms_api_url', 'sms_api_key', 'sms_sender_id', 'sms_route',
            // Razorpay (payment gateway)
            'razorpay_key_id', 'razorpay_key_secret', 'razorpay_api_base', 'razorpay_webhook_secret',
        ];
        $integration = [];
        foreach ($keys as $k) {
            $integration[$k] = $this->settingModel->getSetting($k);
        }
        // A saved secret is never sent back to the browser; the form only says that one exists.
        $integration = self::withoutSecrets($integration);
        // Show the effective (DB > .env) Razorpay source so the admin knows what
        // is actually driving payments right now.
        $integration['razorpay_effective_source'] = function_exists('rzp_conf') ? (rzp_conf()['source'] ?? 'env') : 'env';
        // Which Razorpay world we are talking to, and whether that matches the
        // environment (test keys on staging, live keys only in production).
        $integration['razorpay_mode']         = function_exists('rzp_mode') ? rzp_mode() : 'unknown';
        $integration['razorpay_mode_warning'] = function_exists('rzp_mode_warning') ? rzp_mode_warning() : null;

        return view('settings/integrations', [
            'title'       => 'Integrations',
            'integration' => $integration,
        ]);
    }

    /** Save WhatsApp API credentials. */
    public function updateWhatsapp()
    {
        if (!$this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access.');
        }
        $map = [
            'whatsapp_enabled'            => $this->request->getPost('whatsapp_enabled') ? '1' : '0',
            'whatsapp_provider'           => (string) $this->request->getPost('whatsapp_provider'),
            'whatsapp_api_url'            => (string) $this->request->getPost('whatsapp_api_url'),
            'whatsapp_phone_number_id'    => (string) $this->request->getPost('whatsapp_phone_number_id'),
            'whatsapp_business_account_id'=> (string) $this->request->getPost('whatsapp_business_account_id'),
        ];
        foreach ($map as $k => $v) {
            $this->settingModel->setSetting($k, trim($v));
        }
        $this->saveSecret('whatsapp_api_token');
        return redirect()->to('/settings/integrations')->with('success', 'WhatsApp API settings saved.');
    }

    /** Save SMS provider credentials. */
    public function updateSms()
    {
        if (!$this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access.');
        }
        $map = [
            'sms_enabled'   => $this->request->getPost('sms_enabled') ? '1' : '0',
            'sms_provider'  => (string) $this->request->getPost('sms_provider'),
            'sms_api_url'   => (string) $this->request->getPost('sms_api_url'),

            'sms_sender_id' => (string) $this->request->getPost('sms_sender_id'),
            'sms_route'     => (string) $this->request->getPost('sms_route'),
        ];
        foreach ($map as $k => $v) {
            $this->settingModel->setSetting($k, trim($v));
        }
        $this->saveSecret('sms_api_key');
        return redirect()->to('/settings/integrations')->with('success', 'SMS provider settings saved.');
    }

    /**
     * Razorpay credentials. A blank Key ID clears the saved set, so the .env keys are used again.
     * A blank secret keeps the saved one (it is never shown), unless its "remove" box is ticked.
     */
    public function updateRazorpay()
    {
        if (!$this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access.');
        }

        $keyId  = trim((string) $this->request->getPost('razorpay_key_id'));
        $secret = trim((string) $this->request->getPost('razorpay_key_secret'));

        // Both or neither: a Key ID with no secret anywhere would break every payment.
        if (($keyId === '' && $secret !== '')
            || ($keyId !== '' && $secret === '' && (string) $this->settingModel->getSetting('razorpay_key_secret') === '')) {
            return redirect()->to('/settings/integrations')
                ->with('error', 'Provide BOTH Razorpay Key ID and Key Secret to use DB credentials, or leave both blank to use the .env keys.');
        }

        $this->settingModel->setSetting('razorpay_key_id', $keyId);
        $this->settingModel->setSetting('razorpay_api_base', trim((string) $this->request->getPost('razorpay_api_base')));
        if ($keyId === '') {
            $this->settingModel->setSetting('razorpay_key_secret', '');
            $this->settingModel->setSetting('razorpay_webhook_secret', trim((string) $this->request->getPost('razorpay_webhook_secret')));
        } else {
            $this->saveSecret('razorpay_key_secret');
            $this->saveSecret('razorpay_webhook_secret');
        }

        $src = ($keyId !== '') ? 'database credentials' : 'the .env credentials (DB fields cleared)';
        return redirect()->to('/settings/integrations')->with('success', 'Razorpay settings saved — now using ' . $src . '.');
    }

    /** Settings that must never appear in a page. */
    public const SECRET_KEYS = ['whatsapp_api_token', 'sms_api_key', 'razorpay_key_secret', 'razorpay_webhook_secret',
        'email_smtp_pass', 'email_api_key'];

    /** The values with every secret blanked, plus "<key>_saved" saying whether one is stored. */
    public static function withoutSecrets(array $values): array
    {
        foreach (self::SECRET_KEYS as $key) {
            if (array_key_exists($key, $values)) {
                $values[$key . '_saved'] = trim((string) $values[$key]) !== '';
                $values[$key]            = '';
            }
        }

        return $values;
    }

    /** What to store for a posted secret: null means "leave the saved value alone". */
    public static function postedSecret(?string $typed, bool $remove): ?string
    {
        if ($remove) {
            return '';
        }
        $typed = trim((string) $typed);

        return $typed === '' ? null : $typed;
    }

    private function saveSecret(string $key): void
    {
        $value = self::postedSecret($this->request->getPost($key), (bool) $this->request->getPost('clear_' . $key));
        if ($value !== null) {
            $this->settingModel->setSetting($key, $value);
        }
    }

    /**
     * Displays the email settings configuration form.
     */
    public function emailSettings()
    {
        $keys = [
            'email_provider', 'email_api_key', 'email_api_url',
            'email_protocol', 'email_smtp_host', 'email_smtp_port', 'email_smtp_user',
            'email_smtp_pass', 'email_smtp_crypto', 'email_from_name', 'email_from_address'
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = $this->settingModel->getSetting($key);
        }
        // Default provider to SMTP for existing installs that predate this field.
        $settings['email_provider'] = $settings['email_provider'] ?: 'smtp';
        $settings = self::withoutSecrets($settings);

        $data = [
            'title'    => 'Email Configuration Settings',
            'settings' => $settings,
            'alerts'   => view('layouts/_alerts'),
        ];

        return view('settings/mailsettings', $data);
    }

    /**
     * Mail diagnostics, in the browser.
     *
     * The same report as `php spark email:diagnose`, for the common case of a
     * shared host with no shell access. It lives INSIDE the settings route
     * group, so it inherits `auth` + `permission:settings:manage` — deliberately
     * not a standalone file at the web root. A drop-in diag.php is reachable by
     * anyone who guesses the name, which is how public/diag2.php ended up
     * serving stack traces of live data to the internet.
     *
     * ?connect=1 additionally opens the SMTP session and authenticates. It is
     * opt-in because it makes an outbound connection that can sit for the
     * timeout; nothing is ever sent to anybody.
     *
     * MailDiagnosticService reports credentials as a length, never a value, so
     * this page cannot disclose the key it is diagnosing.
     */
    public function mailDiagnose()
    {
        $svc = new \App\Services\MailDiagnosticService();

        $data = [
            'title'  => 'Email Diagnostics',
            'report' => $svc->report(),
            'probe'  => $this->request->getGet('connect') ? $svc->connect() : null,
            'alerts' => view('layouts/_alerts'),
        ];

        return view('settings/maildiagnose', $data);
    }

    /**
     * Send a diagnostic test message.
     *
     * Separate POST endpoint rather than a GET parameter: this one actually
     * sends mail, so it must not be repeatable by a refresh or a prefetch.
     * Inherits the settings group's auth + permission filters.
     */
    public function mailTestSend()
    {
        $to = trim((string) $this->request->getPost('to'));

        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to('settings/maildiagnose')
                ->with('error', 'Enter a valid email address to send the test to.');
        }

        $result = (new \App\Services\MailDiagnosticService())->sendTest($to);

        // The outcome is put in the flash rather than re-rendered, so a refresh
        // does not send a second message.
        return redirect()->to('settings/maildiagnose')->with('testResult', $result);
    }

    /**
     * Toggles the value of a specific general setting key.
     * Requires POST request with 'key' and 'value'.
     */
    public function toggleSetting()
    {
        if (!$this->request->is('post')) {
            // This happens if the user tries to access the toggle URL directly in the browser (GET).
            return redirect()->back()->with('error', 'Invalid request method. This action requires a POST submission.');
        }

        $key = $this->request->getPost('key');
        $newValue = $this->request->getPost('value');

        // Simple validation for keys and values
        if (!in_array($key, ['maintenance_mode', 'app_status', 'registry_chart_enabled', 'company_broker_enabled', 'referral_share_enabled', 'deactivation_policy_enabled'])) {
            return redirect()->back()->with('error', 'Invalid setting key provided.');
        }

        if (!in_array($newValue, ['true', 'false'])) {
            return redirect()->back()->with('error', 'Invalid setting value provided. Must be "true" or "false".');
        }

        // Update the database using the SettingModel
        if ($this->settingModel->setSetting($key, $newValue)) {
            $status = ($newValue === 'true') ? 'enabled' : 'disabled';
            $keyName = str_replace('_', ' ', $key);
            $message = ucwords($keyName) . " successfully **{$status}**.";
            return redirect()->back()->with('success', $message);
        } else {
            return redirect()->back()->with('error', 'Failed to update setting in the database.');
        }
    }

    /**
     * Updates numeric tax and financial settings from the dashboard.
     */
    public function updateTaxSettings()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        // Validate that inputs are properly formatted decimal numbers and include an effective date
        $rules = [
            'tds_receivable' => 'required|numeric',
            'tds_payable'    => 'required|numeric',
            'gst_deductable' => 'required|numeric',
            'effective_date' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please provide valid numeric values and an effective date for tax settings.');
        }

        $postData = $this->request->getPost();
        
        // 1. Update active current settings in the main 'settings' table
        $keys = ['tds_receivable', 'tds_payable', 'gst_deductable'];
        foreach ($keys as $key) {
            $this->settingModel->setSetting($key, $postData[$key]);
        }

        // 2. Insert the snapshot into the history table
        $db = \Config\Database::connect();
        $historyData = [
            'tds_receivable' => $postData['tds_receivable'],
            'tds_payable'    => $postData['tds_payable'],
            'gst_deductable' => $postData['gst_deductable'],
            'effective_date' => $postData['effective_date'],
        ];
        $db->table('tax_rates_history')->insert($historyData);

        return redirect()->back()->with('success', 'Tax & Financial settings updated and history recorded successfully.');
    }

    /**
     * Updates the broker registration fee.
     * Requires POST with 'broker_registration_fee' (positive integer rupees).
     *
     * The fee is read by PaymentController::getBrokerRegFee() for broker
     * registration charges and for crediting the fee against a broker's
     * first unit purchase. Keeping it in settings means it never has to be
     * hardcoded again.
     */
    public function updateBrokerFee()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $rules = [
            // Whole rupees, 0 or more. 0 = free registration (no payment step);
            // any positive value keeps the paid-registration flow.
            'broker_registration_fee' => 'required|is_natural',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Broker registration fee must be a whole number (0 for free registration).'
            );
        }

        $fee = (int) $this->request->getPost('broker_registration_fee');

        if ($this->settingModel->setSetting('broker_registration_fee', (string) $fee)) {
            return redirect()->back()->with(
                'success',
                'Broker registration fee updated to ₹' . number_format($fee) . '.'
            );
        }
        return redirect()->back()->with('error', 'Failed to update broker registration fee.');
    }

    // =========================================================================
    //  Per-project settings
    // =========================================================================
    //
    // A handful of settings cannot be one company-wide number, because the
    // projects they apply to are not comparable. refund_admin_cost_per_unit at
    // ₹10,000 was 9.1% of a HYBRID FARMIN unit (base ₹1,10,000) but 66.7% of a
    // Nova Grid plot (base ₹15,000) — a refund on a plot confiscated roughly
    // half its value. Nobody chose that; the setting had nowhere else to live.
    //
    // Which keys may vary is fixed in ProjectSettingService::PER_PROJECT_KEYS,
    // so a statutory rate cannot be forked per project even by a crafted POST.

    /** Human labels + input rules for the per-project keys. */
    private const PROJECT_SETTING_META = [
        'refund_admin_cost_per_unit' => [
            'label' => 'Refund admin cost per unit',
            'rule'  => 'required|numeric|greater_than_equal_to[0]',
            'unit'  => '₹',
            'error' => 'Refund admin cost must be a number of ₹0 or more.',
        ],
        'commission_refundable_cap_percent' => [
            'label' => 'Refundable commission cap',
            'rule'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'unit'  => '%',
            'error' => 'Refundable cap must be a percentage between 0 and 100.',
        ],
        'purchase_with_pending_payment' => [
            'label' => 'Block purchase while dues are open',
            'rule'  => 'required|in_list[0,1]',
            'unit'  => '',
            'error' => 'This setting must be either on or off.',
        ],
    ];

    /**
     * Set the COMPANY default for a key that also has per-project overrides.
     *
     * These settings used to have two editors: a card in Financial & Tax and a
     * row in the project table. Two controls for one value invites the reading
     * "I changed it in the card, so it changed" — when the card only moves the
     * default that overriding projects ignore. Both now live in one row, so the
     * company value and the project value are edited side by side and the
     * relationship between them is visible.
     *
     * Replaces updateRefundAdminCost() and updateCommissionCap(), which did the
     * same validate-and-set for one key each.
     *
     * POST settings/company-default/update — key, value.
     */
    public function updateCompanyDefault()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->isAdminUser()) {
            return redirect()->back()->with('error', 'You are not authorised to change settings.');
        }

        $key = (string) $this->request->getPost('key');
        if (!isset(self::PROJECT_SETTING_META[$key])) {
            return redirect()->back()->with('error', 'Unknown setting.');
        }

        $meta = self::PROJECT_SETTING_META[$key];
        if (!$this->validate([$key => $meta['rule']])) {
            return redirect()->back()->withInput()->with('error', $meta['error']);
        }

        $value = (string) $this->request->getPost($key);

        if (!$this->settingModel->setSetting($key, $value)) {
            return redirect()->back()->with('error', 'Could not save the company default. Please try again.');
        }

        // Say plainly which projects this did NOT reach, so nobody reads a
        // successful save as "applied everywhere".
        $overriding = (new \App\Services\ProjectSettingService())->projectsOverriding($key);
        $note = empty($overriding)
            ? ' It applies to every project.'
            : ' Projects with their own value are unaffected: ' . implode(', ', $overriding) . '.';

        return redirect()->back()->with(
            'success',
            $meta['label'] . ' company default set to ' . $meta['unit'] . $value . '.' . $note
        );
    }

    /**
     * Set one project's override for one key.
     * POST settings/project-setting/update — project_id, key, value.
     */
    public function updateProjectSetting()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->isAdminUser()) {
            return redirect()->back()->with('error', 'You are not authorised to change project settings.');
        }

        $key       = (string) $this->request->getPost('key');
        $projectId = (int) $this->request->getPost('project_id');

        // Reject unknown/company-wide keys before touching the database. Writing
        // a row nothing reads would leave the admin believing the change took.
        if (!isset(self::PROJECT_SETTING_META[$key])
            || !\App\Services\ProjectSettingService::isPerProject($key)) {
            return redirect()->back()->with('error', 'That setting cannot be set per project.');
        }
        if ($projectId <= 0 || !(new \App\Models\ProjectModel())->find($projectId)) {
            return redirect()->back()->with('error', 'Please choose a valid project.');
        }

        $meta = self::PROJECT_SETTING_META[$key];
        if (!$this->validate([$key => $meta['rule']])) {
            return redirect()->back()->withInput()->with('error', $meta['error']);
        }

        $value   = (string) $this->request->getPost($key);
        $service = new \App\Services\ProjectSettingService();

        try {
            $ok = $service->setOverride($key, $projectId, $value);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        if (!$ok) {
            return redirect()->back()->with('error', 'Could not save the override. Please try again.');
        }

        $project = (new \App\Models\ProjectModel())->find($projectId);
        return redirect()->back()->with(
            'success',
            $meta['label'] . ' for ' . ($project['project_name'] ?? ('project ' . $projectId))
            . ' set to ' . $meta['unit'] . $value . '.'
        );
    }

    /**
     * Drop a project's override so it inherits the company value again.
     * POST settings/project-setting/clear — project_id, key.
     */
    public function clearProjectSetting()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->isAdminUser()) {
            return redirect()->back()->with('error', 'You are not authorised to change project settings.');
        }

        $key       = (string) $this->request->getPost('key');
        $projectId = (int) $this->request->getPost('project_id');

        if (!isset(self::PROJECT_SETTING_META[$key]) || $projectId <= 0) {
            return redirect()->back()->with('error', 'That setting cannot be reset.');
        }

        (new \App\Services\ProjectSettingService())->clearOverride($key, $projectId);

        return redirect()->back()->with(
            'success',
            self::PROJECT_SETTING_META[$key]['label'] . ' now follows the company default again.'
        );
    }

    /**
     * Retired. Lifetime income is permanently stopped — the admin endpoint,
     * the income:distribute-lifetime command and this setting are all inert.
     * Kept as a stub so a stale bookmark or cached form POST fails loudly
     * rather than silently writing a setting nothing reads.
     *
     * POST settings/update-lifetime-income-rate
     */
    public function updateLifetimeIncomeRate()
    {
        return redirect()->back()->with(
            'error',
            'Lifetime income has been permanently discontinued — this rate no longer exists.'
        );
    }

    /**
     * Sets which user is the company/master account. That account never earns
     * commission (direct or pass-up) in either the live verification flow or the
     * Rebuild button — its share rolls into the Company pool — and its rank is
     * locked. Must be an existing user id.
     *
     * POST settings/update-company-account
     */
    public function updateCompanyAccountUser()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $rules = [
            'company_account_user_id' => 'required|is_natural_no_zero|is_not_unique[users.id]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with(
                'error',
                'The company/master account must be a valid, existing user id.'
            );
        }

        $uid = (int) $this->request->getPost('company_account_user_id');

        if ($this->settingModel->setSetting('company_account_user_id', (string) $uid)) {
            return redirect()->back()->with(
                'success',
                'Company/master account set to user id ' . $uid . '. This account will not earn commission and its rank is locked.'
            );
        }
        return redirect()->back()->with('error', 'Failed to update the company/master account.');
    }

    /**
     * Rebuilds the entire income ledger on the CURRENT rank structure so that
     * every commission-bearing sale distributes exactly the top rank % (the
     * ceiling defined in the `ranks` table — 18% here). In one atomic step:
     *
     *   1. LIFETIME + rank/REWARD income is set to 0 (rows kept for audit).
     *   2. DIRECT + PASSUP are recomputed with the differential model:
     *        DIRECT = amount_paid * (sponsor's current rank_value / 100)
     *        PASSUP = amount_paid * (upline_rank - running_baseline) / 100,
     *                 walking up the chain, each upline paid only the positive
     *                 differential, every rank capped at the ceiling.
     *      Direct + all pass-ups telescope to the highest rank reached (<= 18%).
     *   3. COMPANY remainder makes each payment total exactly the ceiling: the
     *      undistributed part (ceiling - chain's top rank), or the FULL ceiling
     *      when the sponsor cannot be resolved, is booked as `company` income on
     *      id_user = 0 — the Company's money (NOT the admin's), available for
     *      distribution later.
     *   4. users.total_income/direct/passup are recomputed from the ledger
     *      (company income is excluded from every member's totals).
     *   5. If NO verified (=3) member holds the ceiling rank, the admin (id=1)
     *      is alerted in-app so the shortfall isn't silently retained forever.
     *
     * A timestamped backup of `incomes` and the user income totals is taken
     * before any write, so the operation is reversible.
     *
     * Safety: aborts if any live commission has already been withdrawn, unless
     * the admin explicitly confirms with force=1.
     *
     * POST settings/recalculate-commissions
     */
    /**
     * DISABLED — retained for reference, not for use.
     *
     * This was a one-off repair tool. It recomputes historical commission using
     * the CURRENT rank of every sponsor, which is now wrong by design: rank
     * upgrades are routine, and a member's past commission must stay at the rate
     * they actually earned. Since incomes.commission_percent now records that
     * rate per row, a future rebuild should read the stamped value rather than
     * re-deriving it — until it does, running this would silently reprice
     * settled history.
     *
     * Re-enable deliberately, by removing this guard, once it consumes the
     * stamped rate.
     */
    private const RECALC_ENABLED = false;

    public function recalculateCommissions()
    {
        if (! self::RECALC_ENABLED) {
            return redirect()->back()->with(
                'error',
                'Commission recalculation is disabled. It reprices settled commission at '
                . 'sponsors\' current ranks, which no longer reflects what was actually earned.'
            );
        }

        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $force = (string) $this->request->getPost('force') === '1';
        $db    = \Config\Database::connect();

        // ── Safety: refuse if commission already withdrawn ─────────────────
        $wd = $db->query("SELECT COUNT(*) c, COALESCE(SUM(amount_withdrawn),0) s
                          FROM incomes
                          WHERE income_type IN('direct','passup','lifetime','reward')
                            AND status NOT IN('duplicate','returned')
                            AND amount_withdrawn > 0")->getRowArray();
        if ((int) ($wd['c'] ?? 0) > 0 && !$force) {
            return redirect()->back()->with(
                'error',
                'Recalculation blocked: ' . $wd['c'] . ' commission record(s) totalling ₹'
                . number_format((float) $wd['s'], 2) . ' have already been withdrawn. '
                . 'Recalculating already-paid commission could desync the ledger. '
                . 'Re-run with the "Force" option only if you are certain.'
            );
        }

        // ── Ranks resolve PER PROJECT (Phase 2, P2-2) ──────────────────────
        // A member's rank LEVEL is global (`users.rank_id`) but the payout % is
        // configured per project, so every % below must be read from the ladder
        // of the project the payment belongs to — never from the flat table.
        // Both helpers are memoised: the rebuild walks every payment's chain.
        $rankModel   = new \App\Models\RankModel();
        $defaultProj = (int) ($db->table('projects')->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0);

        // Registration payments are project-independent (project_id = 0) and fall
        // back to the default project's ladder — matching the live commission path.
        $projOf = static fn($projectId) => ((int) $projectId > 0) ? (int) $projectId : $defaultProj;

        $rankMemo = [];
        $rankVal  = static function ($rankId, $projectId) use ($rankModel, &$rankMemo, $projOf) {
            if ((int) $rankId === 0) {
                return 0.0;   // no rank: a plain investor (see below)
            }
            $p   = $projOf($projectId);
            $key = $rankId . ':' . $p;
            return $rankMemo[$key] ??= $rankModel->valueForProject((int) $rankId, $p);
        };

        // The ceiling a payment tops out at: the highest rank % IN ITS PROJECT.
        // Whatever isn't distributed to members up to this ceiling is retained
        // as Company income.
        $maxMemo = [];
        $maxRateOf = static function ($projectId) use ($rankModel, &$maxMemo, $projOf) {
            $p = $projOf($projectId);
            return $maxMemo[$p] ??= $rankModel->maxValueForProject($p);
        };

        // Ceiling of the default project — used for the summary label below.
        $maxRate = $maxRateOf(0);

        // rank_id(s) sitting at the ceiling of the one global ladder, wherever its rows are.
        $topRankIds = [];
        foreach ($rankModel->where('project_id', $rankModel->canonicalProjectId())->findAll() as $rk) {
            if (abs((float) $rk->rank_value - $maxRate) < 0.00001) {
                $topRankIds[] = (int) $rk->rank_id;
            }
        }
        $topRankIds = array_values(array_unique($topRankIds));

        // The company/master account never earns commission — whatever would
        // have gone to it rolls into the Company pool instead, regardless of the
        // rank it happens to be set to. Configurable; defaults to user id 1.
        $companyUserId = (int) ($this->settingModel->getSetting('company_account_user_id') ?? '1');

        // ── Load users keyed by ref_code ───────────────────────────────────
        $byRef = [];
        helper('team');
        foreach ($db->table('users')->select('id, ref_code, sponsor_id, rank_id, role_id, broker_investor, is_sub_broker')->get()->getResultArray() as $u) {
            if (is_plain_investor($u)) $u['rank_id'] = 0;   // earns no commission; his slice passes up the chain
            if (($u['ref_code'] ?? '') !== '') $byRef[$u['ref_code']] = $u;
        }

        // ── Target payments: verified AND already part of the commission flow ─
        $payments = $db->query("SELECT DISTINCT p.id, p.id_user, p.project_id, p.sale_id, p.sponsor_id,
                                       p.amount_paid, p.payment_date, p.created_at
                                FROM payments p
                                JOIN incomes i ON i.payment_id = p.id
                                WHERE p.status IN('Approved','Part')
                                  AND i.income_type IN('direct','passup','company')
                                ORDER BY p.id")->getResultArray();

        if (empty($payments)) {
            return redirect()->back()->with('error', 'No verified commission-bearing sales found to recalculate.');
        }

        // Per-payment fallback dates (sale data) used if no prior income date exists.
        $payMeta = [];
        foreach ($payments as $p) $payMeta[(int) $p['id']] = $p;

        // ── Compute the new commission rows ────────────────────────────────
        $pctLabel = static function ($v, $two = false) {
            return ($two
                ? number_format($v, 2)
                : rtrim(rtrim(number_format($v, 4, '.', ''), '0'), '.')) . '%';
        };

        $newRows      = [];
        $targetIds    = [];
        $newTotal     = 0.0;   // distributed to MEMBERS (direct + passup)
        $companyTotal = 0.0;   // retained by the COMPANY (remainder + no-sponsor)
        $companyRows  = 0;

        foreach ($payments as $p) {
            $pid = (int) $p['id'];
            $targetIds[] = $pid;
            $amt = (float) $p['amount_paid'];

            // Ceiling and percentages for THIS payment's project (P2-2).
            $payProj = $p['project_id'];
            $payMax  = $maxRateOf($payProj);

            // Running % actually paid to members. In the differential model
            // direct + all pass-ups telescope to the highest (capped) rank
            // reached in the chain — that final value is $distributedRate.
            $distributedRate = 0.0;

            $sponsor = $byRef[$p['sponsor_id']] ?? null;

            if ($sponsor) {
                // The company/master account never earns — treat it as a
                // pass-through with rank 0 so its slice falls to the Company pool.
                $sponsorIsCompany = ((int) $sponsor['id'] === $companyUserId);

                // DIRECT — immediate sponsor's current rank %, capped at the ceiling.
                $baseline = $sponsorIsCompany ? 0.0 : min($rankVal($sponsor['rank_id'], $payProj), $payMax);
                if (!$sponsorIsCompany && $baseline > 0) {
                    $direct = $amt * $baseline / 100;
                    $newRows[] = [
                        'id_user'        => $sponsor['id'],
                        'payment_id'     => $pid,
                        'project_id'     => $p['project_id'],
                        'income_type'    => 'direct',
                        'income_details' => json_encode([
                            'payment_id'        => (string) $pid,
                            'source_user_id'    => (string) $p['id_user'],
                            'rank_differential' => $pctLabel($baseline, true),
                            'recalculated'      => true,
                        ]),
                        'income_amount'   => $direct,
                        'amount_withdrawn'=> 0,
                        'status'          => 'available',
                    ];
                    $newTotal += $direct;
                }

                // PASSUP — walk up, paying each positive differential, never
                // letting the cumulative exceed the ceiling.
                $cursor = $sponsor['sponsor_id'];
                $guard  = 0;
                while ($cursor !== null && $cursor !== '' && $guard < 100 && $baseline < $payMax) {
                    $up = $byRef[$cursor] ?? null;
                    if (!$up) break;
                    // Skip the company/master account — it never earns and its
                    // rank must not raise the baseline for anyone above it.
                    if ((int) $up['id'] === $companyUserId) {
                        $cursor = $up['sponsor_id'];
                        $guard++;
                        continue;
                    }
                    $urv = min($rankVal($up['rank_id'], $payProj), $payMax);
                    if ($urv > $baseline) {
                        $diff   = $urv - $baseline;
                        $passup = $amt * $diff / 100;
                        $newRows[] = [
                            'id_user'        => $up['id'],
                            'payment_id'     => $pid,
                            'project_id'     => $p['project_id'],
                            'income_type'    => 'passup',
                            'income_details' => json_encode([
                                'payment_id'        => (string) $pid,
                                'source_user_id'    => (string) $p['id_user'],
                                'rank_differential' => $pctLabel($diff),
                                'recalculated'      => true,
                            ]),
                            'income_amount'   => $passup,
                            'amount_withdrawn'=> 0,
                            'status'          => 'available',
                        ];
                        $newTotal += $passup;
                        $baseline = $urv;
                    }
                    $cursor = $up['sponsor_id'];
                    $guard++;
                }
                $distributedRate = $baseline;
            }

            // COMPANY — the part of the ceiling not distributed to members, so
            // every payment totals exactly the ceiling. Covers "chain tops out
            // below 18%" and "sponsor not found" (the full ceiling). Booked as
            // `company` income on id_user = 0 — the Company's money, not the
            // admin's, available for distribution later.
            $companyRate = $payMax - $distributedRate;
            if ($companyRate > 0.00001) {
                $companyAmt = $amt * $companyRate / 100;
                $newRows[] = [
                    'id_user'        => 0,
                    'payment_id'     => $pid,
                    'project_id'     => $p['project_id'],
                    'income_type'    => 'company',
                    'income_details' => json_encode([
                        'payment_id'     => (string) $pid,
                        'source_user_id' => (string) $p['id_user'],
                        'company_rate'   => $pctLabel($companyRate),
                        'reason'         => $sponsor ? 'chain below ceiling' : 'sponsor not found',
                        'recalculated'   => true,
                    ]),
                    'income_amount'   => $companyAmt,
                    'amount_withdrawn'=> 0,
                    'status'          => 'available',
                ];
                $companyTotal += $companyAmt;
                $companyRows++;
            }
        }

        // ── Authentic dates: stamp each recomputed row with the ORIGINAL
        // distribution date. Preference: the existing income record's date for
        // that payment; else the sale's payment_date; else the sale's created_at.
        // (Must be read BEFORE the rows are deleted below.)
        $incDate = [];
        if ($targetIds) {
            $in = implode(',', array_map('intval', $targetIds));
            foreach ($db->query("SELECT payment_id, MIN(created_at) c
                                 FROM incomes
                                 WHERE payment_id IN($in)
                                   AND income_type IN('direct','passup')
                                   AND status NOT IN('duplicate','returned')
                                 GROUP BY payment_id")->getResultArray() as $d) {
                $incDate[(int) $d['payment_id']] = $d['c'];
            }
        }
        $bad = ['', null, '0000-00-00 00:00:00'];
        $nowStamp = date('Y-m-d H:i:s');
        foreach ($newRows as &$nr) {
            $pid = (int) $nr['payment_id'];
            $ref = $incDate[$pid] ?? null;
            if (in_array($ref, $bad, true)) $ref = $payMeta[$pid]['payment_date'] ?? null;
            if (in_array($ref, $bad, true)) $ref = $payMeta[$pid]['created_at'] ?? null;
            if (in_array($ref, $bad, true)) $ref = $nowStamp;
            $nr['created_at'] = $ref;
            $nr['updated_at'] = $ref;
        }
        unset($nr);

        // ── Backup (auto-commits — DDL — so do it before the transaction) ───
        $ts = date('Ymd_His');
        try {
            $db->query("CREATE TABLE `incomes_bkp_{$ts}` AS SELECT * FROM `incomes`");
            $db->query("CREATE TABLE `users_ti_bkp_{$ts}` AS
                        SELECT id, total_income, total_direct_income, total_passup_income FROM `users`");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Could not create backup tables: ' . $e->getMessage());
        }

        // ── Replace within a transaction ───────────────────────────────────
        $db->transBegin();
        try {
            if ($targetIds) {
                $in = implode(',', array_map('intval', $targetIds));
                $db->query("DELETE FROM incomes
                            WHERE payment_id IN($in)
                              AND income_type IN('direct','passup','company')
                              AND status NOT IN('duplicate','returned')");
            }

            // Zero every lifetime + rank/reward income (rows kept for audit).
            $db->query("UPDATE incomes
                        SET income_amount = 0, updated_at = NOW()
                        WHERE income_type IN('lifetime','reward')
                          AND status NOT IN('duplicate','returned')");

            if (!empty($newRows)) {
                // insertBatch in chunks for safety
                foreach (array_chunk($newRows, 200) as $chunk) {
                    $db->table('incomes')->insertBatch($chunk);
                }
            }

            // Recompute member totals from the ledger. Company income (id_user=0)
            // is excluded so it never counts as any member's earning; lifetime /
            // reward now contribute 0.
            $db->query("UPDATE users u
                LEFT JOIN (
                    SELECT id_user,
                           SUM(income_amount) AS ti,
                           SUM(CASE WHEN income_type='direct' THEN income_amount ELSE 0 END) AS td,
                           SUM(CASE WHEN income_type='passup' THEN income_amount ELSE 0 END) AS tp
                    FROM incomes
                    WHERE status NOT IN('duplicate','returned')
                      AND income_type <> 'company'
                    GROUP BY id_user
                ) s ON s.id_user = u.id
                SET u.total_income        = COALESCE(s.ti, 0),
                    u.total_direct_income = COALESCE(s.td, 0),
                    u.total_passup_income = COALESCE(s.tp, 0)");

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Recalculation failed and was rolled back. Backups kept: incomes_bkp_' . $ts . '.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Recalculation error (rolled back): ' . $e->getMessage() . '. Backup: incomes_bkp_' . $ts);
        }

        // ── Alert: is any VERIFIED (=3) member sitting at the ceiling rank? ──
        // If not, the company keeps the top-tier share of every sale, so warn
        // the admin (id=1) in-app to promote/verify a member to the top rank.
        $rateLabel = rtrim(rtrim(number_format($maxRate, 2), '0'), '.') . '%';
        $alertSent = false;
        if (!empty($topRankIds)) {
            $inRanks  = implode(',', array_map('intval', $topRankIds));
            $topCount = (int) ($db->query("SELECT COUNT(*) c FROM users
                                           WHERE rank_id IN($inRanks) AND verified = 3")
                                   ->getRowArray()['c'] ?? 0);
            if ($topCount === 0) {
                try {
                    (new \App\Models\NotificationModel())->notifyOnce(1, [
                        'title'      => 'No verified member at the top rank (' . $rateLabel . ')',
                        'body'       => 'After the income rebuild, no verified member holds the ' . $rateLabel
                                      . ' rank, so the top-tier share of every sale is being retained as Company '
                                      . 'income (available for distribution). Promote or verify a member to the top '
                                      . 'rank to resume full pass-up distribution.',
                        'kind'       => 'income_rebuild',
                        'severity'   => 'warning',
                        'link'       => '/settings/appsettings',
                        'created_by' => (int) session()->get('user_id'),
                    ], 'no-top-rank-' . $ts);
                    $alertSent = true;
                } catch (\Throwable $e) {
                    log_message('error', '[recalc] admin top-rank alert failed: ' . $e->getMessage());
                }
            }
        }

        return redirect()->back()->with(
            'success',
            'Income ledger rebuilt for ' . count($payments) . ' sale(s) at the ' . $rateLabel . ' ceiling: '
            . count($newRows) . ' rows written (members ₹' . number_format($newTotal, 2)
            . ', company ₹' . number_format($companyTotal, 2) . ' across ' . $companyRows . ' sale(s)); '
            . 'lifetime + rank/reward income zeroed. '
            . ($alertSent ? 'ALERT: no verified member at ' . $rateLabel . ' — admin notified. ' : '')
            . 'Backup saved as incomes_bkp_' . $ts . ' (and users_ti_bkp_' . $ts . ').'
        );
    }

    /**
     * Handles the POST request to update all email configuration settings.
     */
    public function updateEmailSettings()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $postData = $this->request->getPost();
        $successCount = 0;

        $emailKeys = [
            'email_provider', 'email_api_key', 'email_api_url',
            'email_protocol', 'email_smtp_host', 'email_smtp_port', 'email_smtp_user',
            'email_smtp_pass', 'email_smtp_crypto', 'email_from_name', 'email_from_address'
        ];

        $provider = $postData['email_provider'] ?? 'smtp';

        // Common rules for every provider.
        $rules = [
            'email_provider'     => 'required|in_list[smtp,sendgrid]',
            'email_from_name'    => 'required|max_length[100]',
            'email_from_address' => 'required|valid_email',
        ];

        if ($provider === 'smtp') {
            // SMTP needs the full host/port/credentials set.
            $rules += [
                'email_protocol'    => 'required|in_list[smtp,mail,sendmail]',
                'email_smtp_host'   => 'required|max_length[255]',
                'email_smtp_port'   => 'required|integer',
                'email_smtp_user'   => 'required|valid_email',
                'email_smtp_pass'   => (string) $this->settingModel->getSetting('email_smtp_pass') === '' ? 'required' : 'permit_empty',
                'email_smtp_crypto' => 'required|in_list[ssl,tls]',
            ];
        } else {
            // SendGrid only needs an API key.
            $rules += [
                'email_api_key' => (string) $this->settingModel->getSetting('email_api_key') === '' ? 'required' : 'permit_empty',
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Save the keys that were actually submitted. Fields for the non-selected
        // provider are disabled client-side (not submitted), so the OTHER
        // provider's saved config is preserved rather than blanked out.
        foreach ($emailKeys as $key) {
            if (!array_key_exists($key, $postData)) {
                continue;
            }
            if (in_array($key, self::SECRET_KEYS, true) && trim((string) $postData[$key]) === '') {
                $successCount++;   // blank keeps the saved secret
                continue;
            }
            if ($this->settingModel->setSetting($key, trim((string) $postData[$key]))) {
                $successCount++;
            }
        }

        if ($successCount > 0) {
            return redirect()->back()->with('success', 'Email configuration updated successfully.');
        } else {
            return redirect()->back()->with('error', 'No settings were changed or updated successfully.');
        }
    }
}