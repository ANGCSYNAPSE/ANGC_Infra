<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\I18n\Time;

class ProjectPricingService
{
    protected $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Calculates tier-aware, step-boundary based promotional pricing for a project row.
     * * @param array $project Raw database row of the project
     * @return array Enriched project dataset with calculated pricing metrics
     */
    public function calculate(array $project, int $plotId = 0, int $plotSize = 0): array
    {
        $out = $this->calculateBase($project);
        // Price steps by area sold depend on the plot being bought (its size, or the chosen plot's).
        self::applySlabs($out, $this->db, $plotSize > 0 ? $plotSize : self::plotSize($this->db, $plotId));
        // Housing: the chosen house's own price (plot + building cost).
        \App\Models\ProjectPlotModel::applyHousePricing($out, $out, $plotId);
        \App\Models\ProjectPlotModel::applyShopPricing($out, $plotId);   // shop plots: the shop rate

        return $out;
    }

    /**
     * Pre-launch price for the first N plots only (project setting `prelaunch_plot_limit`): once N plots are booked
     * or sold, the project sells at its basic selling price (list_unit_price) with no inaugural discount. A checkout
     * hold does not count, so an abandoned payment never moves the price. Without the setting nothing changes.
     */
    public static function applyLaunchPrice(array &$out, BaseConnection $db): void
    {
        $projectId = (int) ($out['id'] ?? 0);
        $limit     = (int) self::setting($db, $projectId, 'prelaunch_plot_limit');
        if ($limit <= 0) {
            return;
        }
        $booked = $db->table('project_plots')->where('project_id', $projectId)->whereIn('status', ['booked', 'sold'])->countAllResults();
        $list   = (float) ($out['list_unit_price'] ?? 0);
        if (! self::launchPriceApplies($booked, $limit, $list, (float) ($out['unit_base_price'] ?? 0))) {
            return;
        }
        $out['unit_base_price']          = $list;
        $out['launch_discount_per_unit'] = 0;
        $out['current_value_raw']        = (int) round($list);
        $out['current_value']            = number_format((int) round($list), 0, '.', '');
        $out['price_promoted']           = false;
        $out['next_tier_price']          = null;
        $out['current_tier_label']       = 'Launch price';
    }

    public static function launchPriceApplies(int $bookedPlots, int $limit, float $listPrice, float $offeredPrice): bool
    {
        return $limit > 0 && $bookedPlots >= $limit && $listPrice > $offeredPrice;
    }

    /** One per-project setting, '' when unset. */
    public static function setting(BaseConnection $db, int $projectId, string $key): string
    {
        if ($projectId <= 0 || ! $db->tableExists('project_settings')) {
            return '';
        }
        $row = $db->table('project_settings')->select('value')->where('project_id', $projectId)->where('key', $key)->get()->getRowArray();

        return (string) ($row['value'] ?? '');
    }

    /**
     * Rate per sq. yd for a plot under the price steps by area sold. A step applies when the area sold so far
     * plus this plot goes ABOVE its threshold: with a step after 10,000, 9,900 sold + a 100 sq. yd plot (= 10,000)
     * keeps the old rate, 9,915 + 100 (= 10,015) gets the new one, for the whole plot. Steps add up.
     *
     * @param list<array{after_sqyd:float|string,change_per_sqyd:float|string}> $slabs
     */
    public static function slabRate(float $baseRate, array $slabs, float $soldBefore, float $plotSize): float
    {
        $soldAfter = $soldBefore + max($plotSize, 1.0);   // no plot chosen yet: the next sq. yd
        $rate = $baseRate;
        foreach ($slabs as $s) {
            if ($soldAfter > (float) $s['after_sqyd'] + 0.000001) {
                $rate += (float) $s['change_per_sqyd'];
            }
        }

        return round($rate, 2);
    }

    /** A project's price steps, lowest threshold first (none: an empty list). */
    public static function slabsFor(BaseConnection $db, int $projectId): array
    {
        if ($projectId <= 0 || !$db->tableExists('project_price_slabs')) {
            return [];
        }

        return $db->table('project_price_slabs')->where('project_id', $projectId)
            ->orderBy('after_sqyd', 'ASC')->get()->getResultArray();
    }

    /** Billable size (whole sq. yd) of a plot, 0 when none is given. */
    public static function plotSize(BaseConnection $db, int $plotId): int
    {
        if ($plotId <= 0) {
            return 0;
        }
        $row = $db->table('project_plots')->select('size_value')->where('id', $plotId)->get()->getRowArray();

        return $row ? \App\Models\ProjectPlotModel::billableUnits((float) $row['size_value']) : 0;
    }

    /**
     * Price steps by area sold on a priced project row (from either pricing engine): when the project has steps,
     * its rate per sq. yd is the offered price moved by every step this plot crosses. Sold area = approved +
     * awaiting verification (`effective_units_sold`, the count the engines already use) + the plots the plot
     * sheet marks taken (ProjectPlotModel::remarkSoldArea), which no payment records.
     */
    public static function applySlabs(array &$out, BaseConnection $db, int $plotSize): void
    {
        self::applyLaunchPrice($out, $db);   // both pricing engines come through here
        $slabs = self::slabsFor($db, (int) ($out['id'] ?? 0));
        if ($slabs === []) {
            return;
        }
        // area sold = sold through the app (approved + awaiting verification) + plots the sheet marks taken
        $sold = (float) ($out['effective_units_sold'] ?? 0) + (new \App\Models\ProjectPlotModel())->remarkSoldArea((int) ($out['id'] ?? 0));
        $rate = self::slabRate((float) ($out['unit_base_price'] ?? 0), $slabs, $sold, (float) $plotSize);
        $rateInt = (int) round($rate);
        $out['current_value_raw']  = $rateInt;
        $out['current_value']      = number_format($rateInt, 0, '.', '');
        $out['price_promoted']     = false;
        $out['next_tier_price']    = null;
        $out['current_tier_label'] = 'Area price step';
    }

    private function calculateBase(array $project): array
    {
        $approvedSold = (int)$project['units_sold'];
        $basePrice    = (float)$project['unit_base_price'];
        $totalUnits   = (int)$project['total_units'];
        $defaultStep  = 500;

        // 1. Effective sold count (Approved + in-verification). Include BOTH
        // maker-checker stages ('New' + 'AVerified') so a payment that cleared
        // Stage A but not Stage B still counts as committed inventory.
        $newRow = $this->db->table('payments')
            ->selectSum('sold_units', 'newSold')
            ->where('project_id', $project['id'])
            ->whereIn('status', \App\Models\PaymentModel::PENDING_VERIFICATION_STATUSES)
            ->get()
            ->getRowArray();
        $newSold = (int)($newRow['newSold'] ?? 0);

        $effectiveSold = $approvedSold + $newSold;
        if ($effectiveSold > $totalUnits) $effectiveSold = $totalUnits;

        $debug = [
            'base_price'       => $basePrice,
            'units_sold_db'    => $approvedSold,
            'new_sold_added'   => $newSold,
            'effective_sold'   => $effectiveSold,
            'total_units'      => $totalUnits,
            'tier_count'       => 0,
            'tier_walk'        => [],
            'next_unit_number' => 0,
        ];

        // 2. Load all tiers for this project
        $tiers = $this->db->table('project_pricing_tiers')
            ->where('project_id', $project['id'])
            ->orderBy('start_unit', 'ASC')
            ->get()
            ->getResultArray();

        $debug['tier_count'] = count($tiers);

        $currentPrice = $basePrice;
        $activeTier   = null;
        $stepsTakenInActiveTier = 0;
        $activeTierStart = 1;
        $activeTierEnd   = $totalUnits;
        $activeStep      = $defaultStep;

        $nextUnitNumber = $effectiveSold + 1;
        $debug['next_unit_number'] = $nextUnitNumber;

        if (!empty($tiers)) {
            foreach ($tiers as $t) {
                $tStart = (int)$t['start_unit'];
                $tEnd   = (int)$t['end_unit'];
                $tStep  = max(1, (int)($t['increase_step'] ?? $defaultStep));
                $tValue = (float)$t['increase_value'];
                $tType  = $t['increase_type'];

                $priceBefore = $currentPrice;

                $bumps = 0;
                if ($nextUnitNumber >= $tStart) {
                    $highestConsidered = min($nextUnitNumber, $tEnd);
                    $bumps = intdiv($highestConsidered - $tStart, $tStep) + 1;
                }

                for ($i = 0; $i < $bumps; $i++) {
                    if ($tType === 'percentage') {
                        $currentPrice += $currentPrice * ($tValue / 100);
                    } else {
                        $currentPrice += $tValue;
                    }
                }

                $isActive = ($nextUnitNumber >= $tStart && $nextUnitNumber <= $tEnd);
                $debug['tier_walk'][] = [
                    'tier_id'       => (int)$t['id'],
                    'range'         => "$tStart-$tEnd",
                    'step'          => $tStep,
                    'increase'      => $tValue . ($tType === 'percentage' ? '%' : ' flat'),
                    'bumps_applied' => $bumps,
                    'price_before'  => $priceBefore,
                    'price_after'   => $currentPrice,
                    'is_active'     => $isActive,
                ];

                if ($isActive) {
                    $activeTier             = $t;
                    $activeTierStart        = $tStart;
                    $activeTierEnd          = $tEnd;
                    $activeStep             = $tStep;
                    $stepsTakenInActiveTier = $bumps;
                }
            }
        } else {
            // Legacy fallback when no tier rows exist
            $stepsCompleted = intdiv($effectiveSold, $defaultStep);
            $legacyType     = $project['price_increase_unit'] ?? 'percentage';
            $legacyValue    = (float)($project['price_increase_value'] ?? 0);

            for ($i = 0; $i < $stepsCompleted; $i++) {
                if ($legacyType === 'percentage') {
                    $currentPrice += $currentPrice * ($legacyValue / 100);
                } else {
                    $currentPrice += $legacyValue;
                }
            }
            $stepsTakenInActiveTier = $stepsCompleted;
        }

        // 3. Per-step headroom
        if ($stepsTakenInActiveTier > 0) {
            $nextBoundary = $activeTierStart + $stepsTakenInActiveTier * $activeStep;
            $stepLeft     = max(0, $nextBoundary - ($effectiveSold + 1));
        } else {
            $stepLeft     = max(0, $activeTierStart - ($effectiveSold + 1));
        }

        $unitsLeftInTier = max(0, $activeTierEnd - $effectiveSold);
        $unitsLeftTotal  = max(0, $totalUnits - $effectiveSold);
        $stepLeft        = min($stepLeft, $unitsLeftInTier, $unitsLeftTotal);

        // 4. Price Promotion Logic
        $MAX_LOT         = 10;
        $displayPrice    = $currentPrice;
        $displayStepLeft = $stepLeft;
        $promoted        = false;
        $nextTierPrice   = null;
        $nextTierLabel   = null;

        if ($stepLeft > 0 && $stepLeft < $MAX_LOT && $unitsLeftTotal >= $MAX_LOT) {
            $afterResidualSold = $effectiveSold + $stepLeft;
            $nextTier          = $activeTier;
            if ($activeTier && $afterResidualSold >= $activeTierEnd && !empty($tiers)) {
                foreach ($tiers as $t) {
                    if ($afterResidualSold + 1 >= (int)$t['start_unit'] && $afterResidualSold + 1 <= (int)$t['end_unit']) {
                        $nextTier = $t;
                        break;
                    }
                }
            }

            if ($nextTier) {
                $bumpType  = $nextTier['increase_type'];
                $bumpValue = (float)$nextTier['increase_value'];
                if ($bumpType === 'percentage') {
                    $displayPrice = $currentPrice + $currentPrice * ($bumpValue / 100);
                } else {
                    $displayPrice = $currentPrice + $bumpValue;
                }
                $nextTierLabel = 'Tier ' . $nextTier['id'] . ' (' . (int)$nextTier['start_unit'] . '-' . (int)$nextTier['end_unit'] . ')';
                $nextTierPrice = (int) round($displayPrice);
            }

            $displayStepLeft = min($MAX_LOT, $unitsLeftTotal);
            $promoted        = true;
        }

        // Fetch first Khasra with available units
        $khasra = $this->db->table('project_khasra_details')
            ->where('project_id', $project['id'])
            ->where('total_units > units_sold')
            ->orderBy('id', 'ASC')
            ->limit(1)
            ->get()->getRowArray();

        // Map and clean final format
        $displayPriceInt = (int) round($displayPrice);
        // if ($displayPriceInt == "115005"){
        //     $displayPriceInt = (int)"115000";
        // }
        $project['current_value']              = number_format($displayPriceInt, 0, '.', '');
        $project['current_value_raw']          = $displayPriceInt;
        $project['effective_units_sold']       = $effectiveSold;
        $project['units_left_total']           = $unitsLeftTotal;
        $project['units_left_at_current_step'] = $displayStepLeft;
        $project['price_available_units']      = $displayStepLeft; 
        $project['khasra_no']                  = $khasra ? $khasra['khasra_no'] : 'N/A';
        $project['current_status']             = ($unitsLeftTotal > 0) ? 'Available' : 'SoldOut';
        $project['price_promoted']             = $promoted;
        $project['next_tier_price']            = $nextTierPrice;
        
        if ($promoted && $nextTierLabel) {
            $project['current_tier_id']    = 0;
            $project['current_tier_label'] = $nextTierLabel;
        } else {
            $project['current_tier_id']    = $activeTier ? (int)$activeTier['id'] : 0;
            $project['current_tier_label'] = $activeTier ? 'Tier ' . $activeTier['id'] . ' (' . $activeTierStart . '-' . $activeTierEnd . ')' : 'Default (legacy)';
        }

        $debug['final_price']      = $currentPrice;
        $debug['displayed_price']  = $displayPrice;
        $debug['promoted']         = $promoted;
        $debug['active_tier']      = $activeTier ? (int)$activeTier['id'] : null;
        $debug['step_left_raw']    = $stepLeft;
        $debug['step_left_shown']  = $displayStepLeft;
        $project['_pricing_debug'] = $debug;

        return $project;
    }
}