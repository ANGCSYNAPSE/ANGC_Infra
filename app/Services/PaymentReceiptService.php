<?php namespace App\Services;

use App\Models\PaymentModel;

/**
 * Builds the company-issued PDF receipt for a verified purchase payment.
 *
 * A receipt exists only once Accounts has approved the payment (Approved/Part):
 * before that the money is not confirmed, so nothing may say "received".
 * The same PDF is attached to the verification email and served for download
 * (SecureFileController::paymentReceipt), so both always match.
 */
class PaymentReceiptService
{
    /** Loads everything the receipt prints, or null when no receipt may be issued. */
    public function load(int $paymentId): ?array
    {
        $db  = \Config\Database::connect();
        $row = $db->table('payments p')
            ->select('p.*, u.first_name, u.last_name, u.email, u.mobile, u.ref_code, u.address, u.city, u.state, u.pincode,
                      pr.project_name, pr.project_address, pr.city AS project_city, pr.state AS project_state, pr.project_size_unit, b.bank_name AS recv_bank_name, b.account_no AS recv_account_no')
            ->join('users u', 'u.id = p.id_user', 'left')
            ->join('projects pr', 'pr.id = p.project_id', 'left')
            ->join('company_bank_accounts b', 'b.id = p.bank_account_id', 'left')
            ->where('p.id', $paymentId)
            ->get()->getRowArray();

        if (!$row || !$this->isIssuable($row)) {
            return null;
        }

        // Sale position as of this receipt: everything verified up to and
        // including this payment, so an older receipt never shows later money.
        $paidToDate = (float) ($db->table('payments')
            ->selectSum('amount_paid')
            ->where('sale_id', $row['sale_id'])
            ->whereIn('status', PaymentModel::VERIFIED_STATUSES)
            ->where('id <=', $paymentId)
            ->get()->getRow()->amount_paid ?? 0);
        $billed = (float) ($db->table('payments')
            ->selectMax('amount_billed')
            ->where('sale_id', $row['sale_id'])
            ->get()->getRow()->amount_billed ?? 0);

        // Discounts are recorded on the sale's first payment row; amount_billed
        // is already net of them. The receipt shows the gross and each discount
        // so a credit note is visible, not silently folded into the sale value.
        $disc = $db->table('payments')
            ->select('MAX(COALESCE(coupon_applied_amount, 0)) AS cn, MAX(COALESCE(roi_discount_amount, 0)) AS roi', false)
            ->where('sale_id', $row['sale_id'])
            ->get()->getRowArray() ?: [];
        $creditNote = round((float) ($disc['cn'] ?? 0), 2);
        $roiDisc    = round((float) ($disc['roi'] ?? 0), 2);

        // The plot this sale booked (plot projects). One sale = one plot.
        $plot = null;
        try {
            $plot = $db->table('project_plots')
                ->select('plot_no, plot_kind, block, size_value, facing, is_corner')
                ->where('sale_id', $row['sale_id'])
                ->orderBy('id', 'ASC')->get()->getRowArray() ?: null;
        } catch (\Throwable $e) {
            // project_plots absent on an un-migrated database — fall back to the sale's units.
        }

        $company = null;
        try {
            $company = (new \App\Models\CompanySettingModel())->find(1);
        } catch (\Throwable $e) {
            // Company header is decorative; the receipt still issues without it.
        }

        return [
            'payment'      => $row,
            'plot'         => $plot,
            'company'      => $company,
            'receiptNo'    => $this->receiptNo($row),
            'billed'       => $billed,
            'creditNote'   => $creditNote,
            'roiDiscount'  => $roiDisc,
            'grossValue'   => round($billed + $creditNote + $roiDisc, 2),
            'paidToDate'   => $paidToDate,
            'balanceDue'   => max(0.0, $billed - $paidToDate),
            'verifiedAt'   => (string) ($row['verified_b_at'] ?? '') ?: (string) ($row['updated_at'] ?? ''),
        ];
    }

    public function isIssuable(array $payment): bool
    {
        return in_array((string) ($payment['status'] ?? ''), PaymentModel::VERIFIED_STATUSES, true);
    }

    public function receiptNo(array $payment): string
    {
        return 'RCPT-' . str_pad((string) (int) $payment['id'], 6, '0', STR_PAD_LEFT);
    }

    public function filename(array $payment): string
    {
        return 'Payment_Receipt_' . $this->receiptNo($payment) . '.pdf';
    }

    /** Renders the receipt to PDF bytes, or null when Dompdf is unavailable. */
    public function pdf(array $data): ?string
    {
        if (!class_exists('\Dompdf\Dompdf')) {
            log_message('error', '[PaymentReceipt] Dompdf is not installed.');
            return null;
        }

        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');   // has the ₹ glyph
        $options->set('isRemoteEnabled', false);
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml(view('payments/receipt_pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Convenience: [bytes, filename] for a payment id, or null. */
    public function forPayment(int $paymentId): ?array
    {
        $data = $this->load($paymentId);
        if ($data === null) {
            return null;
        }
        $bytes = $this->pdf($data);

        return $bytes === null ? null : [$bytes, $this->filename($data['payment'])];
    }

    // ── Invoice (the bill) — a distinct document from the receipt ──────────

    public function invoiceNo(array $payment): string
    {
        return 'INV-' . str_pad((string) (int) $payment['id'], 6, '0', STR_PAD_LEFT);
    }

    public function invoiceFilename(array $payment): string
    {
        return 'Invoice_' . $this->invoiceNo($payment) . '.pdf';
    }

    /** Renders the reference-style invoice to PDF bytes, or null if Dompdf is absent. */
    public function pdfInvoice(array $data): ?string
    {
        if (!class_exists('\Dompdf\Dompdf')) {
            log_message('error', '[PaymentInvoice] Dompdf is not installed.');
            return null;
        }

        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');   // has the ₹ glyph
        $options->set('isRemoteEnabled', false);
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml(view('payments/invoice_pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Convenience: [bytes, filename] for a payment's INVOICE, or null. */
    public function forInvoice(int $paymentId): ?array
    {
        $data = $this->load($paymentId);
        if ($data === null) {
            return null;
        }

        // The invoice adds its own number and the company's registered address.
        $data['invoiceNo']   = $this->invoiceNo($data['payment']);
        $data['companyAddr'] = null;
        try {
            $data['companyAddr'] = \Config\Database::connect()
                ->table('company_addresses')
                ->where('company_id', 1)
                ->orderBy('id', 'ASC')
                ->get()->getRowArray();
        } catch (\Throwable $e) {
            // Address is decorative; the invoice still issues without it.
        }

        $bytes = $this->pdfInvoice($data);

        return $bytes === null ? null : [$bytes, $this->invoiceFilename($data['payment'])];
    }
}
