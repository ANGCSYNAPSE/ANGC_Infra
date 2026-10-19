<?php namespace App\Services;

use App\Models\SettingModel;

/**
 * Resolves a setting for a specific project, falling back to the company value.
 *
 * Every setting used to be a single global row, so one number had to serve
 * projects with nothing in common. The clearest damage was
 * `refund_admin_cost_per_unit` = 10000: 9.1% of a HYBRID FARMIN unit (base
 * 1,10,000) but 66.7% of a Nova Grid plot (base 15,000) — a refund on a plot
 * confiscated roughly half its value. Nobody chose that; the setting had
 * nowhere else to live.
 *
 * Resolution order:
 *
 *     project_settings[projectId][key]   the project's own override
 *  -> settings[key]                      the company value
 *  -> $default                           caller's last resort
 *
 * A project with no override behaves exactly as it did before this class
 * existed, so introducing it changes nothing until someone sets an override.
 *
 * Scope is not policy: only the keys in PER_PROJECT_KEYS may be overridden.
 * Anything else — statutory rates, the company account, feature flags — stays
 * company-wide by construction rather than by convention, so a stray row in
 * `project_settings` cannot quietly fork a rate that must not vary.
 */
class ProjectSettingService
{
    /**
     * Keys a project may override. Decided by the product owner on 2026-08-03.
     *
     * Deliberately NOT here:
     *   broker_registration_fee        registration is project-independent
     *                                  (project_id = 0) — a broker registers
     *                                  with the company, then buys into a project
     *   refund_document_upload_days    company policy, owner's call
     *   tds_* / gst_* / *_section      statutory; belong to the entity
     *   company_account_user_id        there is one company account
     */
    public const PER_PROJECT_KEYS = [
        // A rupee AMOUNT, not a rate — the owner's explicit decision. It must
        // therefore be set per project or it is wrong for all but one of them.
        'refund_admin_cost_per_unit',
        // Typed deliberately below the project's rank ceiling, NOT derived from
        // the ladder. Keeping it typed is what lets a cap sit below the top band
        // on purpose rather than tracking it by accident.
        'commission_refundable_cap_percent',
        // Dues block a further purchase in THEIR OWN project only. See
        // PaymentModel::getUserPendingPurchase(..., $projectId).
        'purchase_with_pending_payment',
        // How the purchase page draws this project's plan panels: the four
        // hand-written ones, or built from the plan's terms. Per project
        // BECAUSE it is a migration control -- one project moves to the new
        // renderer and is compared against the rest before the old panels are
        // deleted. It changes presentation only; no rate or amount depends on
        // it. See PHASE 3b in PAYMENT_PLANS_DESIGN.md.
        'plans_generic_renderer',
    ];

    protected SettingModel $settings;
    protected $db;

    /** Per-request memo: [projectId][key] => value|null. */
    protected array $cache = [];

    public function __construct()
    {
        $this->settings = new SettingModel();
        $this->db       = \Config\Database::connect();
    }

    /** True if this key is allowed to differ between projects. */
    public static function isPerProject(string $key): bool
    {
        return in_array($key, self::PER_PROJECT_KEYS, true);
    }

    /**
     * The effective value of $key for $projectId.
     *
     * $projectId <= 0 (broker registration, and any company-level context)
     * resolves straight to the company value — there is no project to override
     * with, and guessing one would be the bug this class exists to remove.
     */
    public function get(string $key, ?int $projectId = null, ?string $default = null): ?string
    {
        $override = $this->override($key, $projectId);
        if ($override !== null) {
            return $override;
        }
        return $this->settings->getSetting($key) ?? $default;
    }

    /** Convenience: effective value as a float. */
    public function getFloat(string $key, ?int $projectId = null, float $default = 0.0): float
    {
        $v = $this->get($key, $projectId);
        return $v === null || $v === '' ? $default : (float) $v;
    }

    /** Convenience: effective value as a bool ('1'/'true'/'yes' are true). */
    public function getBool(string $key, ?int $projectId = null, bool $default = false): bool
    {
        $v = $this->get($key, $projectId);
        if ($v === null || $v === '') {
            return $default;
        }
        return in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * The project's own value, or NULL when it inherits.
     *
     * The UI needs to tell "overridden to the same number" apart from
     * "inherited", so this deliberately does not fall back.
     */
    public function override(string $key, ?int $projectId): ?string
    {
        $projectId = (int) $projectId;
        if ($projectId <= 0 || !self::isPerProject($key)) {
            return null;
        }

        if (array_key_exists($projectId, $this->cache)
            && array_key_exists($key, $this->cache[$projectId])) {
            return $this->cache[$projectId][$key];
        }

        $row = $this->db->table('project_settings')
            ->select('value')
            ->where('project_id', $projectId)
            ->where('key', $key)
            ->get()->getRowArray();

        $val = $row['value'] ?? null;
        $this->cache[$projectId][$key] = $val;
        return $val;
    }

    /** True when this project is running on the company value for this key. */
    public function inherits(string $key, ?int $projectId): bool
    {
        return $this->override($key, $projectId) === null;
    }

    /**
     * Set (or replace) a project's override.
     *
     * Rejects keys that are not per-project rather than writing a row that
     * would never be read — a silent no-op in a settings screen is worse than
     * an error, because the admin walks away believing the change took.
     */
    public function setOverride(string $key, int $projectId, string $value): bool
    {
        if (!self::isPerProject($key)) {
            throw new \InvalidArgumentException(
                "'{$key}' is a company-wide setting and cannot be set per project."
            );
        }
        if ($projectId <= 0) {
            throw new \InvalidArgumentException('A project id is required to set an override.');
        }

        unset($this->cache[$projectId][$key]);

        $existing = $this->db->table('project_settings')
            ->where('project_id', $projectId)->where('key', $key)
            ->get()->getRowArray();

        if ($existing) {
            return $this->db->table('project_settings')
                ->where('id', $existing['id'])
                ->update(['value' => $value]);
        }

        return $this->db->table('project_settings')->insert([
            'project_id' => $projectId,
            'key'        => $key,
            'value'      => $value,
        ]);
    }

    /** Drop a project's override so it inherits the company value again. */
    public function clearOverride(string $key, int $projectId): bool
    {
        unset($this->cache[$projectId][$key]);
        return $this->db->table('project_settings')
            ->where('project_id', $projectId)->where('key', $key)
            ->delete();
    }

    /**
     * Names of the projects that override this key.
     *
     * Used when the company default is saved, to say plainly which projects the
     * change did NOT reach — otherwise a successful save reads as "applied
     * everywhere" when overriding projects silently ignored it.
     *
     * @return string[]
     */
    public function projectsOverriding(string $key): array
    {
        if (!self::isPerProject($key)) {
            return [];
        }

        $rows = $this->db->table('project_settings ps')
            ->select('p.project_name')
            ->join('projects p', 'p.id = ps.project_id', 'inner')
            ->where('ps.key', $key)
            ->orderBy('p.id', 'ASC')
            ->get()->getResultArray();

        return array_map(static fn($r) => (string) $r['project_name'], $rows);
    }

    /**
     * Every per-project key for one project, shaped for the settings screen:
     * effective value, whether it is inherited, and the company value behind it.
     */
    public function forProject(int $projectId): array
    {
        $out = [];
        foreach (self::PER_PROJECT_KEYS as $key) {
            $company  = $this->settings->getSetting($key);
            $override = $this->override($key, $projectId);
            $out[$key] = [
                'effective' => $override ?? $company,
                'company'   => $company,
                'override'  => $override,
                'inherited' => $override === null,
            ];
        }
        return $out;
    }
}
