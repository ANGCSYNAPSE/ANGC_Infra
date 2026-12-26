<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Services\KycService;

/**
 * Self-service online KYC for the logged-in user (Aadhaar OTP eKYC + PAN).
 * A newly added bank account remains pending. An authorised back-office user
 * starts its verification from the member's Admin Actions panel. All calls go
 * through KycService, which drives the mock provider on staging and the real
 * provider in production.
 *
 * Routes (group 'kyc', auth filter):
 *   POST kyc/pan             — verify PAN
 *   POST kyc/aadhaar/init    — send Aadhaar OTP
 *   POST kyc/aadhaar/verify  — verify Aadhaar OTP
 *   GET  kyc/status          — current KYC state (JSON)
 */
class KycController extends BaseController
{
    protected $userModel;
    protected KycService $kyc;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kyc       = new KycService();
        helper(['url']);
    }

    private function currentUser(): ?array
    {
        $id = (int) session()->get('user_id');
        return $id > 0 ? $this->userModel->find($id) : null;
    }

    private function json(array $body, int $status = 200)
    {
        try {
            $security          = service('security');
            $body['csrf_name'] = $security->getTokenName();
            $body['csrf_hash'] = $security->getHash();
        } catch (\Throwable $e) { /* ignore */ }
        return $this->response->setStatusCode($status)->setJSON($body);
    }

    /** POST kyc/pan { pancard } */
    public function pan()
    {
        $user = $this->currentUser();
        if (!$user) {
            return $this->json(['ok' => false, 'message' => 'Session expired. Please log in.'], 401);
        }
        $pan = strtoupper(trim((string) $this->request->getPost('pancard')));
        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) {
            return $this->json(['ok' => false, 'message' => 'Enter a valid 10-character PAN (e.g. ABCDE1234F).']);
        }
        $r = $this->kyc->panVerify('user', (int) $user['id'], $pan, $this->expectedNameFor($user));

        // A PAN that passed Online KYC also fills the profile form's PAN field, so the
        // member is not asked to type it a second time (that field is required).
        $fill = [];
        if (!empty($r['success']) && $this->saveIdentityNumber((int) $user['id'], 'pancard', $pan)) {
            $fill['pancard'] = $pan;
        }

        return $this->json([
            'ok'         => (bool) ($r['success'] ?? false),
            'message'    => $r['message'] ?? '',
            'kyc_status' => $this->userModel->find($user['id'])['kyc_status'] ?? 'pending',
            'fill'       => $fill,
        ]);
    }

    /**
     * Store an identity number (users.pancard / users.aadhar) that Online KYC has just
     * verified, but only into an empty field — never over a number the member or an
     * admin already saved. Returns true when the field now holds this number.
     * A duplicate (the column is unique) or any DB error is logged and ignored: it
     * must never fail the KYC step itself.
     */
    private function saveIdentityNumber(int $userId, string $column, string $value): bool
    {
        if (!in_array($column, ['pancard', 'aadhar'], true) || $value === '') {
            return false;
        }
        try {
            $db  = db_connect();
            $row = $db->table('users')->select($column)->where('id', $userId)->get()->getRowArray();
            if (!$row) {
                return false;
            }
            $current = trim((string) ($row[$column] ?? ''));
            if ($current === $value) {
                return true;                         // already saved
            }
            if ($current !== '') {
                return false;                        // keep what is on file
            }
            $db->table('users')->where('id', $userId)->update([$column => $value]);
            return true;
        } catch (\Throwable $e) {
            log_message('error', '[Kyc] could not save verified ' . $column . ' for user ' . $userId . ': ' . $e->getMessage());
            return false;
        }
    }

    /** POST kyc/aadhaar/init { aadhaar } — returns a ref the client passes back to verify. */
    public function aadhaarInit()
    {
        $user = $this->currentUser();
        if (!$user) {
            return $this->json(['ok' => false, 'message' => 'Session expired. Please log in.'], 401);
        }
        $aadhaar = preg_replace('/\D/', '', (string) $this->request->getPost('aadhaar'));
        if (strlen($aadhaar) !== 12) {
            return $this->json(['ok' => false, 'message' => 'Enter a valid 12-digit Aadhaar number.']);
        }
        $r = $this->kyc->aadhaarInitiate('user', (int) $user['id'], $aadhaar);
        if (empty($r['success'])) {
            return $this->json(['ok' => false, 'message' => $r['message'] ?? 'Could not send OTP.']);
        }
        // Stash the provider ref server-side (don't trust the client to preserve it).
        session()->set('kyc_aadhaar_ref', $r['ref']);
        // The number is kept server-side too, so it can be saved to the profile once the OTP passes.
        session()->set('kyc_aadhaar_no', $aadhaar);
        return $this->json(['ok' => true, 'message' => $r['message'] ?? 'OTP sent.']);
    }

    /** POST kyc/aadhaar/verify { otp } */
    public function aadhaarVerify()
    {
        $user = $this->currentUser();
        if (!$user) {
            return $this->json(['ok' => false, 'message' => 'Session expired. Please log in.'], 401);
        }
        $ref = (string) session()->get('kyc_aadhaar_ref');
        if ($ref === '') {
            return $this->json(['ok' => false, 'message' => 'Please request an OTP first.']);
        }
        $otp = trim((string) $this->request->getPost('otp'));
        $r   = $this->kyc->aadhaarVerify('user', (int) $user['id'], $ref, $otp);
        $fill = [];
        if (!empty($r['success'])) {
            session()->remove('kyc_aadhaar_ref');
            // Fill the profile form's Aadhaar field with the number that just passed the OTP.
            $aadhaarNo = (string) session()->get('kyc_aadhaar_no');
            session()->remove('kyc_aadhaar_no');
            if ($aadhaarNo !== '' && $this->saveIdentityNumber((int) $user['id'], 'aadhar', $aadhaarNo)) {
                $fill['aadhar'] = $aadhaarNo;
            }
        }
        $fresh = $this->userModel->find($user['id']);
        return $this->json([
            'ok'         => (bool) ($r['success'] ?? false),
            'message'    => $r['message'] ?? '',
            'kyc_status' => $fresh['kyc_status'] ?? 'pending',
            'fill'       => $fill,
            // Return the Aadhaar-derived fields so the UI can fill + lock them.
            'autofill'   => [
                'address'    => $fresh['address'] ?? '',
                'city'       => $fresh['city'] ?? '',
                'state'      => $fresh['state'] ?? '',
                'pincode'    => $fresh['pincode'] ?? '',
                'date_birth' => $fresh['date_birth'] ?? '',
            ],
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  ADMIN — run/assist KYC for a target user from the viewuser page.
    //  PAN + bank run directly; Aadhaar is assisted (admin initiates, the user
    //  relays the OTP that was sent to their Aadhaar-linked mobile).
    //  Routes gated by permission:users:edit; role re-checked here.
    // ══════════════════════════════════════════════════════════════════════

    /** POST kyc/admin/manual-identity { user_id, decision: approve|revoke, note? } — admin only (Config\Access). */
    public function adminManualIdentity()
    {
        $userId = (int) $this->request->getPost('user_id');
        $res    = (new \App\Services\KycService())->manualIdentity(
            $userId,
            $this->request->getPost('decision') === 'approve',
            (int) session()->get('user_id'),
            mb_substr(trim((string) $this->request->getPost('note')), 0, 200)
        );

        return redirect()->to('profile/viewuser/' . $userId)->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    /** POST kyc/admin/manual-bank { user_id, bank_id, decision: approve|revoke } — admin only (Config\Access). */
    public function adminManualBank()
    {
        $userId = (int) $this->request->getPost('user_id');
        $res    = (new \App\Services\KycService())->manualBank(
            (int) $this->request->getPost('bank_id'),
            $userId,
            $this->request->getPost('decision') === 'approve',
            (int) session()->get('user_id')
        );

        return redirect()->to('profile/viewuser/' . $userId)->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    private function adminOk(): bool
    {
        return in_array((string) (session()->get('verified') ?? '0'), ['4', '8', '9', '10'], true);
    }

    private function targetUser(): ?array
    {
        $id = (int) $this->request->getPost('user_id');
        return $id > 0 ? $this->userModel->find($id) : null;
    }

    /** POST kyc/admin/pan { user_id, pancard } */
    public function adminPan()
    {
        if (!$this->adminOk()) return $this->json(['ok' => false, 'message' => 'Not authorised.'], 403);
        $target = $this->targetUser();
        if (!$target) return $this->json(['ok' => false, 'message' => 'User not found.'], 404);
        $pan = strtoupper(trim((string) $this->request->getPost('pancard')));
        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) {
            return $this->json(['ok' => false, 'message' => 'Enter a valid PAN.']);
        }
        $r = $this->kyc->panVerify('user', (int) $target['id'], $pan, $this->expectedNameFor($target));
        return $this->json(['ok' => (bool) ($r['success'] ?? false), 'message' => $r['message'] ?? '',
            'kyc_status' => $this->userModel->find($target['id'])['kyc_status'] ?? 'pending']);
    }

    /** POST kyc/admin/aadhaar/init { user_id, aadhaar } */
    public function adminAadhaarInit()
    {
        if (!$this->adminOk()) return $this->json(['ok' => false, 'message' => 'Not authorised.'], 403);
        $target = $this->targetUser();
        if (!$target) return $this->json(['ok' => false, 'message' => 'User not found.'], 404);
        $aadhaar = preg_replace('/\D/', '', (string) $this->request->getPost('aadhaar'));
        if (strlen($aadhaar) !== 12) return $this->json(['ok' => false, 'message' => 'Enter a valid 12-digit Aadhaar.']);
        $r = $this->kyc->aadhaarInitiate('user', (int) $target['id'], $aadhaar);
        if (empty($r['success'])) return $this->json(['ok' => false, 'message' => $r['message'] ?? 'Could not send OTP.']);
        session()->set('kyc_admin_ref_' . (int) $target['id'], $r['ref']);
        return $this->json(['ok' => true, 'message' => $r['message'] ?? 'OTP sent to the user\'s Aadhaar-linked mobile.']);
    }

    /** POST kyc/admin/aadhaar/verify { user_id, otp } */
    public function adminAadhaarVerify()
    {
        if (!$this->adminOk()) return $this->json(['ok' => false, 'message' => 'Not authorised.'], 403);
        $target = $this->targetUser();
        if (!$target) return $this->json(['ok' => false, 'message' => 'User not found.'], 404);
        $ref = (string) session()->get('kyc_admin_ref_' . (int) $target['id']);
        if ($ref === '') return $this->json(['ok' => false, 'message' => 'Send an OTP first.']);
        $r = $this->kyc->aadhaarVerify('user', (int) $target['id'], $ref, trim((string) $this->request->getPost('otp')));
        if (!empty($r['success'])) session()->remove('kyc_admin_ref_' . (int) $target['id']);
        return $this->json(['ok' => (bool) ($r['success'] ?? false), 'message' => $r['message'] ?? '',
            'kyc_status' => $this->userModel->find($target['id'])['kyc_status'] ?? 'pending']);
    }

    /** POST kyc/admin/bank { user_id, bank_id } — penny-drop a specific bank. */
    public function adminBank()
    {
        if (!$this->adminOk()) return $this->json(['ok' => false, 'message' => 'Not authorised.'], 403);
        $target = $this->targetUser();
        if (!$target) return $this->json(['ok' => false, 'message' => 'User not found.'], 404);
        $bankId = (int) $this->request->getPost('bank_id');
        $bank   = \Config\Database::connect()->table('userbank')->where('id_bank', $bankId)->where('id_user', (int) $target['id'])->get()->getRowArray();
        if (!$bank) return $this->json(['ok' => false, 'message' => 'Bank account not found for this user.']);
        if (!empty($bank['is_disabled'])) return $this->json(['ok' => false, 'message' => 'Enable this bank account before verifying it.']);
        $name = trim(($target['first_name'] ?? '') . ' ' . ($target['last_name'] ?? ''));
        $r    = $this->kyc->bankVerify($bankId, (int) $target['id'], (string) $bank['accountnumber'], (string) $bank['bankifsc'], $name);
        return $this->json([
            'ok'         => (bool) ($r['success'] ?? false),
            'message'    => $r['message'] ?? '',
            'kyc_status' => $this->userModel->find($target['id'])['kyc_status'] ?? 'pending',
        ]);
    }

    /** Expected name for PAN/GST matching: a company's legal name, else the person's name. */
    private function expectedNameFor(array $user): string
    {
        if (($user['entity_type'] ?? 'Individual') === 'Company') {
            $gst = (new \App\Models\UserGstModel())->getByUser((int) $user['id']);
            if ($gst && !empty($gst['legal_name'])) {
                return (string) $gst['legal_name'];
            }
        }
        return trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    }

    /** Resolve the GSTIN to verify for a company user (from their GST record). */
    private function gstinFor(array $user): string
    {
        $gst = (new \App\Models\UserGstModel())->getByUser((int) $user['id']);
        return $gst ? strtoupper(trim((string) ($gst['gst_number'] ?? ''))) : '';
    }

    // ── GST (company entity) ────────────────────────────────────────────────

    /** POST kyc/gst — self: verify the logged-in company's GSTIN. */
    public function gst()
    {
        $user = $this->currentUser();
        if (!$user) return $this->json(['ok' => false, 'message' => 'Session expired.'], 401);
        return $this->runGst($user);
    }

    /** POST kyc/admin/gst { user_id } — admin: verify a company user's GSTIN. */
    public function adminGst()
    {
        if (!$this->adminOk()) return $this->json(['ok' => false, 'message' => 'Not authorised.'], 403);
        $user = $this->targetUser();
        if (!$user) return $this->json(['ok' => false, 'message' => 'User not found.'], 404);
        return $this->runGst($user);
    }

    private function runGst(array $user)
    {
        if (($user['entity_type'] ?? 'Individual') !== 'Company') {
            return $this->json(['ok' => false, 'message' => 'GST verification applies to company accounts only.']);
        }
        $gstin = strtoupper(trim((string) ($this->request->getPost('gstin') ?: $this->gstinFor($user))));
        if (strlen($gstin) !== 15) {
            return $this->json(['ok' => false, 'message' => 'Enter a valid 15-character GSTIN.']);
        }
        $r = $this->kyc->gstVerify('user', (int) $user['id'], $gstin, $this->expectedNameFor($user));
        return $this->json(['ok' => (bool) ($r['success'] ?? false), 'message' => $r['message'] ?? '',
            'kyc_status' => $this->userModel->find($user['id'])['kyc_status'] ?? 'pending']);
    }

    // ── Addon-user KYC (Aadhaar OTP + PAN; run by the addon's owner or admin) ─

    private function addonTarget(): ?array
    {
        $id    = (int) $this->request->getPost('addon_id');
        $addon = $id > 0 ? (new \App\Models\AddonUserModel())->find($id) : null;
        if (!$addon) return null;
        // Owner (the addon's main user) or an admin may run it.
        $me = (int) session()->get('user_id');
        if ((int) ($addon['main_user_id'] ?? 0) === $me || $this->adminOk()) {
            return $addon;
        }
        return null;
    }

    /** POST kyc/addon/pan { addon_id, pancard } */
    public function addonPan()
    {
        $a = $this->addonTarget();
        if (!$a) return $this->json(['ok' => false, 'message' => 'Not authorised or add-on not found.'], 403);
        $pan = strtoupper(trim((string) $this->request->getPost('pancard')));
        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) return $this->json(['ok' => false, 'message' => 'Enter a valid PAN.']);
        $name = trim(($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? ''));
        $r    = $this->kyc->panVerify('addon', (int) $a['id'], $pan, $name);
        return $this->json(['ok' => (bool) ($r['success'] ?? false), 'message' => $r['message'] ?? '',
            'kyc_status' => (new \App\Models\AddonUserModel())->find($a['id'])['kyc_status'] ?? 'pending']);
    }

    /** POST kyc/addon/aadhaar/init { addon_id, aadhaar } */
    public function addonAadhaarInit()
    {
        $a = $this->addonTarget();
        if (!$a) return $this->json(['ok' => false, 'message' => 'Not authorised or add-on not found.'], 403);
        $aadhaar = preg_replace('/\D/', '', (string) $this->request->getPost('aadhaar'));
        if (strlen($aadhaar) !== 12) return $this->json(['ok' => false, 'message' => 'Enter a valid 12-digit Aadhaar.']);
        $r = $this->kyc->aadhaarInitiate('addon', (int) $a['id'], $aadhaar);
        if (empty($r['success'])) return $this->json(['ok' => false, 'message' => $r['message'] ?? 'Could not send OTP.']);
        session()->set('kyc_addon_ref_' . (int) $a['id'], $r['ref']);
        return $this->json(['ok' => true, 'message' => $r['message'] ?? 'OTP sent.']);
    }

    /** POST kyc/addon/aadhaar/verify { addon_id, otp } */
    public function addonAadhaarVerify()
    {
        $a = $this->addonTarget();
        if (!$a) return $this->json(['ok' => false, 'message' => 'Not authorised or add-on not found.'], 403);
        $ref = (string) session()->get('kyc_addon_ref_' . (int) $a['id']);
        if ($ref === '') return $this->json(['ok' => false, 'message' => 'Send an OTP first.']);
        $r = $this->kyc->aadhaarVerify('addon', (int) $a['id'], $ref, trim((string) $this->request->getPost('otp')));
        if (!empty($r['success'])) session()->remove('kyc_addon_ref_' . (int) $a['id']);
        return $this->json(['ok' => (bool) ($r['success'] ?? false), 'message' => $r['message'] ?? '',
            'kyc_status' => (new \App\Models\AddonUserModel())->find($a['id'])['kyc_status'] ?? 'pending']);
    }

    /** GET kyc/status — current KYC flags for the logged-in user. */
    public function status()
    {
        $user = $this->currentUser();
        if (!$user) {
            return $this->json(['ok' => false], 401);
        }
        return $this->json([
            'ok'               => true,
            'kyc_status'       => $user['kyc_status'] ?? 'not_started',
            'aadhaar_verified' => (int) ($user['aadhaar_verified'] ?? 0),
            'pan_verified'     => (int) ($user['pan_verified'] ?? 0),
            'bank_verified'    => (int) ($user['bank_verified'] ?? 0),
        ]);
    }
}
