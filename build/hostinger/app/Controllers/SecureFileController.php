<?php // app/Controllers/SecureFileController.php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Models\UserGstModel;

/**
 * Serves identity documents and payment receipts through an authorisation
 * check instead of as plain static files.
 *
 * Until now every uploaded Aadhaar card, PAN card and payment receipt sat under
 * the document root and was fetchable by anyone who had the URL, with no login.
 * The filenames are random, which is obscurity, not access control: the URLs
 * appear in page source, browser history, referrer headers and proxy logs, and
 * a leaked one grants permanent access to somebody's identity document.
 *
 * The URL carries a RECORD REFERENCE, never a filename or path -- so there is
 * nothing to traverse and nothing to enumerate beyond ids the viewer's own
 * permissions already cover. The stored path is read from the database, not
 * from the request.
 *
 * NOTE ON RBAC: Config\Rbac->enforce is currently false, so PermissionFilter
 * runs in audit mode and ALLOWS everything. A route filter is therefore not an
 * access control today. The checks below are made in this controller against
 * ownership and user_kind so they hold regardless of that setting.
 */
class SecureFileController extends BaseController
{
    /** users columns this endpoint will serve, by URL segment. */
    private const USER_FIELDS = [
        'photo'        => 'picture',
        'aadhar-front' => 'aadharfimage',
        'aadhar-back'  => 'aadharbimage',
        'pan'          => 'panimage',
    ];

    private const PAYMENT_DOCUMENT_FIELDS = [
        'challan' => 'tds_challan_file',
        'receipt' => 'tds_receipt_file',
    ];

    /** Identity documents. A member sees only their own; staff see any. */
    private const RESTRICTED = ['aadharfimage', 'aadharbimage', 'panimage'];

    private const MIME = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'bmp'  => 'image/bmp',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'pdf'  => 'application/pdf',
    ];

    // ── GET secure/doc/{userId}/{kind} ───────────────────────────────────────
    public function doc(int $userId, string $kind)
    {
        if (! isset(self::USER_FIELDS[$kind])) {
            return $this->deny(404);
        }
        $field = self::USER_FIELDS[$kind];

        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        // A profile photo is visible to any signed-in user -- team, network and
        // leaderboard views show them. Identity documents are not.
        if (in_array($field, self::RESTRICTED, true)
            && $viewerId !== $userId
            && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        $user = (new UserModel())->find($userId);
        if (! $user) {
            return $this->deny(404);
        }

        return $this->stream($user[$field] ?? null);
    }

    // ── GET secure/receipt/{paymentId} ───────────────────────────────────────
    /** An add-on member's identity document: the account it belongs to, or staff. */
    public function addonDoc(int $addonId, string $kind)
    {
        $field = self::USER_FIELDS[$kind] ?? null;
        if ($field === null) {
            return $this->deny(404);
        }
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }
        $addon = (new \App\Models\AddonUserModel())->find($addonId);
        if (! $addon) {
            return $this->deny(404);
        }
        if ((int) $addon['main_user_id'] !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        return $this->stream($addon[$field] ?? null);
    }

    public function receipt(int $paymentId)
    {
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment) {
            return $this->deny(404);
        }

        // A receipt carries bank details and the payer's name.
        if ((int) ($payment['id_user'] ?? 0) !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        return $this->stream($payment['payment_pic'] ?? null);
    }

    // GET secure/payment-receipt/{paymentId}
    /**
     * The company-issued payment receipt. Owner or staff only; it is available
     * after Accounts verifies the payment.
     */
    public function paymentReceipt(int $paymentId)
    {
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment) {
            return $this->deny(404);
        }
        if ((int) ($payment['id_user'] ?? 0) !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }
        $receipt = (new \App\Services\PaymentReceiptService())->forPayment($paymentId);
        if ($receipt === null) {
            return $this->deny(404);
        }
        [$bytes, $filename] = $receipt;
        $disposition = $this->request->getGet('view') === '1' ? 'inline' : 'attachment';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Length', (string) strlen($bytes))
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $filename . '"')
            ->setBody($bytes);
    }

    /**
     * The invoice download is deliberately stricter than a payment receipt:
     * Accounts must have sent that official document to the member first.
     */
    public function paymentInvoice(int $paymentId)
    {
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment || empty($payment['invoice_sent_at'])) {
            return $this->deny(404);
        }
        if ((int) ($payment['id_user'] ?? 0) !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        $invoice = (new \App\Services\PaymentReceiptService())->forInvoice($paymentId);
        if ($invoice === null) {
            return $this->deny(404);
        }
        [$bytes, $filename] = $invoice;

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Length', (string) strlen($bytes))
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($bytes);
    }

    // GET secure/payment-doc/{paymentId}/{kind}
    public function paymentDocument(int $paymentId, string $kind)
    {
        if (! isset(self::PAYMENT_DOCUMENT_FIELDS[$kind])) {
            return $this->deny(404);
        }

        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $payment = (new PaymentModel())->find($paymentId);
        if (! $payment) {
            return $this->deny(404);
        }

        if ((int) ($payment['id_user'] ?? 0) !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        $field = self::PAYMENT_DOCUMENT_FIELDS[$kind];
        return $this->stream($payment[$field] ?? null);
    }

    // ── GET secure/gst-pan/{gstId} ───────────────────────────────────────────
    public function gstPan(int $gstId)
    {
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $row = (new UserGstModel())->find($gstId);
        if (! $row) {
            return $this->deny(404);
        }

        if ((int) ($row['user_id'] ?? 0) !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        return $this->stream($row['company_pan_image'] ?? null);
    }

    /** GET secure/agreement/{id} — the registered agreement for sale: its buyer, or staff. */
    public function agreement(int $agreementId)
    {
        $viewerId = $this->viewerId();
        if ($viewerId === 0) {
            return $this->deny(401);
        }

        $row = db_connect()->table('sale_agreements')->where('id', $agreementId)->get()->getRowArray();
        if (! $row) {
            return $this->deny(404);
        }
        if ((int) $row['id_user'] !== $viewerId && ! $this->viewerIsStaff()) {
            return $this->deny(403);
        }

        return $this->stream($row['file'] ?: null);
    }

    // ── internals ────────────────────────────────────────────────────────────

    /**
     * The signed-in viewer, from the web session or the API bearer token.
     *
     * The mobile app authenticates with a token and has no session, so a
     * session-only check would hand it 401 for its own documents.
     */
    private function viewerId(): int
    {
        $sessionId = (int) (session()->get('user_id') ?? 0);
        if ($sessionId > 0) {
            return $sessionId;
        }

        try {
            return (int) (\App\Libraries\ApiAuth::id() ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * True for anyone on the staff side of the house — full admin plus the
     * back-office roles (accounts, KYC verifier, withdrawal approvers,
     * registry). This used to check ONLY against config('Rbac')->adminRoleId
     * (a single hardcoded role id), so any other staff role — and a full
     * admin whose role_id didn't happen to equal that config value — got a
     * 403 on every member's identity documents, which is what made KYC
     * previews look broken from the admin panel. Matches the staff role-id
     * list already used the same way elsewhere (e.g. PaymentController).
     */
    private function viewerIsStaff(): bool
    {
        if (session()->get('user_kind') === 'staff') {
            return true;
        }
        if (strtolower((string) session()->get('role_name')) === 'admin') {
            return true;
        }
        $roleId = (int) (session()->get('role_id') ?? 0);

        return $roleId === (int) config('Rbac')->adminRoleId
            || in_array($roleId, [1, 5, 6, 7, 8, 9, 10], true);
    }

    /**
     * Resolves a stored path to a file on disk and streams it.
     *
     * Production carries several historical shapes for the same folder, left by
     * the relative-path bug and its repair:
     *   /public/public/uploads/x   uploads/x   /uploads/x   /public/uploads/x
     * Only the basename is trusted; everything else is discarded, so a crafted
     * value in the database still cannot escape the uploads directory.
     */
    private function stream(?string $stored)
    {
        if (empty($stored)) {
            return $this->deny(404);
        }

        // An absolute URL (the placehold.co seed rows) is not ours to serve.
        if (preg_match('#^https?://#i', $stored)) {
            return redirect()->to($stored);
        }

        helper('upload');

        // Files stored since the fix live outside the document root.
        $private = private_upload_path($stored);
        if ($private !== null) {
            $real = realpath($private);
            if ($real === false || ! is_file($real)) {
                return $this->deny(404);
            }

            return $this->send($real);
        }

        $name = basename(str_replace('\\', '/', $stored));
        if ($name === '' || $name === '.' || $name === '..') {
            return $this->deny(404);
        }

        $candidates = [
            // Some early protected uploads saved only the filename rather than
            // the later `secure:<filename>` marker. They are still private
            // files, so serve them through this authorised endpoint.
            rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'secure_uploads' . DIRECTORY_SEPARATOR . $name,
            FCPATH . 'uploads/' . $name,
            FCPATH . 'uploads/receipts/' . $name, // legacy top-up/API receipts
            FCPATH . 'public/uploads/' . $name,   // where the relative-path bug wrote
            FCPATH . 'public/uploads/receipts/' . $name,
            FCPATH . '../uploads/' . $name,
        ];

        $path = null;
        foreach ($candidates as $candidate) {
            $real = realpath($candidate);
            if ($real !== false && is_file($real)) {
                $path = $real;
                break;
            }
        }

        if ($path === null) {
            return $this->deny(404);
        }

        return $this->send($path);
    }

    /** Streams a resolved absolute path with headers that suit a private file. */
    private function send(string $path)
    {
        $name = basename($path);
        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = self::MIME[$ext] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Length', (string) filesize($path))
            // Private: a shared cache must never hold somebody's Aadhaar card.
            ->setHeader('Cache-Control', 'private, max-age=600, must-revalidate')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            // Render inline, but never as HTML/script from our own origin.
            ->setHeader('Content-Disposition', 'inline; filename="' . $name . '"')
            ->setBody(file_get_contents($path));
    }

    /** Uniform refusal: never reveal whether the record or file exists. */
    private function deny(int $status)
    {
        return $this->response->setStatusCode($status === 401 ? 401 : 404)
                              ->setContentType('text/plain')
                              ->setBody('Not found.');
    }
}
