<?php

namespace App\Controllers;

use App\Models\RefundModel;
use App\Models\CommissionLienModel;
use App\Models\CommissionReversalModel;

/**
 * Admin Refunds dashboard — view/track refund records, mark them paid, and
 * monitor the open commission liens placed by refund clawbacks.
 */
class RefundController extends BaseController
{
    protected $refundModel;
    protected $lienModel;
    protected $reversalModel;
    protected $db;

    public function __construct()
    {
        $this->refundModel   = new RefundModel();
        $this->lienModel     = new CommissionLienModel();
        $this->reversalModel = new CommissionReversalModel();
        $this->db            = \Config\Database::connect();
    }

    private function isAdmin(): bool
    {
        return in_array((int) session()->get('verified'), [4, 8, 9, 10], true);
    }

    /** Refunds list + open liens. */
    public function index()
    {
        // Sticky project scope, shared with the dashboard and the payment
        // queues. NULL = every project.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $refunds = $this->db->query(
            "SELECT r.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS owner_name,
                    u.ref_code AS owner_ref, p.project_name
             FROM refunds r
             LEFT JOIN users u ON u.id = r.user_id
             LEFT JOIN projects p ON p.id = r.project_id"
            . ($projectId !== null ? " WHERE r.project_id = " . (int) $projectId : "")
            . " ORDER BY r.id DESC"
        )->getResultArray();

        // Active liens: real future-earnings liens ('open') and provisional
        // request-time holds ('locked', while a request is under review).
        $liens = $this->db->query(
            "SELECT cl.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member_name,
                    u.ref_code, rf.refund_code
             FROM commission_liens cl
             LEFT JOIN users u ON u.id = cl.user_id
             LEFT JOIN refunds rf ON rf.id = cl.refund_id
             WHERE cl.status IN ('open','locked')"
            . ($projectId !== null ? " AND rf.project_id = " . (int) $projectId : "")
            . "
             ORDER BY cl.id DESC"
        )->getResultArray();

        // Proposed net refund for rows not yet executed (pending) — paid − admin
        // − the commission that can't be recovered from the network. Once the
        // refund is executed the real amount_refundable is used instead.
        $svc = new \App\Services\RefundService();
        foreach ($refunds as &$r) {
            $netDue = max(0, (float) $r['amount_paid'] - (float) $r['admin_charges']);
            if (($r['status'] ?? '') === 'pending') {
                try {
                    // A pending row can be a PARTIAL tranche (fewer units than
                    // the sale currently has) — the commission clawback that
                    // will actually run at execution only touches that same
                    // share, so the preview must use the same fraction or it
                    // overstates the lien on a partial request.
                    $saleUnits = (int) ($this->db->table('payments')
                        ->selectMax('sold_units')->where('sale_id', $r['sale_id'])
                        ->get()->getRowArray()['sold_units'] ?? $r['units']);
                    $fraction = $saleUnits > 0 ? min(1.0, ((int) $r['units']) / $saleUnits) : 1.0;
                    $rec = $svc->estimateRecovery($r['sale_id'], $fraction);
                    $r['proposed_refundable'] = max(0, $netDue - (float) ($rec['lien'] ?? 0));
                } catch (\Throwable $e) {
                    $r['proposed_refundable'] = $netDue;
                }
            } else {
                $r['proposed_refundable'] = (float) $r['amount_refundable'];
            }
        }
        unset($r);

        // Headline stats.
        $stats = [
            'count'      => count($refunds),
            'refunded'   => 0.0,
            'refundable' => 0.0,   // released but not yet paid
            'held'       => 0.0,   // open lien balance (awaiting recovery)
            'pending'    => 0,
        ];
        foreach ($refunds as $r) {
            $stats['refunded']   += (float) $r['amount_refunded'];
            $stats['refundable'] += max(0, (float) $r['amount_refundable'] - (float) $r['amount_refunded']);
            if (in_array($r['status'], ['pending', 'processing'], true)) $stats['pending']++;
        }
        foreach ($liens as $l) {
            $stats['held'] += max(0, (float) $l['lien_amount'] - (float) $l['recovered_amount']);
        }

        return view('refunds/index', array_merge([
            'title'   => 'Refunds',
            'refunds' => $refunds,
            'liens'   => $liens,
            'stats'   => $stats,
        ], $scope->viewData()));
    }

    /** Reversal + lien detail for one refund (AJAX/JSON). */
    public function details($id = null)
    {
        $id = (int) $id;

        // The member and project by name, not just their ids. The modal showed
        // three tables that are all empty on a pending request, and nothing
        // about the request itself -- so an admin opened it and learned nothing
        // about who had asked for what.
        $refund = $this->db->query(
            "SELECT r.*,
                    TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member_name,
                    u.ref_code AS member_ref,
                    u.email    AS member_email,
                    p.project_name
               FROM refunds r
               LEFT JOIN users u    ON u.id = r.user_id
               LEFT JOIN projects p ON p.id = r.project_id
              WHERE r.id = ?",
            [$id]
        )->getRowArray();

        if (!$refund) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Refund not found.']);
        }

        $reversals = $this->db->query(
            "SELECT cr.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member_name, u.ref_code
             FROM commission_reversals cr
             LEFT JOIN users u ON u.id = cr.upline_user_id
             WHERE cr.refund_id = ?
             ORDER BY cr.id ASC",
            [$id]
        )->getResultArray();

        $liens = $this->db->query(
            "SELECT cl.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member_name, u.ref_code
             FROM commission_liens cl
             LEFT JOIN users u ON u.id = cl.user_id
             WHERE cl.refund_id = ?
             ORDER BY cl.id ASC",
            [$id]
        )->getResultArray();

        $payments = $this->db->query(
            "SELECT rp.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS by_name
             FROM refund_payments rp
             LEFT JOIN users u ON u.id = rp.recorded_by
             WHERE rp.refund_id = ?
             ORDER BY rp.id ASC",
            [$id]
        )->getResultArray();

        return $this->response->setJSON([
            'status'    => 'success',
            'refund'    => $refund,
            'reversals' => $reversals,
            'liens'     => $liens,
            'payments'  => $payments,
            'docUrl'    => $refund['request_document'] ? site_url('properties/refund-document/view/' . $id) : null,
        ]);
    }

    /** Reject a pending refund request — releases the provisional commission locks. */
    public function reject()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method.']);
        }
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)
                ->setJSON(['status' => 'error', 'message' => 'You are not permitted to process refunds.']);
        }

        $id    = (int) $this->request->getPost('refund_id');
        $notes = trim((string) $this->request->getPost('notes'));
        if ($notes === '') {
            return $this->response->setJSON([
                'status'    => 'error',
                'message'   => 'Please provide rejection instructions for the member.',
                'csrfName'  => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        try {
            (new \App\Services\RefundService())->rejectRequest($id, [
                'processed_by' => (int) session()->get('user_id'),
                'notes'        => $notes,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }

        (new \App\Services\RefundService())->notifyMember($id, 'rejected', ['reason' => $notes]);

        return $this->response->setJSON([
            'status'   => 'success',
            'message'  => 'Refund request rejected. The locked commission has been released.',
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }

    /** Record a refund payment to the buyer (mark paid / partially paid). */
    public function markPaid()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method.']);
        }
        if (!$this->isAdmin()) {
            return $this->response->setStatusCode(403)
                ->setJSON(['status' => 'error', 'message' => 'You are not permitted to process refunds.']);
        }

        $id       = (int) $this->request->getPost('refund_id');
        $amount   = (float) $this->request->getPost('amount');
        $method   = trim((string) $this->request->getPost('payment_method'));
        $ref      = trim((string) $this->request->getPost('reference'));
        $bank     = trim((string) $this->request->getPost('bank_name'));
        $instDate = trim((string) $this->request->getPost('instrument_date'));
        $payNotes = trim((string) $this->request->getPost('pay_notes'));

        // Only bank-backed channels — no cash refunds.
        $allowedMethods = ['Cheque', 'NEFT', 'RTGS', 'IMPS', 'UPI', 'Bank Transfer'];
        if (!in_array($method, $allowedMethods, true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Choose a valid payment channel (Cheque / NEFT / RTGS / IMPS / UPI / Bank Transfer). Cash is not permitted.']);
        }
        // A cheque needs its number; an online transfer needs a reference/UTR.
        if ($method === 'Cheque' && $ref === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Enter the cheque number.']);
        }
        if ($method !== 'Cheque' && $ref === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Enter the transaction / UTR reference for the transfer.']);
        }

        $refund = $this->refundModel->find($id);
        if (!$refund) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Refund not found.']);
        }
        if (in_array($refund['status'], ['completed', 'rejected', 'cancelled'], true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'This refund is already ' . $refund['status'] . '.']);
        }

        $netDue      = max(0, (float) $refund['amount_paid'] - (float) $refund['admin_charges']);
        $alreadyPaid = (float) $refund['amount_refunded'];
        // Only the released (refundable) amount that isn't paid yet can be paid now.
        $payableNow  = max(0, (float) $refund['amount_refundable'] - $alreadyPaid);

        if ($amount <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Enter a payment amount greater than 0.']);
        }
        if ($amount > $payableNow + 0.01) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Amount exceeds the releasable balance (₹' . number_format($payableNow, 2)
                           . '). The rest is held under lien until uplines earn further commission.',
            ]);
        }

        $newPaid  = $alreadyPaid + $amount;
        $userDues = max(0, $netDue - $newPaid);
        $now      = date('Y-m-d H:i:s');
        $fully    = $newPaid >= $netDue - 0.01;

        $upd = [
            'amount_refunded' => $newPaid,
            'user_dues'       => $userDues,
            'status'          => $fully ? 'completed' : 'processing',
            'updated_at'      => $now,
        ];
        // Keep a quick reference to the latest payment on the refund row.
        $upd['payment_method'] = $method;
        $upd['transaction_id'] = $ref;
        $upd['processed_by']   = (int) session()->get('user_id');
        if ($fully) $upd['processed_at'] = $now;

        $this->db->table('refunds')->where('id', $id)->update($upd);
        // Log this individual payout in the ledger (supports part-payments and
        // multiple channels against one refund).
        $this->db->table('refund_payments')->insert([
            'refund_id'       => $id,
            'amount'          => $amount,
            'method'          => $method,
            'reference'       => $ref !== '' ? $ref : null,
            'bank_name'       => $bank !== '' ? $bank : null,
            'instrument_date' => $instDate !== '' ? $instDate : null,
            'notes'           => $payNotes !== '' ? $payNotes : null,
            'recorded_by'     => (int) session()->get('user_id'),
            'created_at'      => $now,
        ]);
        // Keep the resale-units snapshot in step.
        $this->db->table('resale_units')->where('refund_id', $id)
            ->update(['amount_refunded' => $newPaid, 'user_dues' => $userDues, 'updated_at' => $now]);

        (new \App\Services\RefundService())->notifyMember($id, $fully ? 'completed' : 'paid', [
            'amount' => $fully ? $newPaid : $amount, 'method' => $method, 'due' => $userDues,
        ]);

        return $this->response->setJSON([
            'status'   => 'success',
            'message'  => 'Recorded ₹' . number_format($amount, 2) . ' (' . $method . ') for ' . esc($refund['refund_code'])
                        . ($fully ? ' — refund completed.' : ' — partially paid (₹' . number_format($userDues, 2) . ' still due).'),
            'fully'    => $fully,
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }
}
