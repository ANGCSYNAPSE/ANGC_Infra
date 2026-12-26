<?php // app/Controllers/Api/ProfileController.php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\RankModel;
use App\Models\UserGstModel;
use App\Models\ShortUrlModel;
use App\Models\ActivityLogModel;
use App\Services\AccountLedgerService;

/**
 * Mobile API — the authenticated user's own profile (view / update / document
 * uploads). Reuses the web Models and mirrors the web verified-state rules; it
 * never touches the web ProfileController or session.
 */
class ProfileController extends BaseApiController
{
    protected UserModel $users;
    protected RankModel $ranks;
    protected UserGstModel $gst;
    protected ShortUrlModel $shortUrls;
    protected ActivityLogModel $activity;

    /** type => users column, for document uploads. */
    private const UPLOAD_MAP = [
        'photo'        => 'picture',
        'aadhar_front' => 'aadharfimage',
        'aadhar_back'  => 'aadharbimage',
        'pan'          => 'panimage',
    ];

    public function __construct()
    {
        $this->users     = new UserModel();
        $this->ranks     = new RankModel();
        $this->gst       = new UserGstModel();
        $this->shortUrls = new ShortUrlModel();
        $this->activity  = new ActivityLogModel();
    }

    // ── GET api/v1/profile ───────────────────────────────────────────────────
    public function show()
    {
        $auth = $this->currentUser();
        if (!$auth) {
            return $this->fail('Not authenticated.', 401, null, 'unauthenticated');
        }
        $user   = $this->users->find((int) $auth['id']);
        $userId = (int) $user['id'];

        // Rank
        $rankName = null; $rankValue = null;
        if ((string) $user['rank_id'] === '0') {
            $rankName = 'Admin';
        } else {
            $r = $this->ranks->where('rank_id', $user['rank_id'])->first();
            if ($r) { $rankName = $r->rank_name; $rankValue = $r->rank_value; }
        }

        // Total income (sum of incomes)
        $db = \Config\Database::connect();
        $row = $db->table('incomes')->selectSum('income_amount', 'total_income')
                  ->where('id_user', $userId)->get()->getRowArray();
        $totalIncome = max(0, (float) ($row['total_income'] ?? 0));

        // Referral short code + share visibility (mirrors the web profile page).
        //   • Investor URL (prefix 'b') — shown to everyone.
        //   • Broker URL  (prefix 'a') — Brokers always; Investors only when an
        //     admin has enabled broker_url_enabled for them.
        // The app builds the full URL from its configured site root + prefix +
        // short_code, so shared links always point at the public site.
        $referral = null;
        if (!empty($user['ref_code'])) {
            $longUrl = 'register?ref=' . urlencode($user['ref_code']);
            $boi = (string) ($user['broker_investor'] ?? 'NA');
            $brokerUrlEnabled = (int) ($user['broker_url_enabled'] ?? 0) === 1;
            $referral = [
                'ref_code'           => $user['ref_code'],
                'short_code'         => $this->resolveShortCode($longUrl),
                'broker_investor'    => $boi,
                'broker_url_enabled' => $brokerUrlEnabled,
                'prefix_broker'      => 'a',
                'prefix_investor'    => 'b',
                'show_broker'        => strtolower($boi) === 'broker' || $brokerUrlEnabled,
                'show_investor'      => true,
            ];
        }

        return $this->ok([
            'profile'      => $this->profilePayload($user),
            'rank'         => ['name' => $rankName, 'value' => $rankValue],
            'gst'          => $this->gst->getByUser($userId),
            'total_income' => round($totalIncome, 2),
            'referral'     => $referral,
            'ledger'       => (new AccountLedgerService())->build($userId),
        ], 'OK');
    }

    // ── PUT/POST api/v1/profile ──────────────────────────────────────────────
    public function update()
    {
        $auth = $this->currentUser();
        if (!$auth) {
            return $this->fail('Not authenticated.', 401, null, 'unauthenticated');
        }
        $user   = $this->users->find((int) $auth['id']);
        $userId = (int) $user['id'];

        // Validate optional PAN / Aadhaar uniqueness (same as web).
        $validation = \Config\Services::validation();
        $validation->setRules([
            'pancard' => "permit_empty|min_length[10]|max_length[10]|is_unique[users.pancard,id,{$userId}]",
            'aadhar'  => "permit_empty|min_length[12]|max_length[12]|is_unique[users.aadhar,id,{$userId}]",
        ]);
        $payload = [
            'pancard' => $this->input('pancard'),
            'aadhar'  => $this->input('aadhar'),
        ];
        if (!$validation->run($payload)) {
            return $this->validationError($validation->getErrors());
        }

        $fields = ['date_birth', 'aadhar', 'pancard', 'address', 'city', 'state', 'pincode', 'broker_investor', 'is_gst_registered'];
        $userData = [];
        foreach ($fields as $f) {
            $v = $this->input($f);
            if ($v !== null && $v !== '') {
                $userData[$f] = ($f === 'is_gst_registered') ? (int) ((string) $v === '1') : $v;
            }
        }
        $userData['profile_upd'] = '1';

        // Same status and type rules as the website.
        unset($userData['broker_investor']);
        $newType = \App\Models\UserModel::profileTypeChange($user['broker_investor'] ?? null, $this->input('broker_investor'));
        if ($newType !== null) {
            $userData['broker_investor'] = $newType;
        }
        $fee       = (new \App\Models\SettingModel())->getSetting('broker_registration_fee');
        $regIsFree = ($user['broker_investor'] ?? '') === 'Broker' && is_numeric($fee) && (int) $fee === 0;
        $newStatus = \App\Models\UserModel::statusAfterProfileSave((int) $user['verified'], $regIsFree);
        if ($newStatus !== null) {
            $userData['verified'] = (string) $newStatus;
        }

        try {
            $updated = $this->users->update($userId, $userData);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'API profile update failed: ' . $e->getMessage()); return $this->fail('Could not update profile. Please try again.', 500, null, 'update_failed'); }
            return $this->fail($dup, 409, null, 'duplicate');
        }
        if (!$updated) {
            return $this->fail('Could not update profile. Please try again.', 500, null, 'update_failed');
        }
        // Keep the user's referral short URL present.
        $this->resolveShortCode('register?ref=' . urlencode($user['ref_code']));
        $this->activity->logActivity('API profile updated', 'api-profile', $userId, $userId);

        $fresh = $this->users->find($userId);
        return $this->ok(['profile' => $this->profilePayload($fresh)], 'Profile updated.');
    }

    // ── POST api/v1/profile/upload ───────────────────────────────────────────
    // multipart/form-data: type=<photo|aadhar_front|aadhar_back|pan>, file=<image>
    public function upload()
    {
        $auth = $this->currentUser();
        if (!$auth) {
            return $this->fail('Not authenticated.', 401, null, 'unauthenticated');
        }
        $userId = (int) $auth['id'];

        $type = (string) ($this->request->getPost('type') ?? '');
        if (!isset(self::UPLOAD_MAP[$type])) {
            return $this->validationError(['type' => 'type must be one of: ' . implode(', ', array_keys(self::UPLOAD_MAP))]);
        }

        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->validationError(['file' => 'A valid image file is required.']);
        }
        // The same rules the web upload applies. They were separate lists, so
        // the app accepted a 4 MB scan the site refused and refused a .webp the
        // site now takes -- a member switching between them would get different
        // answers for the same file.
        if (!in_array(strtolower($file->getExtension()), \App\Services\KycService::DOC_EXTENSIONS, true)) {
            return $this->validationError(['file' => 'Upload an image or a PDF.']);
        }
        if ($file->getSize() > \App\Services\KycService::DOC_MAX_BYTES) {
            return $this->validationError(['file' => sprintf(
                'The file must be %s or smaller — yours is %s.',
                \App\Services\KycService::docMaxLabel(),
                number_format($file->getSize() / 1024, 0) . ' KB'
            )]);
        }

        // Absolute destination and a root-relative stored path, matching the
        // web uploads. The old relative 'public/uploads/' resolved against the
        // working directory -- which CodeIgniter sets to FCPATH, itself
        // public/ -- so files landed in public/public/uploads/ under a path no
        // URL could reach, and the upload appeared to succeed regardless.
        helper('upload');
        $column = self::UPLOAD_MAP[$type];

        try {
            // Identity documents go outside the document root and are served
            // only through SecureFileController; the photo stays public.
            $stored = $column === 'picture'
                ? stored_upload_path($this->movePublic($file))
                : store_private_upload($file);
        } catch (\Throwable $e) {
            log_message('error', 'API profile upload move failed: ' . $e->getMessage());
            return $this->fail('Could not store the uploaded file.', 500, null, 'upload_failed');
        }

        $this->users->update($userId, [$column => $stored]);
        $this->activity->logActivity('API uploaded ' . $type, 'api-profile', $userId, $userId);

        return $this->ok([
            'type'  => $type,
            'field' => $column,
            'path'  => $stored,
            'url'   => $this->publicUrl($stored),
        ], 'Document uploaded.');
    }

    /** Moves a public image into public/uploads and returns its filename. */
    private function movePublic(\CodeIgniter\HTTP\Files\UploadedFile $file): string
    {
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $newName);

        return $newName;
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    /** Client-facing profile fields (no secrets). */
    private function profilePayload(array $u): array
    {
        // Identity documents are served through SecureFileController, which
        // checks ownership; only the profile photo is a plain public URL. The
        // app authenticates with a session cookie or bearer token, so these
        // URLs work for the owner and nobody else.
        helper('upload');
        $uid    = (int) $u['id'];
        $images = [
            'picture'      => $this->publicUrl($u['picture'] ?? null),
            'aadharfimage' => secure_doc_url($u['aadharfimage'] ?? null, $uid, 'aadhar-front'),
            'aadharbimage' => secure_doc_url($u['aadharbimage'] ?? null, $uid, 'aadhar-back'),
            'panimage'     => secure_doc_url($u['panimage'] ?? null, $uid, 'pan'),
        ];

        return [
            'id'               => (int) $u['id'],
            'first_name'       => $u['first_name'] ?? null,
            'last_name'        => $u['last_name'] ?? null,
            'email'            => $u['email'] ?? null,
            'mobile'           => $u['mobile'] ?? null,
            'date_birth'       => $u['date_birth'] ?? null,
            'address'          => $u['address'] ?? null,
            'city'             => $u['city'] ?? null,
            'state'            => $u['state'] ?? null,
            'country'          => $u['country'] ?? null,
            'pincode'          => $u['pincode'] ?? null,
            'aadhar'           => $u['aadhar'] ?? null,
            'pancard'          => $u['pancard'] ?? null,
            'broker_investor'  => $u['broker_investor'] ?? null,
            'is_gst_registered' => (int) ($u['is_gst_registered'] ?? 0),
            'verified'         => isset($u['verified']) ? (int) $u['verified'] : null,
            'profile_upd'      => $u['profile_upd'] ?? null,
            'rank_id'          => isset($u['rank_id']) ? (int) $u['rank_id'] : null,
            'ref_code'         => $u['ref_code'] ?? null,
            'sponsor_id'       => $u['sponsor_id'] ?? null,
            'images'           => $images,
        ];
    }

    /** Turn a stored path into a public URL, passing through already-absolute URLs. */
    private function publicUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path; // already an absolute URL (e.g. a placeholder)
        }
        return base_url($path);
    }

    /** Resolve (creating if absent) the auto short code for a long URL. */
    private function resolveShortCode(string $longUrl): ?string
    {
        try {
            $existing = $this->shortUrls->where('long_url', $longUrl)->first();
            if ($existing) {
                return is_object($existing) ? ($existing->short_code ?? null) : ($existing['short_code'] ?? null);
            }
            $code = $this->shortUrls->generateUniqueShortCode();
            $this->shortUrls->insert(['long_url' => $longUrl, 'short_code' => $code, 'hits' => 0]);
            return $code;
        } catch (\Throwable $e) {
            log_message('warning', 'API resolveShortCode failed: ' . $e->getMessage());
            return null;
        }
    }
}
