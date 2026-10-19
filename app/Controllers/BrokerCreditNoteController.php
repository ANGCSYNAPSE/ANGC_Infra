<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CouponModel;
use App\Models\UserModel;

/**
 * Broker-assigned Credit Notes (broker-facing).
 *
 * When an admin generates a bulk batch FOR a broker (CouponController::bulkStore),
 * every note is stamped with assigned_broker_id = that broker. This controller
 * lets the broker see their own batch — codes, value, and usage (which have been
 * redeemed, by whom, and when) — plus download the list as PDF or CSV.
 *
 * Read-only and self-scoped: a broker only ever sees rows where
 * assigned_broker_id = their own user id.
 */
class BrokerCreditNoteController extends BaseController
{
    protected $couponModel;
    protected $userModel;

    public function __construct()
    {
        $this->couponModel = new CouponModel();
        $this->userModel   = new UserModel();
        helper(['url']);
    }

    /**
     * Fetch this broker's assigned notes and derive per-row status + a summary.
     *
     * @return array{user:array,notes:array,summary:array}|null null if not logged in
     */
    private function loadOwnNotes(): ?array
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return null;
        }
        $user = $this->userModel->find($userId);
        if (!$user) {
            return null;
        }

        $rows = $this->couponModel
            ->where('assigned_broker_id', $userId)
            ->orderBy('id', 'ASC')
            ->findAll();

        $now  = new \DateTimeImmutable('now');
        $notes = [];
        $summary = ['total' => 0, 'used' => 0, 'unused' => 0, 'expired' => 0,
                    'value_each' => 0.0, 'value_total' => 0.0, 'value_used' => 0.0];

        foreach ($rows as $r) {
            $used     = (int) $r['times_used'] > 0;
            $expired  = !$used
                && !empty($r['expires_at'])
                && (new \DateTimeImmutable($r['expires_at'])) < $now;

            if ($used) {
                $status = 'Redeemed';
            } elseif ($expired) {
                $status = 'Expired';
            } elseif ((int) $r['is_active'] === 1) {
                $status = 'Available';
            } else {
                $status = 'Inactive';
            }

            // For redeemed notes the redeemer identity was stamped onto the row
            // (user_id / ref_code / description) by CouponModel::incrementUsage.
            $notes[] = [
                'code'          => $r['code'],
                'value'         => (float) $r['value'],
                'status'        => $status,
                'expires_at'    => $r['expires_at'],
                'redeemed'      => $used,
                'redeemer_name' => $used ? ($r['description'] ?? '') : '',
                'redeemer_ref'  => $used ? ($r['ref_code'] ?? '') : '',
                'redeemed_at'   => $used ? ($r['updated_at'] ?? '') : '',
            ];

            $summary['total']++;
            $summary['value_each']   = (float) $r['value'];
            $summary['value_total'] += (float) $r['value'];
            if ($used) {
                $summary['used']++;
                $summary['value_used'] += (float) $r['value'];
            } elseif ($expired) {
                $summary['expired']++;
            } else {
                $summary['unused']++;
            }
        }

        return ['user' => $user, 'notes' => $notes, 'summary' => $summary];
    }

    /** Broker dashboard list of their assigned credit notes + usage. */
    public function index()
    {
        $bundle = $this->loadOwnNotes();
        if ($bundle === null) {
            return redirect()->to('/login');
        }

        return view('brokercreditnotes/index', [
            'title'   => 'My Credit Notes',
            'notes'   => $bundle['notes'],
            'summary' => $bundle['summary'],
        ]);
    }

    /** CSV export of this broker's assigned notes. */
    public function downloadCsv()
    {
        $bundle = $this->loadOwnNotes();
        if ($bundle === null) {
            return redirect()->to('/login');
        }

        $fileName = 'my-credit-notes-' . date('Ymd-His') . '.csv';
        $rows     = $bundle['notes'];

        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Code', 'Value (INR)', 'Status', 'Expires On', 'Redeemed By', 'Redeemer Ref', 'Redeemed On']);
        foreach ($rows as $n) {
            fputcsv($out, [
                $n['code'],
                number_format($n['value'], 2, '.', ''),
                $n['status'],
                $n['expires_at'] ? date('Y-m-d', strtotime($n['expires_at'])) : '',
                $n['redeemer_name'],
                $n['redeemer_ref'],
                $n['redeemed_at'] ? date('Y-m-d H:i', strtotime($n['redeemed_at'])) : '',
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody($csv);
    }

    /** PDF export of this broker's assigned notes. */
    public function downloadPdf()
    {
        $bundle = $this->loadOwnNotes();
        if ($bundle === null) {
            return redirect()->to('/login');
        }
        if (! class_exists('\Dompdf\Dompdf')) {
            return redirect()->to('/brokercreditnotes')->with('error', 'PDF library (Dompdf) is not installed.');
        }

        $html = view('brokercreditnotes/pdf', [
            'user'    => $bundle['user'],
            'notes'   => $bundle['notes'],
            'summary' => $bundle['summary'],
            'genAt'   => date('d M Y, H:i'),
        ]);

        $dompdf  = new \Dompdf\Dompdf();
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $fileName = 'my-credit-notes-' . date('Ymd-His') . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody($dompdf->output());
    }
}
