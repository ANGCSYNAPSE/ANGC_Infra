<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompanySettingModel;
use App\Models\CompanyBankModel;
use App\Models\CompanyAddressModel;

class CompanySettingController extends BaseController
{
    protected $settingModel;
    protected $bankModel;
    protected $addressModel;

    public function __construct()
    {
        $this->settingModel = new CompanySettingModel();
        $this->bankModel    = new CompanyBankModel();
        $this->addressModel = new CompanyAddressModel();
    }

    public function index()
    {
        $uv = esc(session()->get('verified'));
        if ($uv != 4 && strtolower(esc(session()->get('role_name'))) !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access.');
        }

        $data = [
            'title'     => 'Company Settings',
            'settings'  => $this->settingModel->find(1) ?? [],
            'addresses' => $this->addressModel->where('company_id', 1)->orderBy('id', 'DESC')->findAll(),
            'banks'     => $this->bankModel->orderBy('id', 'DESC')->findAll(),
            // Refund form document status (for the upload card).
            'refundFormExists'     => is_file(FCPATH . 'downloads/refund-forms.pdf'),
            'refundFormUrl'        => base_url('downloads/refund-forms.pdf'),
            'refundFormUploadedAt' => (new \App\Models\SettingModel())->getSetting('refund_form_uploaded_at'),
        ];

        return view('settings/companysettings', $data);
    }

    public function updateGeneral()
    {
        $rules = [
            'company_name' => 'required|min_length[3]|max_length[255]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->settingModel->update(1, [
            'company_name' => $this->request->getPost('company_name'),
            'cin_no'       => $this->request->getPost('cin_no'),
            'gst_no'       => $this->request->getPost('gst_no'),
        ]);

        return redirect()->to('/settings/companysettings')->with('success', 'Company profile details updated successfully.');
    }

    /**
     * Upload / replace the blank refund form set that applicants download on the
     * refund process page. Saved to a fixed path (public/downloads/refund-forms.pdf)
     * which the refund view already links to, so no code change is needed to swap
     * the document — the company can update it from Settings without server access.
     */
    public function updateRefundForm()
    {
        // Admin-only (the permission filter is disabled app-wide; a file upload
        // warrants an explicit gate, mirroring index()).
        if ((int) session()->get('verified') !== 4 && strtolower((string) session()->get('role_name')) !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access.');
        }

        $rules = [
            'refund_form' => 'uploaded[refund_form]|ext_in[refund_form,pdf]|mime_in[refund_form,application/pdf]|max_size[refund_form,10240]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/settings/companysettings')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('refund_form');
        if (!$file->isValid() || $file->hasMoved()) {
            return redirect()->to('/settings/companysettings')->with('error', 'Upload failed. Please try again.');
        }

        $dir = FCPATH . 'downloads';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Fixed filename (overwrite) so the refund page link never changes.
        $file->move($dir, 'refund-forms.pdf', true);

        // Record when it was last updated so the admin UI can display it.
        (new \App\Models\SettingModel())->setSetting('refund_form_uploaded_at', date('Y-m-d H:i:s'));

        return redirect()->to('/settings/companysettings')->with('success', 'Refund form document updated successfully.');
    }

    public function addAddress()
    {
        $rules = [
            'branch_name'  => 'required|max_length[150]',
            'address_type' => 'required|in_list[Corporate Address,Registered Address,Sales Office]',
            'address'      => 'required',
            'city'         => 'required',
            'state'        => 'required',
            'zip_code'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->addressModel->insert([
            'company_id'   => 1,
            'branch_name'  => $this->request->getPost('branch_name'),
            'address_type' => $this->request->getPost('address_type'),
            'address'      => $this->request->getPost('address'),
            'city'         => $this->request->getPost('city'),
            'state'        => $this->request->getPost('state'),
            'zip_code'     => $this->request->getPost('zip_code'),
        ]);

        return redirect()->to('/settings/companysettings')->with('success', 'Office/Branch address added successfully.');
    }

    public function updateAddress()
    {
        $id = $this->request->getPost('id');
        if (empty($id) || !$this->addressModel->find($id)) {
            return redirect()->to('/settings/companysettings')->with('error', 'Address record not found.');
        }

        $rules = [
            'branch_name'  => 'required|max_length[150]',
            'address_type' => 'required|in_list[Corporate Address,Registered Address,Sales Office]',
            'address'      => 'required',
            'city'         => 'required',
            'state'        => 'required',
            'zip_code'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->addressModel->update($id, [
            'branch_name'  => $this->request->getPost('branch_name'),
            'address_type' => $this->request->getPost('address_type'),
            'address'      => $this->request->getPost('address'),
            'city'         => $this->request->getPost('city'),
            'state'        => $this->request->getPost('state'),
            'zip_code'     => $this->request->getPost('zip_code'),
        ]);

        return redirect()->to('/settings/companysettings')->with('success', 'Office/Branch address updated successfully.');
    }

    public function deleteAddress($id)
    {
        // Prevent clearing out the final address completely to maintain integrity rules
        if ($this->addressModel->where('company_id', 1)->countAllResults() <= 1) {
            return redirect()->to('/settings/companysettings')->with('error', 'The application requires keeping at least one operational address profile.');
        }

        $this->addressModel->delete($id);
        return redirect()->to('/settings/companysettings')->with('success', 'Address record removed successfully.');
    }

    // --- Banking operations ---
    public function addBankAccount()
    {
        $rules = [
            'bank_name'      => 'required|max_length[150]',
            'account_no'     => 'required|max_length[50]',
            'ifsc_code'      => 'required|max_length[20]',
            'branch_address' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // First account added becomes the active one by default.
        $isFirst = $this->bankModel->countAllResults() === 0;

        $this->bankModel->insert([
            'bank_name'      => $this->request->getPost('bank_name'),
            'account_no'     => $this->request->getPost('account_no'),
            'ifsc_code'      => $this->request->getPost('ifsc_code'),
            'branch_address' => $this->request->getPost('branch_address'),
            'is_active'      => $isFirst ? 1 : 0,
        ]);

        return redirect()->to('/settings/companysettings')->with('success', 'Bank account added successfully.');
    }

    public function updateBank()
    {
        $id = $this->request->getPost('id');
        if (empty($id) || !$this->bankModel->find($id)) {
            return redirect()->to('/settings/companysettings')->with('error', 'Bank account not found.');
        }

        $rules = [
            'bank_name'      => 'required|max_length[150]',
            'account_no'     => 'required|max_length[50]',
            'ifsc_code'      => 'required|max_length[20]',
            'branch_address' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->bankModel->update($id, [
            'bank_name'      => $this->request->getPost('bank_name'),
            'account_no'     => $this->request->getPost('account_no'),
            'ifsc_code'      => $this->request->getPost('ifsc_code'),
            'branch_address' => $this->request->getPost('branch_address'),
        ]);

        return redirect()->to('/settings/companysettings')->with('success', 'Bank account updated successfully.');
    }

    public function activateBank($id)
    {
        if (!$this->bankModel->find($id)) {
            return redirect()->to('/settings/companysettings')->with('error', 'Bank account not found.');
        }

        $this->bankModel->setActiveAccount((int) $id);
        return redirect()->to('/settings/companysettings')->with('success', 'Default bank account updated — this is now shown to users.');
    }

    public function deleteBank($id)
    {
        $bank = $this->bankModel->find($id);
        if (!$bank) {
            return redirect()->to('/settings/companysettings')->with('error', 'Bank account not found.');
        }

        // Don't allow removing the default account — force setting another as default first.
        if ($bank['is_active'] == 1) {
            return redirect()->to('/settings/companysettings')->with('error', 'Cannot remove the default bank account. Set another account as default first.');
        }

        $this->bankModel->delete($id);
        return redirect()->to('/settings/companysettings')->with('success', 'Bank account removed successfully.');
    }
}