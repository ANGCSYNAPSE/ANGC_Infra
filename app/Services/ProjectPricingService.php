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
    public function calculate(array $project, int $plotId = 0): array
    {
        $out = $this->calculateBase($project);
        // Housing: the chosen house's own price (plot + building cost).
        \App\Models\ProjectPlotModel::applyHousePricing($out, $out, $plotId);

        return $out;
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