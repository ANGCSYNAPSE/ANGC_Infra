<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for the 'projects' table.
 */
class ProjectModel extends Model
{
    // The name of the database table
    protected $table = 'projects';
    
    // The primary key field
    protected $primaryKey = 'id';

    // The fields that are allowed to be filled
    // This protects against mass assignment vulnerabilities
    protected $allowedFields = [
        'house_builder',            // House builder settings (JSON) — HouseBuilderService
        'rera_numbers',             // RERA registration number(s), shown to buyers
        'project_name',
        'khasra_number',
        'project_size_unit',
        'project_size',
        'total_units',
        'units_sold',
        'resale_units',
        'unit_base_price',
        'project_base_percent',
        'min_withdrawal_value',
        'price_increase_unit',
        'price_increase_value',
        'price_increase_threshold',
        'project_address',
        'city',
        'state',
        'pin_code',
        'country',
        'description',
        'location',
        'map',
        'project_images',
        'is_processing_payment',
        // lifecycle (see add_project_status.sql)
        'project_type',
        'property_types',
        'access_mode',
        'status',
        'status_locked',
        'status_note',
        'status_changed_at',
        // plot payment sheet: list price, inaugural discount and the charges paid at registry
        'list_unit_price', 'launch_discount_per_unit',
        'edc_per_sqyd', 'maintenance_amount', 'maintenance_per_sqyd', 'maintenance_label', 'plc_single_percent', 'plc_double_percent',
        'plc_triple_percent', 'east_facing_percent', 'extra_charges', 'shop_rate_per_sqyd', 'charges_for',
    ];

    /** Lifecycle states. Only ACTIVE permits a new purchase. */
    /** Project Type dropdown: the kinds of property a project sells (projects.property_types). */
    public const PROPERTY_TYPES = [
        'res_plot'     => 'Residential Plot',
        'com_plot'     => 'Commercial Plot',
        'res_house'    => 'Residential House',
        'com_building' => 'Commercial Building',
    ];

    public const STATUS_ACTIVE    = 'active';
    public const STATUS_DISABLED  = 'disabled';
    public const STATUS_SOLD_OUT  = 'sold_out';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_ACTIVE    => 'Active — open for purchase',
        self::STATUS_DISABLED  => 'Disabled — closed by admin',
        self::STATUS_SOLD_OUT  => 'Sold Out — no inventory left',
        self::STATUS_COMPLETED => 'Completed — project finished',
    ];

    // Automatically set created_at and updated_at timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Before inserting or updating, this function will serialize the array fields
    protected $beforeInsert = ['prepareData'];
    protected $beforeUpdate = ['prepareData'];

    /**
     * Prepares data before inserting or updating by converting specific
     * fields from arrays to JSON strings.
     * * @param array $data The data array from the controller
     * @return array The modified data array
     */
    protected function prepareData(array $data)
    {
        if (isset($data['data']['khasra_number'])) {
            // Check if the data is an array before encoding
            if (is_array($data['data']['khasra_number'])) {
                $data['data']['khasra_number'] = json_encode($data['data']['khasra_number']);
            }
        }

        if (isset($data['data']['project_images'])) {
            // Check if the data is an array before encoding
            if (is_array($data['data']['project_images'])) {
                $data['data']['project_images'] = json_encode($data['data']['project_images']);
            }
        }
        
        return $data;
    }

    // After a find operation, this function will deserialize the JSON strings back to arrays
    protected $afterFind = ['afterFind'];

    /**
     * Stored image paths -> links on THIS site. Older rows hold the full address of the machine they were
     * uploaded on (http://localhost:8080/uploads/...), which breaks on any other server, so anything under
     * uploads/ is re-based on base_url(). New uploads are stored as relative paths (see relativeImage()).
     */
    public static function imageUrls($stored): array
    {
        $list = is_array($stored) ? $stored : (json_decode((string) $stored, true) ?: []);
        $out  = [];
        foreach ($list as $img) {
            if (is_string($img) && $img !== '') {
                $rel   = self::relativeImage($img);
                $out[] = preg_match('#^https?://#i', $rel) ? $rel : base_url($rel);
            }
        }
        return $out;
    }

    /** "http://any-host/uploads/projects/x.png" or "uploads/projects/x.png" -> "uploads/projects/x.png" */
    public static function relativeImage(string $img): string
    {
        $pos = strpos($img, 'uploads/');
        if ($pos !== false) {
            return substr($img, $pos);
        }
        return preg_match('#^https?://#i', $img) ? $img : ltrim($img, '/');   // a link to another site stays as it is
    }

    /**
     * Converts JSON strings back to arrays after a find operation.
     * * @param array $data The data array retrieved from the database
     * @return array The modified data array
     */
    protected function afterFind(array $data)
    {
        if (isset($data['data']) && is_array($data['data'])) {
            // If fetching a single row, data will be a simple array.
            if (isset($data['data']['khasra_number'])) {
                $data['data']['khasra_number'] = json_decode($data['data']['khasra_number'], true);
            }
            if (isset($data['data']['project_images'])) {
                $data['data']['project_images'] = self::imageUrls($data['data']['project_images']);
            }
            
            // If fetching multiple rows, data will be an array of arrays.
            foreach ($data['data'] as &$row) {
                 if (is_array($row) && isset($row['khasra_number'])) {
                    $row['khasra_number'] = json_decode($row['khasra_number'], true);
                }
                 if (is_array($row) && isset($row['project_images'])) {
                    $row['project_images'] = self::imageUrls($row['project_images']);
                }
            }
        }
        return $data;
    }

    /**
     * Return is_processing_payment
     */
    public function getIsProcessingPayment($project_id) {
        $is_processing = $this->select('is_processing_payment')->where('id', $project_id)
                        ->first();
        // var_dump($is_processing);
        return $is_processing;
    }

    /**
     * Set is_processing_payment
     */
    public function setIsProcessingPaymentToOne($project_id) {
        $ip = 1;
        $is_processing = $this->where('id', $project_id)
                            ->update(['is_processing_payment' => 1]);
        return $is_processing;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Project lifecycle — see add_project_status.sql
    //
    // Only an ACTIVE project may take a NEW purchase. Every other state keeps
    // existing buyers fully served: their property, payment history, outstanding
    // dues/instalments and refund/registry processes all continue to work, since
    // those run through the separate `topup` routes which are never gated here.
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Can this project accept a NEW purchase right now?
     *
     * @param array|int $project a project row or its id
     */
    public function isPurchasable($project): bool
    {
        if (!is_array($project)) {
            $project = $this->find((int) $project);
        }
        if (!$project) {
            return false;
        }

        return ($project['status'] ?? self::STATUS_ACTIVE) === self::STATUS_ACTIVE;
    }

    /** A human-readable reason a project cannot be bought, or null when it can. */
    public function purchaseBlockReason($project): ?string
    {
        if (!is_array($project)) {
            $project = $this->find((int) $project);
        }
        if (!$project) {
            return 'That project could not be found.';
        }
        $status = $project['status'] ?? self::STATUS_ACTIVE;
        if ($status === self::STATUS_ACTIVE) {
            return null;
        }

        $name = $project['project_name'] ?? 'This project';
        $map  = [
            self::STATUS_DISABLED  => "{$name} is not open for new purchases at the moment.",
            self::STATUS_SOLD_OUT  => "{$name} is fully sold out — no units are available.",
            self::STATUS_COMPLETED => "{$name} is completed and no longer open for new purchases.",
        ];

        return $map[$status] ?? "{$name} is not available for purchase.";
    }

    /** Projects a buyer may start a NEW purchase on. */
    public function purchasableProjects(): array
    {
        return $this->where('status', self::STATUS_ACTIVE)->orderBy('id', 'ASC')->findAll();
    }

    /**
     * Active projects THIS member is allowed to buy into.
     *
     * purchasableProjects() takes no user, so before access control existed
     * every member saw every active project. That method is kept for admin and
     * reporting callers who legitimately want the whole list; anything shown to
     * a member should use this one.
     *
     * Access is separate from lifecycle: a project must be BOTH active and
     * permitted. `access_mode = 'all'` keeps the old behaviour.
     */
    public function purchasableProjectsFor(int $userId): array
    {
        $allowed = (new \App\Services\ProjectAccessService())->allowedProjectIds($userId);
        if (empty($allowed)) {
            return [];
        }
        return $this->where('status', self::STATUS_ACTIVE)
                    ->whereIn('id', $allowed)
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }

    /**
     * How much sellable inventory a project still has.
     *
     * Plot projects count genuinely sellable plots (released in an open phase,
     * area confirmed, still available). Unit projects use the headroom between
     * total_units and units_sold.
     */
    public function sellableInventory(int $projectId): int
    {
        $project = $this->find($projectId);
        if (!$project) {
            return 0;
        }

        if (in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return (int) (new \App\Models\ProjectPlotModel())
                ->sellableQuery($projectId)->countAllResults();
        }

        return max(0, (int) ($project['total_units'] ?? 0) - (int) ($project['units_sold'] ?? 0));
    }

    /**
     * Inventory figures for ONE project, or for the whole portfolio.
     *
     * The dashboard used to read inventory off `orderBy('id','DESC')->first()`
     * — the NEWEST project — while its "sold" figure was summed across every
     * project. With more than one project live that mixes a numerator from
     * project A with a denominator from project B (see MULTI_PROJECT_READINESS
     * H1). This returns both halves from the SAME scope so the tiles agree.
     *
     * `total` / `sold` are expressed in the project's own inventory unit:
     * plot projects count PLOTS (their `total_units` is a nominal area figure,
     * not a sellable count), unit projects count units. `available` is what can
     * genuinely be bought right now — for plots that excludes held-back and
     * unreleased inventory, so `sold + available` may be less than `total`.
     *
     * @param int|null $projectId one project, or null for every project summed
     * @return array{total:int,sold:int,available:int,min_withdrawal_value:int,projects:int}
     */
    public function inventorySnapshot(?int $projectId = null): array
    {
        $rows = $projectId !== null
            ? array_filter([$this->find($projectId)])
            : $this->orderBy('id', 'ASC')->findAll();

        $snap = ['total' => 0, 'sold' => 0, 'available' => 0,
                 'min_withdrawal_value' => 0, 'projects' => 0];

        $minWithdrawals = [];
        foreach ($rows as $p) {
            $id = (int) $p['id'];

            if (in_array($p['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
                $plots  = new \App\Models\ProjectPlotModel();
                $total  = (int) $plots->where('project_id', $id)->countAllResults();
                $sold   = (int) $plots->where('project_id', $id)
                                      ->whereIn('status', ['booked', 'sold'])
                                      ->countAllResults();
            } else {
                $total = (int) ($p['total_units'] ?? 0);
                $sold  = (int) ($p['units_sold'] ?? 0);
            }

            $snap['total']     += $total;
            $snap['sold']      += $sold;
            $snap['available'] += $this->sellableInventory($id);
            $snap['projects']++;

            $mw = (int) ($p['min_withdrawal_value'] ?? 0);
            if ($mw > 0) {
                $minWithdrawals[] = $mw;
            }
        }

        // Withdrawals draw on ONE pooled balance, so a portfolio-wide view has
        // no single project floor to quote. Take the least restrictive one —
        // quoting a higher floor than any project actually enforces would tell
        // members they cannot withdraw when they can.
        $snap['min_withdrawal_value'] = $minWithdrawals ? min($minWithdrawals) : 0;

        return $snap;
    }

    /**
     * Release a number of units back to a project's Khasra parcels (reversal or refund).
     *
     * This unwinds allocateUnitsToKhasras(): units are returned to the
     * newest-filled Khasra first (descending creation order), so the parcel
     * that was filled last is emptied first. units_sold per Khasra never drops
     * below zero.
     *
     * @param int $projectId Project whose Khasras should be updated
     * @param int $units     Number of units to release (must be > 0)
     */
    public function releaseKhasraUnits(int $projectId, int $units): void
    {
        if ($units <= 0) {
            return;
        }

        $db    = \Config\Database::connect();
        $table = $db->table('project_khasra_details');

        // Newest Khasra first so units are released in reverse fill order.
        $khasras = $table->where('project_id', $projectId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $remaining = $units;
        foreach ($khasras as $k) {
            if ($remaining <= 0) {
                break;
            }

            $alreadyS = (int) $k['units_sold'];
            if ($alreadyS <= 0) {
                continue; // nothing sold in this Khasra, move to the previous one
            }

            $release = min($alreadyS, $remaining);
            $newSold = $alreadyS - $release;

            $table->where('id', $k['id'])->update(['units_sold' => $newSold]);

            $remaining -= $release;
        }
    }

    /**
     * Keep `sold_out` in step with real inventory.
     *
     * Runs automatically, but never overrides a status an admin set by hand
     * (`status_locked`), and never touches a disabled or completed project —
     * those are deliberate decisions, not inventory-driven.
     *
     * @return string|null the new status when it changed, else null
     */
    public function syncSoldOut(int $projectId): ?string
    {
        $project = $this->find($projectId);
        if (!$project) {
            return null;
        }
        if ((int) ($project['status_locked'] ?? 0) === 1) {
            return null;                       // admin decided; leave it alone
        }

        $status = $project['status'] ?? self::STATUS_ACTIVE;
        if (!in_array($status, [self::STATUS_ACTIVE, self::STATUS_SOLD_OUT], true)) {
            return null;                       // disabled / completed are manual states
        }

        $left = $this->sellableInventory($projectId);
        $new  = $left > 0 ? self::STATUS_ACTIVE : self::STATUS_SOLD_OUT;
        if ($new === $status) {
            return null;
        }

        $this->update($projectId, [
            'status'            => $new,
            'status_changed_at' => date('Y-m-d H:i:s'),
        ]);
        log_message('info', "Project {$projectId} auto status {$status} → {$new} (sellable inventory: {$left})");

        return $new;
    }

    /**
     * Admin sets the status explicitly. Marks it locked so the automatic
     * sold-out sync will not overwrite the decision; choosing Active again with
     * $manual = false hands control back to the automatic sync.
     */
    public function setStatus(int $projectId, string $status, ?string $note = null, bool $manual = true): bool
    {
        if (!array_key_exists($status, self::STATUSES)) {
            return false;
        }

        return (bool) $this->update($projectId, [
            'status'            => $status,
            'status_locked'     => $manual ? 1 : 0,
            'status_note'       => $note !== null && $note !== '' ? mb_substr($note, 0, 255) : null,
            'status_changed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}