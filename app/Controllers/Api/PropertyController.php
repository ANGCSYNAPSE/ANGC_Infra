<?php // app/Controllers/Api/PropertyController.php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Models\ProjectModel;
use App\Models\RefundModel;
use App\Models\SettingModel;
use App\Services\ProjectPricingService;
use App\Services\RefundService;

/**
 * Mobile API — properties: project catalogue, the user's own purchases, and the
 * refund estimate + request flow. Reuses PaymentModel / ProjectModel /
 * RefundService and mirrors the web eligibility rules. Never touches web code.
 */
class PropertyController extends BaseApiController
{
    protected UserModel $users;
    protected PaymentModel $payments;
    protected ProjectModel $projects;
    protected RefundModel $refunds;
    protected SettingModel $settings;

    private const VERIFIED = ['Approved', 'Part'];

    public function __construct()
    {
        $this->users    = new UserModel();
        $this->payments = new PaymentModel();
        $this->projects = new ProjectModel();
        $this->refunds  = new RefundModel();
        $this->settings = new SettingModel();
    }

    // ── GET api/v1/projects ──────────────────────────────────────────────────
    public function projects()
    {
        $pricing = new ProjectPricingService();
        $out = [];
        foreach ($this->projects->orderBy('id', 'DESC')->findAll() as $p) {
            $calc = $pricing->calculate($p);
            $out[] = [
                'id'             => (int) $p['id'],
                'name'           => $p['project_name'] ?? null,
                'khasra_number'  => $calc['khasra_no'] ?? ($p['khasra_number'] ?? null),
                'city'           => $p['city'] ?? null,
                'state'          => $p['state'] ?? null,
                'location'       => $p['location'] ?? null,
                'total_units'    => (int) ($p['total_units'] ?? 0),
                'units_sold'     => (int) ($p['units_sold'] ?? 0),
                'resale_units'   => (int) ($p['resale_units'] ?? 0),
                'balance_units'  => max(0, (int) ($p['total_units'] ?? 0) - (int) ($p['units_sold'] ?? 0)),
                'unit_price'     => (float) ($calc['current_value_raw'] ?? $p['unit_base_price'] ?? 0),
                'unit_price_display' => $calc['current_value'] ?? null,
                'inventory_status'   => $calc['current_status'] ?? null,
                'units_left_at_rate' => $calc['units_left_at_current_step'] ?? null,
                'next_tier_price'    => $calc['next_tier_price'] ?? null,
                'images'         => $this->normalizeImages($p['project_images'] ?? null),
                'description'    => $p['description'] ?? null,
            ];
        }
        return $this->ok(['projects' => $out], 'OK');
    }

    // ── GET api/v1/projects/{id} ─────────────────────────────────────────────
    public function project($id = null)
    {
        $p = $this->projects->find((int) $id);
        if (!$p) {
            return $this->fail('Project not found.', 404, null, 'not_found');
        }
        $calc = (new ProjectPricingService())->calculate($p);
        return $this->ok(['project' => array_merge($p, [
            'images'             => $this->normalizeImages($p['project_images'] ?? null),
            'unit_price'         => (float) ($calc['current_value_raw'] ?? 0),
            'unit_price_display' => $calc['current_value'] ?? null,
            'inventory_status'   => $calc['current_status'] ?? null,
            'units_left_total'   => $calc['units_left_total'] ?? null,
            'next_tier_price'    => $calc['next_tier_price'] ?? null,
            'plots'              => $this->sellablePlots($p),
        ])], 'OK');
    }

    /** The plots this member can buy now (send one as plot_id, with its "units", to the purchase order). */
    private function sellablePlots(array $project): array
    {
        if (!in_array($project['project_type'] ?? '', ['plot', 'housing', 'both'], true)) {
            return [];
        }
        $userId = (int) $this->currentUser()['id'];
        $rows   = (new \App\Models\ProjectPlotModel())->sellableQuery((int) $project['id'], $userId, $userId)
            ->select('p.id, p.plot_no, p.size_value, p.house_type_id, p.plot_kind')
            ->orderBy('p.plot_no', 'ASC')->get()->getResultArray();

        return array_map(static fn (array $r): array => $r + [
            'units' => \App\Models\ProjectPlotModel::billableUnits((float) $r['size_value']),
        ], $rows);
    }

    // ── GET api/v1/purchases ─────────────────────────────────────────────────
    // The user's purchases, consolidated per sale, with refund status/eligibility.
    public function purchases()
    {
        $auth   = $this->currentUser();
        $userId = (int) $auth['id'];
        $me     = $this->users->find($userId);
        $refundEnabled = (int) ($me['refund_request_enabled'] ?? 0) === 1;

        $rows = $this->payments->findAllUserPayments($userId);

        // Map sale_id => refund status (pending/processing/completed).
        $refundMap = [];
        foreach ($this->refunds->select('sale_id, status')
                    ->whereIn('status', ['pending', 'processing', 'completed'])->findAll() as $r) {
            $refundMap[$r['sale_id']] = $r['status'];
        }

        // Consolidate by sale_id.
        $sales = [];
        foreach ($rows as $p) {
            if (($p['status'] ?? '') === 'Abandoned') continue;
            $sid = $p['sale_id'];
            if (!isset($sales[$sid])) {
                $sales[$sid] = [
                    'sale_id'        => $sid,
                    'project_id'     => (int) ($p['project_id'] ?? 0),
                    'project_name'   => $p['project_name'] ?? null,
                    'broker_investor'=> $p['broker_investor'] ?? null,
                    'units'          => 0,
                    'amount_billed'  => 0.0,
                    'amount_paid'    => 0.0,
                    'tds_total'      => 0.0,
                    'balance'        => 0.0,
                    'registry_done'  => false,
                    'first_date'     => null,
                    'last_date'      => null,
                    'statuses'       => [],
                    'payment_count'  => 0,
                ];
            }
            $s =& $sales[$sid];
            $s['units']         = max($s['units'], (int) ($p['sold_units'] ?? 0));
            $s['amount_billed'] = max($s['amount_billed'], (float) ($p['amount_billed'] ?? 0));
            if (in_array($p['status'] ?? '', self::VERIFIED, true)) {
                $s['amount_paid'] += (float) ($p['amount_paid'] ?? 0);
                $s['tds_total']   += (float) ($p['tds_amount'] ?? 0);
            }
            if ((int) ($p['registry_status'] ?? 0) === 1) $s['registry_done'] = true;
            $s['statuses'][] = $p['status'] ?? '';
            $s['payment_count']++;
            $d = $p['payment_date'] ?? ($p['created_at'] ?? null);
            if ($d) {
                if ($s['first_date'] === null || $d < $s['first_date']) $s['first_date'] = $d;
                if ($s['last_date']  === null || $d > $s['last_date'])  $s['last_date']  = $d;
            }
            unset($s);
        }

        $list = [];
        foreach ($sales as $s) {
            $s['balance'] = max(0, $s['amount_billed'] - $s['amount_paid']);
            $isBroker = strtolower((string) $s['broker_investor']) === 'broker';
            $refundStatus = $refundMap[$s['sale_id']] ?? null;
            // A user may request a refund when: flag enabled, not a broker
            // registration, registry not done, and no active refund yet.
            $s['refund_status']    = $refundStatus;
            $s['registry_done']    = $s['registry_done']
                || RefundService::registryDone([['id_user' => $userId, 'project_id' => $s['project_id']]]);
            $s['refund_eligible']  = $refundEnabled && !$isBroker && !$s['registry_done'] && $refundStatus === null;
            $s['statuses'] = array_values(array_unique($s['statuses']));
            $list[] = $s;
        }

        return $this->ok([
            'refund_request_enabled' => $refundEnabled,
            'purchases'              => $list,
        ], 'OK');
    }

    // ── GET api/v1/refund/estimate/{saleId} ──────────────────────────────────
    public function refundEstimate($saleId = null)
    {
        $auth   = $this->currentUser();
        $userId = (int) $auth['id'];
        $saleId = trim((string) $saleId);
        $me     = $this->users->find($userId);

        if ((int) ($me['refund_request_enabled'] ?? 0) !== 1) {
            return $this->fail('Refund requests are not enabled for your account.', 403, null, 'refund_disabled');
        }
        if ($saleId === '') {
            return $this->validationError(['sale_id' => 'A sale id is required.']);
        }

        $rows = $this->payments->where('sale_id', $saleId)->where('id_user', $userId)->findAll();
        if (empty($rows)) {
            return $this->fail('Sale not found or it does not belong to your account.', 404, null, 'not_found');
        }
        foreach ($rows as $r) {
            if (strtolower((string) ($r['broker_investor'] ?? '')) === 'broker') {
                return $this->fail('Broker registration payments are not refundable.', 422, null, 'not_refundable');
            }
        }
        if (RefundService::registryDone($rows)) {
            return $this->fail('Registry is already completed for this sale — a refund is no longer available.', 422, null, 'registry_done');
        }

        $units = 0; $billed = 0.0; $paid = 0.0; $tds = 0.0;
        $firstDate = null; $lastDate = null; $projectName = ''; $brokerInvestor = '';
        $paymentIds = [];
        foreach ($rows as $p) {
            $paymentIds[]   = (int) $p['id'];
            $units  = max($units, (int) ($p['sold_units'] ?? 0));
            $billed = max($billed, (float) ($p['amount_billed'] ?? 0));
            if (in_array($p['status'] ?? '', self::VERIFIED, true)) {
                $paid += (float) ($p['amount_paid'] ?? 0);
                $tds  += (float) ($p['tds_amount'] ?? 0);
            }
            $projectName    = $projectName    ?: ($p['project_name'] ?? '');
            $brokerInvestor = $brokerInvestor ?: ($p['broker_investor'] ?? '');
            $d = $p['payment_date'] ?? ($p['created_at'] ?? null);
            if ($d) {
                if ($firstDate === null || $d < $firstDate) $firstDate = $d;
                if ($lastDate  === null || $d > $lastDate)  $lastDate  = $d;
            }
        }
        if ($projectName === '' && !empty($rows[0]['project_id'])) {
            $proj = $this->projects->find((int) $rows[0]['project_id']);
            $projectName = $proj['project_name'] ?? '';
        }

        // Commission distribution for the whole sale (live liability only).
        $commissions = []; $totalCommission = 0.0;
        if ($paymentIds) {
            $db = \Config\Database::connect();
            $incRows = $db->table('incomes i')
                ->select('i.id, i.id_user, i.payment_id, i.income_type, i.income_details, i.income_amount, i.status, u.first_name, u.last_name, u.ref_code')
                ->join('users u', 'u.id = i.id_user', 'left')
                ->whereIn('i.payment_id', $paymentIds)
                ->whereNotIn('i.status', ['duplicate', 'returned'])
                ->orderBy('i.income_amount', 'DESC')->get()->getResultArray();
            foreach ($incRows as $inc) {
                $pct = '';
                if (!empty($inc['income_details'])) {
                    $d = json_decode($inc['income_details'], true);
                    if (is_array($d) && !empty($d['rank_differential'])) $pct = (string) $d['rank_differential'];
                }
                $name = trim((string) ($inc['first_name'] ?? '') . ' ' . (string) ($inc['last_name'] ?? ''));
                $commissions[] = [
                    'name'        => $name !== '' ? $name : '—',
                    'ref_code'    => $inc['ref_code'] ?? '',
                    'income_type' => $inc['income_type'] ?? '',
                    'percent'     => $pct,
                    'amount'      => (float) ($inc['income_amount'] ?? 0),
                ];
                $totalCommission += (float) ($inc['income_amount'] ?? 0);
            }
        }

        // Per-project: a flat company-wide amount was 9.1% of a HYBRID FARMIN
        // unit but 66.7% of a Nova Grid plot. Must match the web estimate in
        // PropertyController exactly, or the app and the site quote different
        // refunds for the same sale.
        $perUnitAdmin = (new \App\Services\RefundService())->adminChargePerUnit(
            (int) ($rows[0]['id_user'] ?? 0), (int) ($rows[0]['project_id'] ?? 0));
        $adminCharge  = $perUnitAdmin * $units;
        $finalRefund  = max(0, $paid - $adminCharge);

        $existing = $this->refunds->where('sale_id', $saleId)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->orderBy('id', 'DESC')->first();

        return $this->ok([
            'sale_id'          => $saleId,
            'project_name'     => $projectName,
            'broker_investor'  => $brokerInvestor,
            'units'            => $units,
            'amount_billed'    => round($billed, 2),
            'amount_paid'      => round($paid, 2),
            'tds_total'        => round($tds, 2),
            'first_date'       => $firstDate,
            'last_date'        => $lastDate,
            'commissions'      => $commissions,
            'total_commission' => round($totalCommission, 2),
            'admin_cost_per_unit' => $perUnitAdmin,
            'admin_charge'     => round($adminCharge, 2),
            'estimated_refund' => round($finalRefund, 2),
            'existing_refund'  => $existing ? [
                'status'      => $existing['status'],
                'refund_code' => $existing['refund_code'],
            ] : null,
            'can_submit'       => $existing === null,
        ], 'OK');
    }

    // ── POST api/v1/refund/request ───────────────────────────────────────────
    // multipart/form-data: sale_id, courier_ack=1, notes?, refund_document=<PDF>
    public function refundRequest()
    {
        $auth   = $this->currentUser();
        $userId = (int) $auth['id'];
        $me     = $this->users->find($userId);

        if ((int) ($me['refund_request_enabled'] ?? 0) !== 1) {
            return $this->fail('Refund requests are not enabled for your account.', 403, null, 'refund_disabled');
        }

        // KYC — the same gate the web path has always had. A refund pays out to
        // a bank account, so it must be a verified account belonging to a
        // verified person. RefundService enforces this too; this copy exists to
        // answer with a machine-readable code and the specific outstanding
        // items, which an app can act on rather than just displaying.
        if (!\App\Services\KycService::isFullyVerified($me)) {
            $pending = \App\Services\KycService::pendingChecks($me);

            return $this->fail(
                'Complete your KYC before requesting a refund. Pending: ' . implode(', ', $pending) . '. '
                    . \App\Services\KycService::howToComplete($me, $pending),
                403,
                ['pending_kyc' => $pending],
                'kyc_incomplete'
            );
        }

        $saleId = trim((string) ($this->request->getPost('sale_id') ?? ''));
        if ($saleId === '') {
            return $this->validationError(['sale_id' => 'A sale id is required.']);
        }
        if ((string) ($this->request->getPost('courier_ack') ?? '') !== '1') {
            return $this->validationError(['courier_ack' => 'You must acknowledge couriering the documents to the head office.']);
        }

        $file = $this->request->getFile('refund_document');
        if (!$file || !$file->isValid()) {
            return $this->validationError(['refund_document' => 'A single PDF document is required.']);
        }
        if (strtolower($file->getExtension()) !== 'pdf' || $file->getMimeType() !== 'application/pdf') {
            return $this->validationError(['refund_document' => 'The document must be a PDF file.']);
        }
        if ($file->getSize() > 10 * 1024 * 1024) {
            return $this->validationError(['refund_document' => 'The PDF must be 10 MB or smaller.']);
        }

        try {
            helper('upload');
            $docPath = store_private_upload($file);   // outside the web folder, as on the website
        } catch (\Throwable $e) {
            log_message('error', 'API refund document move failed: ' . $e->getMessage());
            return $this->fail('Could not store the uploaded document.', 500, null, 'upload_failed');
        }

        try {
            $refundId = (new RefundService())->createRequest($saleId, [
                'user_id'          => $userId,
                'notes'            => trim((string) ($this->request->getPost('notes') ?? '')) ?: null,
                'request_document' => $docPath,
                'courier_ack'      => true,
            ]);
        } catch (\Throwable $e) {
            return $this->fail($e->getMessage(), 422, null, 'refund_request_failed');
        }

        $refund = $this->refunds->find($refundId);
        return $this->ok([
            'refund_id'   => (int) $refundId,
            'refund_code' => $refund['refund_code'] ?? null,
            'status'      => $refund['status'] ?? 'pending',
        ], 'Refund request submitted. Please courier the documents to the head office.', 201);
    }

    private function normalizeImages($images): array
    {
        if (empty($images)) return [];
        $arr = is_array($images) ? $images : (json_decode((string) $images, true) ?: []);
        $out = [];
        foreach ((array) $arr as $img) {
            if (!is_string($img) || $img === '') continue;
            $out[] = preg_match('#^https?://#i', $img) ? $img : base_url($img);
        }
        return $out;
    }
}
