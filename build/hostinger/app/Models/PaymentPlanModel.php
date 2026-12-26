<?php // app/Models/PaymentPlanModel.php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for the 'payment_plans' catalogue table.
 *
 * PHASE 3a/4 of PAYMENT_PLANS_DESIGN.md. A row is one version of one plan on
 * one project. Editing money never updates a row in place -- see supersede().
 */
class PaymentPlanModel extends Model
{
    protected $table      = 'payment_plans';
    protected $primaryKey = 'id';

    /** What a plan row applies to: plots (every plan that existed before houses) or built houses. */
    public const KIND_PLOT    = 'plot';
    public const KIND_HOUSING = 'housing';
    /** Rental units: plots / houses sold as Commercial Buildings (plot_kind 'shop'); same plan shapes as houses. */
    public const KIND_RENTAL  = 'rental';
    /** Shop plots (plot_kind 'shop', land without a building): the project's Shop plans when it has any, else the plot plans. */
    public const KIND_SHOP    = 'shop';

    public const SECTIONS = ['plot' => 'Plots', 'housing' => 'Houses', 'shop' => 'Shops'];

    public static function sectionsOf(array $row): array
    {
        $terms = json_decode((string) ($row['terms'] ?? ''), true) ?: [];
        return isset($terms['sections']) && is_array($terms['sections'])
            ? array_values(array_intersect(array_keys(self::SECTIONS), $terms['sections']))
            : [$row['kind'] ?? self::KIND_PLOT];
    }

    public static function offeredInSection(array $row, string $section): bool
    {
        $terms = json_decode((string) ($row['terms'] ?? ''), true) ?: [];
        return (int) ($row['is_active'] ?? 0) === 1
            && in_array($section, self::sectionsOf($row), true)
            && !in_array($section, $terms['disabled_sections'] ?? [], true);
    }

    public static function withSectionAvailability(array $row, array $terms, string $section, bool $offered): array
    {
        $disabled = (int) ($row['is_active'] ?? 1) === 0
            ? self::sectionsOf($row) : ($terms['disabled_sections'] ?? []);
        $disabled = array_values(array_diff($disabled, [$section]));
        if (!$offered) $disabled[] = $section;
        $terms['disabled_sections'] = array_values(array_unique($disabled));
        return $terms;
    }

    /** Explicitly shared plans take precedence over the section's original default with the same code. */
    public static function forSection(array $rows, string $kind): array
    {
        $selected = [];
        foreach ($rows as $row) {
            if (!in_array($kind, self::sectionsOf($row), true)) continue;
            $old = $selected[$row['code']] ?? null;
            $explicit = array_key_exists('sections', json_decode((string) $row['terms'], true) ?: []);
            $oldExplicit = $old && array_key_exists('sections', json_decode((string) $old['terms'], true) ?: []);
            if (!$old || ($explicit && !$oldExplicit)) $selected[$row['code']] = $row;
        }
        return array_values($selected);
    }

    public function currentForSection(int $projectId, string $kind): array
    {
        return self::forSection($this->where('project_id', $projectId)->where('superseded_by', null)
            ->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->findAll(), $kind);
    }

    /** Kinds that work like houses (Full Payment + Milestone over the construction stages). */
    public static function isHouseKind(string $kind): bool
    {
        return $kind === self::KIND_HOUSING || $kind === self::KIND_RENTAL;
    }

    protected $allowedFields = [
        'project_id',
        'code',
        'kind',
        'version',
        'label',
        'subtitle',
        'terms',
        'eligibility',
        'display_order',
        'is_active',
        'superseded_by',
        'created_by',
    ];

    protected $useTimestamps = true;

    /**
     * Give a project the standard plan catalogue if it has none of a given plan.
     *
     * Same rows as app/Database/plan_catalogue_seed.sql (transcribed from
     * PlanTermsService), so no price or term changes. Idempotent per
     * (project, code): existing plans are never touched. Lets a new project
     * (or one the SQL was never run for) start with editable plans instead of
     * an empty admin screen.
     *
     * @return int number of plans created
     */
    public function seedDefaultsForProject(int $projectId): int
    {
        if ($projectId <= 0) {
            return 0;
        }

        $svc     = new \App\Services\PlanTermsService();
        $created = 0;
        $order   = 0;

        foreach (['full', 'part', 'emi', '90day'] as $code) {
            $displayOrder = $order++;
            $exists = $this->where('project_id', $projectId)->where('code', $code)->where('kind', self::KIND_PLOT)->countAllResults() > 0;
            if ($exists) {
                continue;
            }
            $terms = $svc->terms($code);
            if ($terms === null) {
                continue;
            }
            // Eligibility lives in its own column, not inside the terms JSON.
            $eligibility = $terms['eligibility'] ?? ['min_qty' => 1, 'max_qty' => null];
            unset($terms['eligibility']);

            $this->insert([
                'project_id'    => $projectId,
                'code'          => $code,
                'kind'          => self::KIND_PLOT,
                'version'       => 1,
                'label'         => $terms['label'] ?? $code,
                'subtitle'      => null,
                'terms'         => json_encode($terms),
                'eligibility'   => json_encode($eligibility),
                'display_order' => $displayOrder,
                'is_active'     => 1,
                'superseded_by' => null,
                'created_by'    => null,
            ]);
            $created++;
        }

        return $created;
    }

    /**
     * Give a project its two house plans if it has none: Full Payment (the member chooses today's amount,
     * at least the minimum) and the Milestone plan (a booking amount today, the rest over the construction
     * stages). Same terms the purchase page used for houses before these were editable, so nothing changes
     * until an admin edits them. A booking amount of 0 means "stage 1's own share", as before.
     *
     * @return int number of plans created
     */
    public function seedHousingDefaultsForProject(int $projectId, string $kind = self::KIND_HOUSING): int
    {
        if ($projectId <= 0) {
            return 0;
        }

        $defaults = ['full' => self::standardTerms($kind, 'full'), 'milestone' => self::standardTerms($kind, 'milestone')];
        $created  = 0;
        $order   = 0;

        foreach ($defaults as $code => $terms) {
            $displayOrder = $order++;
            if ($terms === null || $this->where('project_id', $projectId)->where('code', $code)->where('kind', $kind)->countAllResults() > 0) {
                continue;
            }
            $eligibility = $terms['eligibility'] ?? ['min_qty' => 1, 'max_qty' => null];
            unset($terms['eligibility']);

            $this->insert([
                'project_id'    => $projectId,
                'code'          => $code,
                'kind'          => $kind,
                'version'       => 1,
                'label'         => $terms['label'] ?? $code,
                'subtitle'      => null,
                'terms'         => json_encode($terms),
                'eligibility'   => json_encode($eligibility),
                'display_order' => $displayOrder,
                'is_active'     => 1,
                'superseded_by' => null,
                'created_by'    => null,
            ]);
            $created++;
        }

        return $created;
    }

    /**
     * Give a plot project's Staged Plan its booking-amount row (0 = stage 1's own share, as before), so the
     * admin can set what is paid online at checkout. Only for projects whose plot stages are switched on.
     */
    public function seedPlotStagedForProject(int $projectId, bool $active = true): bool
    {
        if ($projectId <= 0 || $this->where('project_id', $projectId)->where('code', 'milestone')->where('kind', self::KIND_PLOT)->countAllResults() > 0) {
            return false;
        }
        $terms = ['down_payment' => ['type' => 'fixed', 'amount' => 0]] + (array) (new \App\Services\PlanTermsService())->terms('milestone');
        unset($terms['eligibility']);
        $terms['label'] = 'Staged Plan';

        return (bool) $this->insert([
            'project_id'    => $projectId,
            'code'          => 'milestone',
            'kind'          => self::KIND_PLOT,
            'version'       => 1,
            'label'         => 'Staged Plan',
            'subtitle'      => null,
            'terms'         => json_encode($terms),
            'eligibility'   => json_encode(['min_qty' => 1, 'max_qty' => null]),
            'display_order' => 99,
            'is_active'     => $active ? 1 : 0,
            'superseded_by' => null,
            'created_by'    => null,
        ]);
    }

    /** The standard plans every project starts with, per kind (the Staged Plan for plots has its own switch). */
    public const STANDARD = [
        self::KIND_PLOT    => ['full', 'part', 'emi', '90day'],
        self::KIND_HOUSING => ['full', 'milestone'],
        self::KIND_RENTAL  => ['full', 'milestone'],
        self::KIND_SHOP    => ['full', 'part', 'emi', '90day'],
    ];

    /**
     * Every plan a project can offer: the standard plans plus each custom plan ("Add a plan") any
     * project has, so a plan made once can be reused on other projects (Payment Plans > Reuse a plan).
     * A custom plan's template is its most recent current version anywhere.
     *
     * @return list<array{code:string,label:string,subtitle:?string,standard:bool,template_id:?int}>
     */
    public function catalogue(string $kind): array
    {
        $svc = new \App\Services\PlanTermsService();
        $out = [];
        foreach (self::STANDARD[$kind] ?? [] as $code) {
            $label = self::isHouseKind($kind) && $code === 'milestone' ? 'Milestone Plan' : (string) ($svc->terms($code)['label'] ?? $code);
            $out[$code] = ['code' => $code, 'label' => $label, 'subtitle' => null, 'standard' => true, 'template_id' => null];
        }
        $rows = $this->where('kind', $kind)->where('superseded_by', null)
            ->whereNotIn('code', array_merge(self::STANDARD[$kind] ?? [], ['milestone']))
            ->orderBy('id', 'DESC')->findAll();
        foreach ($rows as $r) {
            $out[$r['code']] ??= ['code' => $r['code'], 'label' => (string) $r['label'], 'subtitle' => $r['subtitle'], 'standard' => false, 'template_id' => (int) $r['id']];
        }

        return array_values($out);
    }

    /**
     * Give a project a custom plan another project has (Payment Plans > "Reuse a plan"): a copy of the
     * plan's most recent current version, as this project's own version 1, switched on. From then on
     * each project edits its own copy. Returns false when the project already has the plan or no
     * project has it.
     */
    /** A standard plan's starting terms (the ones the seeders use), or null for a code that is not standard. */
    /** Most plans one project may offer per kind (Plots / Houses / Rental), counting switched-off ones. */
    public const MAX_PLANS = 6;

    /** How many plans (current versions, offered or not) a project has for one kind. */
    public function countCurrent(int $projectId, string $kind): int
    {
        return count($this->currentForSection($projectId, $kind));
    }

    public static function standardTerms(string $kind, string $code): ?array
    {
        $terms = (new \App\Services\PlanTermsService())->terms($code);
        if ($terms !== null && $code === 'milestone' && self::isHouseKind($kind)) {
            $terms = ['down_payment' => ['type' => 'fixed', 'amount' => 0]] + $terms;   // 0 = stage 1's own share
        }

        return $terms;
    }

    /**
     * Standard plans this project has deleted (or never had) for one kind, which "Add a plan" can bring back.
     * The plots' Staged Plan is left out: it is switched on and off by its stages.
     *
     * @return list<string>
     */
    public function missingStandard(int $projectId, string $kind): array
    {
        return array_values(array_filter(self::STANDARD[$kind] ?? [], fn ($code) => $this->currentVersion($projectId, $code, $kind) === null));
    }

    /** The version number a new row for this plan takes (deleted rows keep theirs, so a re-added plan does not clash). */
    public function nextVersion(int $projectId, string $kind, string $code): int
    {
        $row = $this->where('project_id', $projectId)->where('kind', $kind)->where('code', $code)->selectMax('version')->first();

        return (int) ($row['version'] ?? 0) + 1;
    }

    /**
     * Delete a plan: it is no longer offered or listed. The rows stay (superseded by themselves) so payments made
     * under it keep their history and the standard set is not seeded back.
     */
    public function retire(array $row): void
    {
        $this->update((int) $row['id'], ['superseded_by' => (int) $row['id'], 'is_active' => 0]);
    }

    public function copyPlan(int $projectId, string $kind, string $code): bool
    {
        $item = array_column($this->catalogue($kind), null, 'code')[$code] ?? null;
        if ($projectId <= 0 || !$item || $item['template_id'] === null || $this->currentVersion($projectId, $code, $kind) !== null) {
            return false;
        }
        $tpl = $this->find($item['template_id']);
        if (!$tpl) {
            return false;
        }

        $terms = $this->termsOf($tpl) ?: [];
        unset($terms['sections']); // Reusing a template starts in the destination section only.

        return (bool) $this->insert([
            'project_id' => $projectId, 'code' => $code, 'kind' => $kind, 'version' => $this->nextVersion($projectId, $kind, $code),
            'label' => $tpl['label'], 'subtitle' => $tpl['subtitle'], 'terms' => json_encode($terms), 'eligibility' => $tpl['eligibility'],
            'display_order' => $tpl['display_order'], 'is_active' => 1, 'superseded_by' => null, 'created_by' => session()->get('user_id') ?: null,
        ]);
    }

    /**
     * The plans a project currently offers for one kind of purchase: active, current versions only,
     * in display order.
     *
     * @return array<int, array<string, mixed>>
     */
    public function activeForProject(int $projectId, string $kind = self::KIND_PLOT): array
    {
        return array_values(array_filter($this->currentForSection($projectId, $kind), static fn ($row) => self::offeredInSection($row, $kind)));
    }

    /**
     * The current (non-superseded) row for one project + code, active or not.
     * Used by the admin screen, which must find a disabled plan too.
     *
     * @return array<string, mixed>|null
     */
    public function currentVersion(int $projectId, string $code, string $kind = self::KIND_PLOT): ?array
    {
        foreach ($this->currentForSection($projectId, $kind) as $row) {
            if ($row['code'] === $code) return $row;
        }
        return null;
    }

    /**
     * Decode a row's frozen terms into the shape PlanScheduleEngine expects.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>|null
     */
    public function termsOf(array $row): ?array
    {
        $decoded = json_decode((string) ($row['terms'] ?? ''), true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Whether a quantity falls within a plan's eligibility band.
     *
     * A row with no eligibility, or unreadable JSON, admits everything --
     * eligibility narrows who a plan is offered to, it does not gate by
     * default.
     *
     * @param array<string, mixed> $row
     */
    public function admitsQuantity(array $row, int $qty): bool
    {
        $eligibility = json_decode((string) ($row['eligibility'] ?? ''), true);
        if (! is_array($eligibility)) {
            return true;
        }

        $min = (int) ($eligibility['min_qty'] ?? 0);
        $max = $eligibility['max_qty'] ?? null;

        if ($qty < $min) {
            return false;
        }

        return $max === null || $qty <= (int) $max;
    }

    /**
     * Create a new version of a plan and point the old row at it.
     *
     * MONEY CHANGES SUPERSEDE. The old row is left exactly as it was --
     * anything that referenced it (a purchase's frozen terms) stays readable
     * as history -- and the new row starts one version higher, current, and
     * offered under the same project + code.
     *
     * @param array<string, mixed> $overrides fields to change on the new version
     * @return int|null the new row's id, or null if the old row does not exist
     */
    public function supersede(int $planId, array $overrides, ?int $createdBy = null): ?int
    {
        $old = $this->find($planId);
        if ($old === null) {
            return null;
        }

        $new = array_merge($old, $overrides, [
            'version'       => (int) $old['version'] + 1,
            'superseded_by' => null,
            'created_by'    => $createdBy ?? $old['created_by'] ?? null,
        ]);
        unset($new['id'], $new['created_at'], $new['updated_at']);

        $db = $this->db;
        $db->transStart();

        $newId = $this->insert($new);

        if ($newId) {
            $this->update($planId, ['superseded_by' => $newId]);
        }

        $db->transComplete();

        if (! $db->transStatus() || ! $newId) {
            return null;
        }

        return (int) $newId;
    }
}
