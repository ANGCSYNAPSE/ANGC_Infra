<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * RoiCodeModel
 *
 * Manages RoI (Return on Investment) discount codes.
 * Each code stores a percentage (e.g. 18 or 24) that is applied as a
 * discount on the gross purchase amount. TDS is then recalculated on
 * the discounted amount, not the original gross.
 *
 * Table: roi_codes
 */
class RoiCodeModel extends Model
{
    protected $table         = 'roi_codes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'code',
        // Required — Discount codes are project-specific (see projectBlockReason).
        'project_id',
        'roi_percent',
        'multiplier_part',
        'multiplier_90day',
        'multiplier_emi',
        'is_active',
        'expires_at',
        'usage_limit',
        'times_used',
        'min_units',
        'description',
        'created_at',
        'updated_at',
    ];

    // Timestamps — disabled to avoid "Unknown column 'created_at'" errors
    // if the migration hasn't been run yet. created_at is set manually on insert.
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'code'              => 'required|alpha_numeric_punct|max_length[30]|is_unique[roi_codes.code,id,{id}]',
        'roi_percent'       => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
        // Per-plan multipliers: floats between 0 and 1 (inclusive). 1.0 = full
        // headline %; 0.0 = no discount on that plan. Validation rules below
        // are tolerant: blank → falls back to default in the controller.
        'multiplier_part'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
        'multiplier_90day'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
        'multiplier_emi'    => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
        'is_active'         => 'required|in_list[0,1]',
        'usage_limit'       => 'permit_empty|is_natural',
        'min_units'         => 'permit_empty|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'code' => [
            'is_unique' => 'This Discount Code already exists.',
        ],
        'roi_percent' => [
            'greater_than'       => 'RoI percent must be greater than 0.',
            'less_than_equal_to' => 'RoI percent cannot exceed 100.',
        ],
        'multiplier_part' => [
            'less_than_equal_to'    => 'Part Pay multiplier must be 1.0 or lower.',
            'greater_than_equal_to' => 'Part Pay multiplier cannot be negative.',
        ],
        'multiplier_90day' => [
            'less_than_equal_to'    => '90-Day multiplier must be 1.0 or lower.',
            'greater_than_equal_to' => '90-Day multiplier cannot be negative.',
        ],
        'multiplier_emi' => [
            'less_than_equal_to'    => 'Instl. multiplier must be 1.0 or lower.',
            'greater_than_equal_to' => 'Instl. multiplier cannot be negative.',
        ],
    ];

    protected $skipValidation = false;

    // --------------------------------------------------------------------
    // Helpers
    // --------------------------------------------------------------------

    /**
     * Find a code that is currently valid (active, not expired, within usage limit).
     *
     * @param  string $code  The raw code string (will be uppercased).
     * @return array|null    The roi_codes row, or null if not found / invalid.
     */
    public function findValid(string $code): ?array
    {
        $row = $this->where('code', strtoupper(trim($code)))->first();

        if (!$row) {
            return null;
        }

        if (!$row['is_active']) {
            return null;
        }

        if (!empty($row['expires_at'])) {
            $expires = \CodeIgniter\I18n\Time::parse($row['expires_at']);
            if ($expires->isBefore(\CodeIgniter\I18n\Time::now())) {
                return null;
            }
        }

        if ($row['usage_limit'] > 0 && $row['times_used'] >= $row['usage_limit']) {
            return null;
        }

        return $row;
    }

    /**
     * Why this code cannot be applied to a purchase in the given project,
     * or NULL when it can.
     *
     * Discount codes are PROJECT-SPECIFIC by rule: a code belongs to exactly one
     * project and may only be redeemed against a purchase in that project.
     * There is no "any project" state — `roi_codes.project_id` is NOT NULL.
     * (Credit notes are the opposite: deliberately project-independent, so
     * they have no equivalent gate.)
     *
     * Every redemption path routes through here rather than comparing ids
     * inline, so the rule cannot drift between the web checkout, the server-
     * side recompute, the mobile validator and the gateway service.
     *
     * @param array    $roi        a roi_codes row
     * @param int|null $projectId  the project the purchase is for
     */
    public static function projectBlockReason(array $roi, ?int $projectId): ?string
    {
        $codeProject = isset($roi['project_id']) ? (int) $roi['project_id'] : 0;

        // A code with no project predates the project-specific rule. Refuse it
        // rather than letting it apply everywhere — the safe reading of a
        // missing restriction on a code that is defined as restricted.
        if ($codeProject <= 0) {
            return 'This Discount code is not linked to a project and cannot be applied.';
        }

        if ($projectId === null || $projectId <= 0) {
            return 'Choose a project before applying a discount code.';
        }

        if ($codeProject !== (int) $projectId) {
            $name = (new \App\Models\ProjectModel())->find($codeProject)['project_name'] ?? null;

            return $name !== null
                ? 'This Discount code applies to ' . $name . ' only.'
                : 'This Discount code applies to a different project.';
        }

        return null;
    }

    /**
     * Why this code cannot be used on this purchase, or null. The one rule every checkout applies; the page's
     * preview can be skipped by posting directly.
     */
    public static function refusal(array $roi, int $projectId, int $units, bool $isRegistration = false): ?string
    {
        if (($why = self::projectBlockReason($roi, $projectId ?: null)) !== null) {
            return $why;
        }
        if (empty($roi['is_active'])) {
            return 'This Discount Code is currently inactive.';
        }
        if (! empty($roi['expires_at']) && strtotime((string) $roi['expires_at']) < time()) {
            return 'This Discount Code has expired.';
        }
        if ((int) ($roi['usage_limit'] ?? 0) > 0 && (int) ($roi['times_used'] ?? 0) >= (int) $roi['usage_limit']) {
            return 'This Discount Code has reached its maximum usage limit.';
        }
        $minUnits = (int) ($roi['min_units'] ?? 5);
        if (! $isRegistration && $units < $minUnits) {
            return 'This Discount Code requires a minimum purchase of ' . $minUnits . ' unit(s).';
        }

        return null;
    }

    /**
     * Atomically increment the times_used counter for a code.
     * Call this after a payment is confirmed (not just previewed).
     *
     * @param  string $code
     * @return bool
     */
    public function incrementUsage(string $code): bool
    {
        $code = strtoupper(trim($code));
        $row  = $this->where('code', $code)->first();

        if (!$row) {
            return false;
        }

        $limit = (int) $row['usage_limit'];
        $used  = (int) $row['times_used'];

        // Idempotency guard, mirroring CouponModel::incrementUsage(). Both
        // gateway success handlers (gatewayCallback + gatewayWebhook) can fire
        // for one payment, and without this a race pushed times_used PAST the
        // limit — measured at 3 against a limit of 2.
        if ($limit > 0 && $used >= $limit) {
            return true;
        }

        $update = ['times_used' => $used + 1];

        // Retire the code once it is spent, so it stops appearing usable.
        if ($limit > 0 && ($used + 1) >= $limit) {
            $update['is_active'] = 0;
        }

        return (bool) $this->update($row['id'], $update);
    }

    /**
     * Returns all active codes as a simple key => percent map.
     * Useful for admin dashboards.
     *
     * @return array  ['CODE18' => 18.0, 'CODE24' => 24.0, ...]
     */
    public function getActiveMap(): array
    {
        $rows = $this->where('is_active', 1)->findAll();
        $map  = [];
        foreach ($rows as $row) {
            $map[$row['code']] = (float) $row['roi_percent'];
        }
        return $map;
    }

    // --------------------------------------------------------------------
    // Per-plan multiplier helpers
    // --------------------------------------------------------------------

    /**
     * Default multipliers when a code row has NULL / missing values.
     * Part Pay & 90-Day get the full headline %; Company Instl. gets ~2/3.
     */
    public const DEFAULT_MULTIPLIERS = [
        'part'  => 1.0000,
        '90day' => 1.0000,
        'emi'   => 0.6667,
    ];

    /**
     * Normalise a raw multiplier value: blank/invalid → plan default,
     * otherwise clamp into the [0, 1] range.
     *
     * @param  mixed  $raw   Raw value from POST or DB (may be '', null, '0.8')
     * @param  string $plan  'part' | '90day' | 'emi'
     * @return float
     */
    public static function normaliseMultiplier($raw, string $plan): float
    {
        $default = self::DEFAULT_MULTIPLIERS[$plan] ?? 1.0000;
        if ($raw === null || $raw === '' || !is_numeric($raw)) {
            return $default;
        }
        $val = (float) $raw;
        if ($val < 0) return 0.0;
        if ($val > 1) return 1.0;
        return $val;
    }

    /**
     * Given a roi_codes row (array), return the three per-plan multipliers,
     * substituting defaults for any NULL / missing column.
     *
     * @param  array $row
     * @return array  ['part' => float, '90day' => float, 'emi' => float]
     */
    public static function multipliersFromRow(array $row): array
    {
        return [
            'part'  => self::normaliseMultiplier($row['multiplier_part']  ?? null, 'part'),
            '90day' => self::normaliseMultiplier($row['multiplier_90day'] ?? null, '90day'),
            'emi'   => self::normaliseMultiplier($row['multiplier_emi']   ?? null, 'emi'),
        ];
    }

    /**
     * Effective discount percentage for a given plan.
     *   effective % = roi_percent × multiplier_plan
     *
     * @param  array  $row   roi_codes row
     * @param  string $plan  'part' | '90day' | 'emi'
     * @return float         e.g. 12.0006 for an 18% code on EMI (0.6667 mult)
     */
    public static function effectivePercentForPlan(array $row, string $plan): float
    {
        $base  = (float) ($row['roi_percent'] ?? 0);
        $mults = self::multipliersFromRow($row);
        $mult  = $mults[$plan] ?? 1.0;
        return $base * $mult;
    }
}