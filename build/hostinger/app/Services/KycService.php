<?php

namespace App\Services;

use App\Models\KycModel;
use App\Services\Kyc\KycDriverInterface;
use App\Services\Kyc\MockKycDriver;
use App\Services\Kyc\UnavailableKycDriver;

/**
 * KycService — the app's single entry point for online KYC. Resolves the active
 * driver from env (KYC_DRIVER=mock on staging; a real provider in prod), calls
 * it, writes an audit row, updates the entity's KYC columns, and rolls up
 * kyc_status. Controllers talk to this, never to a driver directly.
 *
 * Entity types: 'user' (users table) and 'addon' (addon_users). Company entities
 * and staff both live in `users`, so they use entityType 'user'.
 */
class KycService
{
    /** Shown when a money action is blocked because identity KYC isn't complete. */
    public const GATE_MESSAGE = 'Your KYC is not verified yet. Add your PAN and Aadhaar numbers and documents in your Profile; our team will verify them.';
    /** Additional requirement for withdrawals — a verified payout bank. */
    public const GATE_BANK_MESSAGE = 'You need a verified bank account for this. Add it under Bank Accounts; our team will verify it.';

    private KycDriverInterface $driver;
    private KycModel $audit;
    private $db;

    public function __construct(?KycDriverInterface $driver = null)
    {
        $this->driver = $driver ?: self::resolveDriver();
        $this->audit  = new KycModel();
        $this->db     = \Config\Database::connect();
    }

    /** Picks the driver from KYC_DRIVER (defaults to the mock). */
    public static function resolveDriver(?string $environment = null): KycDriverInterface
    {
        $name = strtolower((string) (env('KYC_DRIVER') ?: 'mock'));
        switch ($name) {
            // case 'surepass': return new \App\Services\Kyc\SurepassKycDriver();  // wired at prod time
            case 'mock':
            default:
                // the mock accepts a fixed OTP and fakes bank checks, so it never runs on a live site
                return ($environment ?? ENVIRONMENT) === 'production' ? new UnavailableKycDriver() : new MockKycDriver();
        }
    }

    public function driverName(): string
    {
        return $this->driver->name();
    }

    /**
     * An admin approves (or removes approval of) a member's identity after checking the documents by hand.
     * This is the way to verify members while no online KYC provider is connected.
     *
     * @return array{success:bool, message:string}
     */
    public function manualIdentity(int $userId, bool $approve, int $adminId, string $note = ''): array
    {
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (!$user) {
            return ['success' => false, 'message' => 'Member not found.'];
        }
        if ($approve && (empty($user['pancard']) || empty($user['aadhar']) || empty($user['panimage']) || empty($user['aadharfimage']))) {
            return ['success' => false, 'message' => 'The member must first enter PAN and Aadhaar numbers and upload the PAN card and Aadhaar front.'];
        }
        $flags = ['aadhaar_verified' => (int) $approve, 'pan_verified' => (int) $approve];
        if (strtolower((string) ($user['entity_type'] ?? '')) === 'company') {
            if ($approve && (int) ($user['is_gst_registered'] ?? 0) === 1
                && $this->db->table('user_gst')->where('user_id', $userId)->countAllResults() === 0) {
                return ['success' => false, 'message' => 'This company has not entered its GST details yet.'];
            }
            $flags['gst_verified'] = (int) $approve;
        }
        $this->db->table('users')->where('id', $userId)->update($flags);
        $this->recomputeStatus('user', $userId);
        $this->logManual('user', $userId, 'identity', $approve, $adminId, $note);

        return ['success' => true, 'message' => $approve ? 'Identity KYC approved.' : 'Identity approval removed.'];
    }

    /** The same for one bank account: only a verified account can receive a payout. */
    public function manualBank(int $bankId, int $userId, bool $approve, int $adminId): array
    {
        $bank = $this->db->table('userbank')->where('id_bank', $bankId)->where('id_user', $userId)->get()->getRowArray();
        if (!$bank) {
            return ['success' => false, 'message' => 'Bank account not found.'];
        }
        if ($approve && !empty($bank['is_disabled'])) {
            return ['success' => false, 'message' => 'A disabled bank account cannot be approved.'];
        }
        $this->db->table('userbank')->where('id_bank', $bankId)->update([
            'is_verified'          => (int) $approve,
            'verified_holder_name' => $approve ? $bank['accountname'] : null,
            'verified_at'          => $approve ? date('Y-m-d H:i:s') : null,
        ]);
        $this->recomputeBankFlag($userId);
        $this->logManual('userbank', $bankId, 'bank', $approve, $adminId, '');

        return ['success' => true, 'message' => $approve ? 'Bank account approved.' : 'Bank approval removed.'];
    }

    private function logManual(string $entityType, int $entityId, string $check, bool $approve, int $adminId, string $note): void
    {
        $this->audit->record($entityType, $entityId, $check, [
            'status'  => $approve ? 'success' : 'failed',
            'driver'  => 'manual',
            'ref'     => 'admin:' . $adminId,
            'message' => ($approve ? 'Approved by hand' : 'Approval removed') . ($note !== '' ? ': ' . $note : ''),
            'raw'     => ['admin_id' => $adminId],
        ]);
    }

    private function tableFor(string $entityType): ?string
    {
        return ['user' => 'users', 'addon' => 'addon_users'][$entityType] ?? null;
    }

    // ── PAN ─────────────────────────────────────────────────────────────────
    public function panVerify(string $entityType, int $entityId, string $pan, string $expectedName): array
    {
        $r      = $this->driver->verifyPan($pan, $expectedName);
        $status = 'failed';
        if (!empty($r['success'])) {
            if ($this->nameMatches($expectedName, (string) ($r['name'] ?? ''))) {
                $status = 'success';
            } else {
                $r['success'] = false;
                $r['message'] = 'PAN is valid but the registered name does not match this profile.';
            }
        }
        $this->log($entityType, $entityId, 'pan', $status, $r);
        if ($status === 'success') {
            $this->setFlag($entityType, $entityId, 'pan_verified', 1);
            $this->mergeKycData($entityType, $entityId, ['pan' => $pan, 'pan_name' => $r['name'] ?? null]);
            $this->recomputeStatus($entityType, $entityId);
        }
        return $r;
    }

    // ── Aadhaar OTP eKYC ────────────────────────────────────────────────────
    public function aadhaarInitiate(string $entityType, int $entityId, string $aadhaar): array
    {
        $r = $this->driver->initiateAadhaarOtp($aadhaar);
        $this->log($entityType, $entityId, 'aadhaar', !empty($r['success']) ? 'pending' : 'failed', $r);
        return $r;
    }

    public function aadhaarVerify(string $entityType, int $entityId, string $ref, string $otp, bool $autofill = true): array
    {
        $r      = $this->driver->verifyAadhaarOtp($ref, $otp);
        $status = !empty($r['success']) ? 'success' : 'failed';
        $this->log($entityType, $entityId, 'aadhaar', $status, $r);
        if ($status === 'success') {
            $this->setFlag($entityType, $entityId, 'aadhaar_verified', 1);
            $this->mergeKycData($entityType, $entityId, [
                'aadhaar_name' => $r['name'] ?? null, 'dob' => $r['dob'] ?? null,
                'gender' => $r['gender'] ?? null, 'address' => $r['address'] ?? null,
                'city' => $r['city'] ?? null, 'state' => $r['state'] ?? null, 'pincode' => $r['pincode'] ?? null,
            ]);
            if ($autofill) {
                $this->autofillFromAadhaar($entityType, $entityId, $r);
            }
            $this->recomputeStatus($entityType, $entityId);
        }
        return $r;
    }

    // ── Bank (penny-drop) ───────────────────────────────────────────────────
    public function bankVerify(int $bankId, int $userId, string $accountNo, string $ifsc, string $expectedName, string $entityType = 'user'): array
    {
        $bank = $this->db->table('userbank')->where('id_bank', $bankId)->where('id_user', $userId)->get()->getRowArray();
        if (!$bank || (string) $bank['accountnumber'] !== $accountNo || strcasecmp((string) $bank['bankifsc'], $ifsc) !== 0) {
            return ['success' => false, 'message' => 'Bank account not found or its details have changed. Please reload and retry.'];
        }
        $r      = $this->driver->verifyBankAccount($accountNo, $ifsc, $expectedName);
        $status = 'failed';
        if (!empty($r['success'])) {
            if ($this->nameMatches($expectedName, (string) ($r['holder_name'] ?? ''))) {
                $status = 'success';
            } else {
                $r['success'] = false;
                $r['message'] = 'Bank verified, but the account holder name does not match this profile.';
            }
        }
        if ($status === 'success') {
            $this->db->transBegin();
            try {
                $saved = $this->db->table('userbank')->where('id_bank', $bankId)->where('id_user', $userId)->update([
                    'is_verified' => 1, 'verified_holder_name' => $r['holder_name'] ?? null, 'verified_at' => date('Y-m-d H:i:s'),
                ]);
                $this->setFlag($entityType, $userId, 'bank_verified', 1);
                if (!$saved || !$this->db->transStatus()) throw new \RuntimeException('Bank verification save failed.');
                $this->db->transCommit();
            } catch (\Throwable $e) {
                $this->db->transRollback();
                log_message('error', 'Bank verification persistence failed: ' . $e->getMessage());
                $status = 'failed';
                $r = ['success' => false, 'message' => 'Bank verification could not be saved. Please retry.'];
            }
        }
        $this->log('userbank', $bankId, 'bank', $status, $r);
        return $r;
    }

    /**
     * Make the member's bank_verified flag say what their accounts say.
     *
     * The flag used to be a one-way latch: set when an account passed, never
     * cleared. Delete that account (or edit its number) and the profile kept
     * showing "bank verified" while there was no verified account to pay into
     * — so the KYC panel said ✓ and the withdrawal form said "not verified",
     * both reading the truth as they saw it. The flag is derived now: true
     * exactly when at least one of the member's accounts is verified.
     *
     * @return bool the flag's new value
     */
    public function recomputeBankFlag(int $userId, string $entityType = 'user'): bool
    {
        $has = $this->db->table('userbank')
            ->where('id_user', $userId)
            ->where('is_verified', 1)
            ->where('is_disabled', 0)
            ->countAllResults() > 0;

        $this->setFlag($entityType, $userId, 'bank_verified', $has ? 1 : 0);

        return $has;
    }

    /**
     * An account's details changed: its old verification no longer applies.
     * Clears the row's mark and recomputes the member's flag. Callers then
     * re-verify the new details.
     */
    public function invalidateBank(int $bankId, int $userId, string $entityType = 'user'): void
    {
        $this->db->table('userbank')->where('id_bank', $bankId)->update([
            'is_verified' => 0, 'verified_holder_name' => null, 'verified_at' => null,
        ]);
        $this->recomputeBankFlag($userId, $entityType);
    }

    // ── GST (company entity) ────────────────────────────────────────────────
    public function gstVerify(string $entityType, int $entityId, string $gstin, string $expectedName): array
    {
        $r      = $this->driver->verifyGst($gstin, $expectedName);
        $status = !empty($r['success']) ? 'success' : 'failed';
        $this->log($entityType, $entityId, 'gst', $status, $r);
        if ($status === 'success') {
            $this->setFlag($entityType, $entityId, 'gst_verified', 1);
            $this->mergeKycData($entityType, $entityId, ['gst_legal_name' => $r['legal_name'] ?? null, 'gst_address' => $r['address'] ?? null]);
            $this->recomputeStatus($entityType, $entityId);
        }
        return $r;
    }

    // ── Roll-up + helpers ───────────────────────────────────────────────────

    /**
     * kyc_status = 'verified' once identity is proven (Aadhaar + PAN, and GST too
     * for a company entity). Bank is tracked separately and additionally required
     * at withdrawal time. 'pending' once any check has been attempted.
     */
    public function recomputeStatus(string $entityType, int $entityId): void
    {
        $t = $this->tableFor($entityType);
        if (!$t) {
            return;
        }
        // Only the users table carries entity_type / gst_verified (company KYC);
        // addon_users is always individual.
        $cols = ($entityType === 'user')
            ? 'aadhaar_verified, pan_verified, entity_type, gst_verified'
            : 'aadhaar_verified, pan_verified';
        $row = $this->db->table($t)->select($cols)->where('id', $entityId)->get()->getRowArray();
        if (!$row) {
            return;
        }
        $isCompany = ($entityType === 'user') && strtolower((string) ($row['entity_type'] ?? '')) === 'company';
        $identityDone = (int) $row['aadhaar_verified'] === 1
            && (int) $row['pan_verified'] === 1
            && (!$isCompany || (int) ($row['gst_verified'] ?? 0) === 1);

        if ($identityDone) {
            $this->db->table($t)->where('id', $entityId)->update(['kyc_status' => 'verified', 'kyc_verified_at' => date('Y-m-d H:i:s')]);
            $this->activateFreeBroker($entityType, $entityId);
        } else {
            $this->db->table($t)->where('id', $entityId)->update(['kyc_status' => 'pending']);
        }
    }

    /**
     * Free broker registration: once Aadhaar + PAN are verified a Broker has
     * nothing left to do, so move them from "payment pending" (2) to active (3).
     * Only fires when the broker_registration_fee setting is explicitly 0.
     */
    private function activateFreeBroker(string $entityType, int $userId): void
    {
        if ($entityType !== 'user') {
            return;
        }
        $fee = (new \App\Models\SettingModel())->getSetting('broker_registration_fee');
        if (! is_numeric($fee) || (int) $fee !== 0) {
            return;
        }
        $this->db->table('users')
            ->where('id', $userId)
            ->where('verified', 2)
            ->where('broker_investor', 'Broker')
            ->update(['verified' => 3]);
    }

    /** True when the entity's identity KYC is complete (Aadhaar + PAN). */
    public static function isVerified(?array $entity): bool
    {
        return is_array($entity) && ($entity['kyc_status'] ?? '') === 'verified';
    }

    /** True when ALL THREE checks are verified — Aadhaar + PAN + Bank (used by refunds). */
    /**
     * Is this entity cleared to be paid money — Aadhaar, PAN, bank account, and
     * GST where the entity is a company?
     *
     * The company rule is not an extra: recomputeStatus() has always required
     * gst_verified before it will call a company 'verified', while this method
     * — the one the money-out gates actually call — did not. A company broker
     * could therefore be short of GST verification, be shown as pending KYC,
     * and still pass the refund gate. The two now apply the same rule.
     *
     * Derived from the row rather than a parameter, so a caller cannot get it
     * wrong by omission: `entity_type` is only present on `users`, and
     * `addon_users` are always individuals.
     */
    /**
     * What a member may upload as an identity document, and how large.
     *
     * One definition, read by the web upload, the mobile API and the form's
     * accept attribute. They each had their own list before, so a format one
     * accepted another refused -- which is how .webp came to be rejected by a
     * form that offered "image/*".
     *
     * 512 KB is deliberately small: these are photographs of documents, not
     * archival scans, and a phone camera will exceed it without being told.
     * The message says so rather than just refusing.
     */
    public const DOC_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'avif', 'heic', 'heif', 'pdf'];
    public const DOC_MAX_BYTES  = 512 * 1024;

    /** For a file input's accept attribute. */
    public static function docAccept(): string
    {
        return 'image/*,application/pdf';
    }

    /** "512 KB", for a message. */
    public static function docMaxLabel(): string
    {
        return round(self::DOC_MAX_BYTES / 1024) . ' KB';
    }

    public static function isFullyVerified(?array $entity): bool
    {
        if (!is_array($entity)) {
            return false;
        }

        // Online KYC turned off for this member: accept documents instead.
        if (! self::usesOnlineKyc($entity)) {
            return self::documentsComplete($entity);
        }

        $ok = (int) ($entity['aadhaar_verified'] ?? 0) === 1
            && (int) ($entity['pan_verified'] ?? 0) === 1
            && (int) ($entity['bank_verified'] ?? 0) === 1;

        if ($ok && self::isCompany($entity)) {
            $ok = (int) ($entity['gst_verified'] ?? 0) === 1;
        }

        return $ok;
    }

    /**
     * A refusal split into the parts a dialog actually has.
     *
     * Written as one sentence, a refusal reads: "Please complete your KYC
     * verification before initiating a refund. Pending: Bank account. Add a
     * bank account from My Bank Accounts." — the same fact three times, with
     * the thing to do buried in the middle of it.
     *
     * The title names the blocker, the message says why it matters, and the
     * detail says where to go. Someone reading only the title should already
     * know what is wrong.
     *
     * @param  list<string> $pending from pendingChecks()
     * @return array{title: string, message: string, detail: string}
     */
    public static function refusalParts(?array $entity, array $pending): array
    {
        if ($pending === []) {
            return ['title' => '', 'message' => '', 'detail' => ''];
        }

        $bankOnly = $pending === ['Bank account'];
        $docs     = array_values(array_diff($pending, ['Bank account']));

        if ($bankOnly) {
            return [
                'title'   => 'Add a bank account first',
                'message' => 'A refund is paid into your bank account, so you need one on file before you can request it.',
                'detail'  => 'Add one from My Bank Accounts. Everything else on your account is already in order.',
            ];
        }

        if ($docs === $pending) {                       // no bank needed
            $one    = count($docs) === 1;
            $online = self::usesOnlineKyc($entity);

            return [
                // The title already names what is missing when there is only
                // one, so the message says why it is needed rather than
                // repeating it back.
                'title'   => $one
                    ? $docs[0] . ' is missing'
                    : count($docs) . ' documents are missing',
                'message' => $one
                    ? 'A refund needs all three identity documents on file before it can be requested.'
                    : 'Still needed: ' . implode(', ', $docs) . '.',
                'detail'  => $online
                    ? ($one ? 'Verify it from Profile → Online KYC.' : 'Verify them from Profile → Online KYC.')
                    : ($one ? 'Upload it from Profile → KYC Documents.' : 'Upload them from Profile → KYC Documents.'),
            ];
        }

        // Both a document and the bank account.
        return [
            'title'   => 'Your KYC is not complete',
            'message' => 'Still needed: ' . implode(', ', $pending) . '.',
            'detail'  => self::howToComplete($entity, $pending),
        ];
    }

    /**
     * Where to go to clear what is outstanding.
     *
     * The refusal used to end "Verify these from your Profile → Online KYC"
     * whatever was actually pending. For a member switched to documents that is
     * the wrong screen entirely, and for anyone missing only a bank account it
     * was the wrong screen in either mode -- bank accounts are not part of
     * Online KYC. Being sent somewhere that cannot help is worse than being
     * told nothing.
     *
     * @param list<string> $pending from pendingChecks()
     */
    public static function howToComplete(?array $entity, array $pending): string
    {
        if ($pending === []) {
            return '';
        }

        $needsBank = in_array('Bank account', $pending, true);
        $others    = array_values(array_diff($pending, ['Bank account']));

        $steps = [];

        if ($others !== []) {
            $steps[] = self::usesOnlineKyc($entity)
                ? 'Verify ' . implode(' and ', $others) . ' from Profile → Online KYC'
                : 'Upload ' . implode(', ', $others) . ' from Profile → KYC Documents';
        }

        if ($needsBank) {
            $steps[] = 'Add a bank account from My Bank Accounts';
        }

        return implode('. ', $steps) . '.';
    }

    /**
     * Whether this member is checked by Online KYC or by documents.
     *
     * Online KYC -- Aadhaar OTP, PAN lookup, bank verification -- clears most
     * members, but not all: a name that does not match, an Aadhaar with no
     * linked mobile, a PAN the API will not resolve. Those members could never
     * request a refund, through no fault of their own and with nothing they
     * could do about it. An admin can switch them to documents instead.
     *
     * Defaults to online, so a member with no explicit setting is unaffected.
     */
    public static function usesOnlineKyc(?array $entity): bool
    {
        return (int) ($entity['online_kyc_enabled'] ?? 1) === 1;
    }

    /**
     * The document route: all three scans on file, and a bank account to pay to.
     *
     * The bank account is not optional -- a refund has to go somewhere, and
     * under Online KYC that is what bank_verified guaranteed.
     */
    public static function documentsComplete(?array $entity): bool
    {
        return self::documentChecks($entity) === [];
    }

    /**
     * @return list<string> the document requirements still outstanding
     */
    private static function documentChecks(?array $entity): array
    {
        if (! is_array($entity)) {
            return ['PAN card', 'Aadhaar front', 'Aadhaar back', 'Bank account'];
        }

        $p = [];
        if (empty($entity['panimage']))     $p[] = 'PAN card';
        if (empty($entity['aadharfimage'])) $p[] = 'Aadhaar front';
        if (empty($entity['aadharbimage'])) $p[] = 'Aadhaar back';

        if (! self::hasBankAccount($entity)) {
            $p[] = 'Bank account';
        }

        return $p;
    }

    /** At least one bank account on file for this member. */
    private static function hasBankAccount(?array $entity): bool
    {
        $id = (int) ($entity['id'] ?? 0);
        if ($id <= 0) {
            return false;
        }

        try {
            return \Config\Database::connect()
                ->table('userbank')->where('id_user', $id)->countAllResults() > 0;
        } catch (\Throwable $e) {
            // Never let a lookup failure silently pass someone as verified.
            log_message('error', 'Bank account check failed for user ' . $id . ': ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Labels of the checks still pending, so a refusal can name them rather
     * than saying "KYC incomplete" and leaving someone to guess.
     */
    public static function pendingChecks(?array $entity): array
    {
        if (!is_array($entity)) {
            return ['Aadhaar', 'PAN', 'Bank account'];
        }
        // Documents route: name the scans and the bank account, not the online
        // checks, or the member is sent to a screen that cannot help them.
        if (! self::usesOnlineKyc($entity)) {
            return self::documentChecks($entity);
        }

        $p = [];
        if ((int) ($entity['aadhaar_verified'] ?? 0) !== 1) $p[] = 'Aadhaar';
        if ((int) ($entity['pan_verified'] ?? 0) !== 1)     $p[] = 'PAN';
        if ((int) ($entity['bank_verified'] ?? 0) !== 1)    $p[] = 'Bank account';
        if (self::isCompany($entity) && (int) ($entity['gst_verified'] ?? 0) !== 1) {
            $p[] = 'GST';
        }
        return $p;
    }

    /** A company entity — only `users` carries entity_type; addon_users never do. */
    private static function isCompany(?array $entity): bool
    {
        return is_array($entity)
            && strtolower((string) ($entity['entity_type'] ?? '')) === 'company';
    }

    private function setFlag(string $entityType, int $id, string $col, int $val): void
    {
        $t = $this->tableFor($entityType);
        if ($t) {
            $this->db->table($t)->where('id', $id)->update([$col => $val]);
        }
    }

    private function mergeKycData(string $entityType, int $id, array $new): void
    {
        $t = $this->tableFor($entityType);
        if (!$t) {
            return;
        }
        $row     = $this->db->table($t)->select('kyc_data')->where('id', $id)->get()->getRowArray();
        $current = [];
        if ($row && !empty($row['kyc_data'])) {
            $decoded = json_decode($row['kyc_data'], true);
            if (is_array($decoded)) {
                $current = $decoded;
            }
        }
        $merged = array_filter($new, static fn($v) => $v !== null) + $current;
        $this->db->table($t)->where('id', $id)->update(['kyc_data' => json_encode($merged)]);
    }

    /** Overwrite address/DOB fields with the authoritative Aadhaar eKYC values. */
    private function autofillFromAadhaar(string $entityType, int $id, array $r): void
    {
        $t = $this->tableFor($entityType);
        if (!$t) {
            return;
        }
        $set = [];
        if (!empty($r['address'])) { $set['address'] = mb_substr((string) $r['address'], 0, 255); }
        if (!empty($r['city']))    { $set['city']    = $r['city']; }
        if (!empty($r['state']))   { $set['state']   = mb_substr((string) $r['state'], 0, 30); }
        if (!empty($r['pincode'])) { $set['pincode'] = $r['pincode']; }
        if (!empty($r['dob']))     { $set['date_birth'] = $r['dob']; }
        if ($entityType === 'addon' && !empty($r['gender'])) { $set['gender'] = $r['gender']; }
        if (!empty($set)) {
            $this->db->table($t)->where('id', $id)->update($set);
        }
    }

    private function log(string $entityType, int $entityId, string $checkType, string $status, array $r): void
    {
        $this->audit->record($entityType, $entityId, $checkType, [
            'status'  => $status,
            'driver'  => $this->driver->name(),
            'ref'     => $r['ref'] ?? null,
            'message' => $r['message'] ?? '',
            'raw'     => $r['raw'] ?? [],
        ]);
    }

    /** Loose name match: normalise (A–Z, upper), then require token-subset either way. */
    private function nameMatches(string $a, string $b): bool
    {
        $norm = static function (string $s): array {
            $s = strtoupper(preg_replace('/[^A-Za-z ]/', '', $s));
            return array_values(array_filter(explode(' ', preg_replace('/\s+/', ' ', trim($s)))));
        };
        $ta = $norm($a);
        $tb = $norm($b);
        if (empty($ta) || empty($tb)) {
            return false;
        }
        $short = count($ta) <= count($tb) ? $ta : $tb;
        $long  = count($ta) <= count($tb) ? $tb : $ta;
        foreach ($short as $tok) {
            if (!in_array($tok, $long, true)) {
                return false;
            }
        }
        return true;
    }
}
