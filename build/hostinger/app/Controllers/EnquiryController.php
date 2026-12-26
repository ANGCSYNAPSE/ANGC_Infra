<?php

namespace App\Controllers;

use App\Models\WebsiteEnquiryModel;
use App\Services\EnquiryService;

/** Admin: enquiries from the website forms. */
class EnquiryController extends BaseController
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'visit_booked' => 'Visit booked', 'closed' => 'Closed'];

    /** Names and phone numbers: administrators only (the route's permission filter only audits). */
    private function isAdminUser(): bool
    {
        return (int) session()->get('verified') === 4 || strtolower((string) session()->get('role_name')) === 'admin';
    }

    public function index()
    {
        if (! $this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized.');
        }
        $rows  = [];
        $ready = true;
        try {
            // shortcut: newest 2000 rows with in-page search; move to server-side paging when the list outgrows that.
            $rows = (new WebsiteEnquiryModel())->orderBy('id', 'DESC')->findAll(2000);
        } catch (\Throwable $e) {
            $ready = false;
            log_message('error', 'Website enquiries list failed: ' . $e->getMessage());
        }

        return view('admin/enquiries', ['rows' => $rows, 'ready' => $ready, 'statuses' => self::STATUSES]);
    }

    public function status(int $id)
    {
        if (! $this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized.');
        }
        $status = (string) $this->request->getPost('status');
        $model  = new WebsiteEnquiryModel();
        if (! isset(self::STATUSES[$status]) || ! $model->find($id)) {
            return redirect()->to('admin/enquiries')->with('error', 'That enquiry could not be updated.');
        }
        $model->update($id, ['status' => $status]);

        return redirect()->to('admin/enquiries')->with('success', 'Enquiry status saved.');
    }

    public function sendCrm(int $id)
    {
        if (! $this->isAdminUser()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized.');
        }
        $model = new WebsiteEnquiryModel();
        $row   = $model->find($id);
        if (! $row || $row['crm_status'] === 'sent') {
            return redirect()->to('admin/enquiries')->with('error', 'That enquiry is already in the CRM or no longer exists.');
        }
        [$status, $reply] = (new EnquiryService())->sendToCrm($row);
        $model->update($id, ['crm_status' => $status, 'crm_reply' => $reply]);

        return $status === 'sent'
            ? redirect()->to('admin/enquiries')->with('success', 'Sent to the CRM.')
            : redirect()->to('admin/enquiries')->with('error', 'The CRM did not accept it: ' . esc($reply));
    }
}
