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
        // Fetch the two required settings by their keys
        $settings = [
            'maintenance_mode' => $this->settingModel->getSetting('maintenance_mode'),
            'app_status'       => $this->settingModel->getSetting('app_status'),
        ];

        $data = [
            'title'    => 'Application Settings',
            'settings' => $settings,
            'alerts'   => view('layouts/_alerts'), // Assuming this view partial exists
        ];

        return view('settings/appsettings', $data);
    }

    /**
     * Displays the email settings configuration form.
     */
    public function emailSettings()
    {
        $keys = [
            'email_protocol', 'email_smtp_host', 'email_smtp_port', 'email_smtp_user', 
            'email_smtp_pass', 'email_smtp_crypto', 'email_from_name', 'email_from_address'
        ];
        
        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = $this->settingModel->getSetting($key);
        }

        $data = [
            'title'    => 'Email Configuration Settings',
            'settings' => $settings,
            'alerts'   => view('layouts/_alerts'),
        ];

        return view('settings/mailsettings', $data);
    }

    /**
     * Toggles the value of a specific general setting key.
     * Requires POST request with 'key' and 'value'.
     */
    public function toggleSetting()
    {
        // FIX: Using the cleaner CodeIgniter way to check for POST request
        if (!$this->request->is('post')) {
            // This happens if the user tries to access the toggle URL directly in the browser (GET).
            return redirect()->back()->with('error', 'Invalid request method. This action requires a POST submission.');
        }

        $key = $this->request->getPost('key');
        $newValue = $this->request->getPost('value');

        // Simple validation for keys and values
        if (!in_array($key, ['maintenance_mode', 'app_status'])) {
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
     * Handles the POST request to update all email configuration settings.
     */
    public function updateEmailSettings()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $postData = $this->request->getPost();
        $keys = array_keys($postData);
        $successCount = 0;

        $emailKeys = [
            'email_protocol', 'email_smtp_host', 'email_smtp_port', 'email_smtp_user', 
            'email_smtp_pass', 'email_smtp_crypto', 'email_from_name', 'email_from_address'
        ];

        // Validation (basic required check)
        $rules = [
            'email_protocol'     => 'required|in_list[smtp,mail,sendmail]',
            'email_smtp_host'    => 'required|max_length[255]',
            'email_smtp_port'    => 'required|integer',
            'email_smtp_user'    => 'required|valid_email',
            'email_smtp_pass'    => 'required',
            'email_smtp_crypto'  => 'required|in_list[ssl,tls]',
            'email_from_name'    => 'required|max_length[100]',
            'email_from_address' => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Loop through all expected email keys and update the database
        foreach ($emailKeys as $key) {
            $value = $postData[$key] ?? '';
            if ($this->settingModel->setSetting($key, $value)) {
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