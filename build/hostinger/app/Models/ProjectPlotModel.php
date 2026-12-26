<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Plot inventory for plot-type projects (e.g. Nova Grid).
 *
 * Lifecycle:
 *   available → held (soft-hold at checkout, expires) → sold (on approval)
 *   sold/held → available (on refund / cancellation / hold expiry)
 *
 * The hold is an ATOMIC claim (conditional UPDATE + affectedRows check), so two
 * buyers cannot take the same plot even under a race.
 */
class ProjectPlotModel extends Model
{
    protected $table         = 'project_plots';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // NB: every column written through the model (insert/insertBatch/update)
    // MUST be listed here — CI4 silently drops anything else, which would leave
    // imported plots with no map geometry.
    protected $allowedFields = [
        'project_id', 'plot_no', 'plot_kind', 'block', 'khasra_no', 'house_type_id', 'size_value', 'size_is_provisional',
        'width_ft', 'length_ft', 'remark',   // as on the company's plot sheet
        'facing', 'is_corner', 'plc_type', 'status', 'release_phase_id', 'sale_id', 'user_id', 'held_until',
        'map_poly', 'map_label_x', 'map_label_y',
        // what each side abuts (see add_plot_side_attributes.sql)
        'side_front_type', 'side_front_ref', 'side_front_width_ft',
        'side_rear_type',  'side_rear_ref',  'side_rear_width_ft',
        'side_left_type',  'side_left_ref',  'side_left_width_ft',
        'side_right_type', 'side_right_ref', 'side_right_width_ft',
        'sides_source',
    ];
    protected $useTimestamps = false;

    /** How long a checkout soft-hold survives before it is reclaimed. */
    public const HOLD_MINUTES = 30;

    /**
     * Broker holds: a broker may keep an available plot for a client for 48 hours (status 'held', sale_id 'BH-<plot id>',
     * user_id = the broker). Reminded 3 hours before it ends; released by the same expiry sweep as checkout holds.
     */
    public const BROKER_HOLD_HOURS  = 48;
    public const BROKER_HOLD_REMIND = 45;   // hours after holding: "your hold ends soon"
    public const BROKER_HOLD_MAX    = 2;    // plots one broker may hold at a time
    public const BROKER_HOLD_PREFIX = 'BH-';

    public static function isBrokerHold(?array $plot): bool
    {
        return $plot !== null && ($plot['status'] ?? '') === 'held' && str_starts_with((string) ($plot['sale_id'] ?? ''), self::BROKER_HOLD_PREFIX);
    }

    /** The broker's current holds (newest first), with the project name. */
    public function brokerHolds(int $userId): array
    {
        $this->reclaimExpiredHolds();

        return $this->db->table($this->table . ' p')
            ->select('p.id, p.project_id, p.plot_no, p.block, p.size_value, p.facing, p.held_until, p.house_type_id, p.plot_kind, pr.project_name, pr.project_type')
            ->join('projects pr', 'pr.id = p.project_id', 'left')
            ->where('p.user_id', $userId)->where('p.status', 'held')
            ->like('p.sale_id', self::BROKER_HOLD_PREFIX, 'after')
            ->orderBy('p.held_until', 'ASC')
            ->get()->getResultArray();
    }

    /** @return array{ok:bool, error:?string, held_until:?string} */
    public function brokerHold(int $projectId, int $plotId, int $userId): array
    {
        if ($projectId <= 0 || $plotId <= 0 || $userId <= 0) {
            return ['ok' => false, 'error' => 'Please choose a plot first.', 'held_until' => null];
        }
        if (count($this->brokerHolds($userId)) >= self::BROKER_HOLD_MAX) {
            return ['ok' => false, 'error' => 'You can hold at most ' . self::BROKER_HOLD_MAX . ' properties at a time. Release one under Property › Hold Properties first.', 'held_until' => null];
        }
        $gate = $this->sellabilityOf($projectId, $plotId);   // released, confirmed, available, not marked taken on the sheet
        if (! $gate['ok']) {
            return ['ok' => false, 'error' => $gate['error'], 'held_until' => null];
        }
        $until = date('Y-m-d H:i:s', time() + self::BROKER_HOLD_HOURS * 3600);
        $this->db->table($this->table)
            ->where('id', $plotId)->where('project_id', $projectId)->where('status', 'available')   // atomic: still free
            ->update(['status' => 'held', 'sale_id' => self::BROKER_HOLD_PREFIX . $plotId, 'user_id' => $userId, 'held_until' => $until]);
        if ($this->db->affectedRows() < 1) {
            return ['ok' => false, 'error' => 'That plot has just been taken. Please choose another plot.', 'held_until' => null];
        }

        return ['ok' => true, 'error' => null, 'held_until' => $until];
    }

    /** The broker gives a hold back: the plot is available again at once. */
    public function brokerRelease(int $plotId, int $userId): bool
    {
        $this->db->table($this->table)
            ->where('id', $plotId)->where('user_id', $userId)->where('status', 'held')
            ->like('sale_id', self::BROKER_HOLD_PREFIX, 'after')
            ->update(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);

        return $this->db->affectedRows() > 0;
    }

    /**
     * "Your hold ends in 3 hours": one notification per hold, once it is 45 hours old. Run from page loads and the
     * plots:remind-holds command (hourly cron); the notification's dedup key keeps it to one.
     */
    public function remindBrokerHolds(): int
    {
        $remindAt = date('Y-m-d H:i:s', time() + (self::BROKER_HOLD_HOURS - self::BROKER_HOLD_REMIND) * 3600);
        $rows = $this->db->table($this->table . ' p')
            ->select('p.id, p.project_id, p.plot_no, p.user_id, p.held_until, pr.project_name')
            ->join('projects pr', 'pr.id = p.project_id', 'left')
            ->where('p.status', 'held')->like('p.sale_id', self::BROKER_HOLD_PREFIX, 'after')
            ->where('p.held_until >', date('Y-m-d H:i:s'))->where('p.held_until <=', $remindAt)
            ->get()->getResultArray();
        $sent  = 0;
        $notes = new NotificationModel();
        foreach ($rows as $r) {
            $sent += $notes->notifyOnce((int) $r['user_id'], [
                'project_id' => (int) $r['project_id'],
                'title'      => 'Your hold on plot ' . $r['plot_no'] . ' ends soon',
                'body'       => 'Plot ' . $r['plot_no'] . ' (' . ($r['project_name'] ?? 'project') . ') is held for you until '
                                . date('d M Y, h:i A', strtotime($r['held_until'])) . '. Purchase it before then, or it becomes available to everyone again.',
                'kind'       => 'plot_hold',
                'severity'   => 'warning',
                'link'       => '/properties/held',
            ], 'bhold-' . $r['id'] . '-' . strtotime($r['held_until'])) ? 1 : 0;
        }

        return $sent;
    }

    /**
     * Human-readable summary of what each side abuts, e.g.
     *   ['front' => 'Road · 30 ft', 'rear' => 'Plot 231', 'left' => 'Central Park']
     *
     * Sides not yet described are omitted, so a half-filled plot shows what is
     * known rather than a row of dashes. Shared by the admin map and the buyer's
     * picker so both read identically.
     *
     * @param array $plot a project_plots row
     */
    public static function describeSides(array $plot): array
    {
        $out = [];
        foreach (self::SIDES as $side) {
            $type  = $plot["side_{$side}_type"]     ?? null;
            $ref   = $plot["side_{$side}_ref"]      ?? null;
            $width = $plot["side_{$side}_width_ft"] ?? null;
            if ($type === null && ($ref === null || $ref === '')) {
                continue;
            }

            if ($type === 'plot') {
                $out[$side] = 'Plot ' . $ref;
                continue;
            }

            $label = self::SIDE_TYPES[$type] ?? 'Adjoining';
            // Placeholder rows carry a marker so they can be found and removed;
            // don't show that marker to a buyer — the admin screens carry a
            // banner saying the project is running on test data.
            if ($ref !== null && $ref !== '' && $ref !== self::PLACEHOLDER_REF) {
                $label .= ' · ' . $ref;
            }
            if ($width !== null && (float) $width > 0) {
                $label .= ' · ' . rtrim(rtrim(number_format((float) $width, 1), '0'), '.') . ' ft';
            }
            $out[$side] = $label;
        }

        return $out;
    }

    /**
     * Billable units for a plot area.
     *
     * A traced/scheduled plot area is fractional (149.52 sq.yd) but the pricing
     * engine bills whole units — one unit per square yard — and units also drive
     * khasra allocation and per-unit refunds. The agreed rule is therefore:
     * **bill the area rounded to the nearest whole sq.yd** (149.52 -> 150).
     *
     * Defined once and used by the buyer's screen, the hold guard and the
     * invoice so they can never disagree. If the business ever wants to always
     * round UP instead (so a plot is never billed for less land than it is),
     * this is the single line to change.
     */
    public static function billableUnits(float $area): int
    {
        return (int) round($area);
    }

    /**
     * When a plot goes back to inventory, take off a house type that the sale put on it
     * (house_type_by_sale = 1); a house type the admin assigned stays.
     */
    private function clearSaleHouseType(\CodeIgniter\Database\BaseBuilder $b): \CodeIgniter\Database\BaseBuilder
    {
        if (! $this->db->fieldExists('house_type_by_sale', $this->table)) {
            return $b;
        }

        return $b->set('house_type_id', 'IF(house_type_by_sale = 1, NULL, house_type_id)', false)
            ->set('house_type_by_sale', 0);
    }

    /**
     * Flip expired soft-holds back to available so the inventory self-heals
     * (a buyer who abandons checkout does not lock a plot forever).
     * Call before reading availability.
     */
    public function reclaimExpiredHolds(int $projectId = 0): int
    {
        // Safety net: an expired hold whose sale already has a recorded payment is booked, never released.
        $paid = $this->db->table($this->table)
            ->where('status', 'held')
            ->where('held_until <', date('Y-m-d H:i:s'))
            ->where($this->paidSaleSql(), null, false);
        if ($projectId > 0) {
            $paid->where('project_id', $projectId);
        }
        $paid->update(['status' => 'booked', 'held_until' => null]);

        $b = $this->db->table($this->table)
            ->where('status', 'held')
            ->where('held_until IS NOT NULL', null, false)
            ->where('held_until <', date('Y-m-d H:i:s'));
        if ($projectId > 0) {
            $b->where('project_id', $projectId);
        }
        $this->clearSaleHouseType($b)
            ->update(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);

        return $this->db->affectedRows();
    }

    /**
     * Atomically claim a plot for a sale. Validates that the plot belongs to the
     * project and (when $units > 0) that its size matches the units being billed.
     *
     * @return array{ok:bool,error:?string,plot:?array}
     */
    public function holdForSale(int $projectId, int $plotId, string $saleId, int $userId, int $units = 0, int $houseTypeId = 0): array
    {
        if ($projectId <= 0 || $plotId <= 0) {
            return ['ok' => false, 'error' => 'Please select a plot before continuing.', 'plot' => null];
        }

        $this->reclaimExpiredHolds($projectId);

        $plot = $this->where('id', $plotId)->where('project_id', $projectId)->first();
        if (!$plot) {
            return ['ok' => false, 'error' => 'That plot does not belong to the selected project.', 'plot' => null];
        }

        // ── MAP step 3: the release gate ────────────────────────────────────
        // Enforced here rather than at the call sites, so no purchase path can
        // book a plot that was never released or whose area is unconfirmed.
        // A plot this same sale already holds is let through, so a buyer part-way
        // through checkout is not thrown out if a phase is closed behind them.
        $alreadyOurs = $plot['status'] === 'held'
            && ((string) $plot['sale_id'] === $saleId || (self::isBrokerHold($plot) && (int) $plot['user_id'] === $userId));   // or the buyer's own broker hold
        if (! $alreadyOurs) {
            $gate = $this->sellabilityOf($projectId, $plotId);
            if (! $gate['ok']) {
                return ['ok' => false, 'error' => $gate['error'], 'plot' => $plot];
            }
        }

        // The billed units must equal this plot's billable area (guards a
        // tampered amount). Same rounding rule the buyer was shown. Zero units is
        // refused too: it would hold a plot against a sale that bills nothing.
        if (self::billableUnits((float) $plot['size_value']) !== $units) {
            return [
                'ok'    => false,
                'error' => 'Plot size mismatch. Please re-select your plot and try again.',
                'plot'  => $plot,
            ];
        }

        // Atomic claim: only succeeds if still free (or this same sale already holds it).
        $now = date('Y-m-d H:i:s');
        $claim = [
            'status'     => 'held',
            'sale_id'    => $saleId,
            'user_id'    => $userId,
            'held_until' => date('Y-m-d H:i:s', time() + (self::HOLD_MINUTES * 60)),
        ];
        // A project that sells both: the buyer's category decides whether this plot becomes a house.
        $projType = $this->db->table('projects')->select('project_type')->where('id', $projectId)->get()->getRowArray()['project_type'] ?? '';
        // A plot that already carries a house type (set by the admin) keeps it and is priced by it.
        if ($projType === 'both' && $houseTypeId > 0 && (int) ($plot['house_type_id'] ?? 0) === 0) {
            $ht = $this->db->table('project_house_types')->where('id', $houseTypeId)->where('project_id', $projectId)->get()->getRowArray();
            if (!$ht || self::billableUnits((float) $ht['size_value']) !== self::billableUnits((float) $plot['size_value'])) {
                return ['ok' => false, 'error' => 'That house type does not fit this plot. Please re-select and try again.', 'plot' => $plot];
            }
            $claim['house_type_id'] = $houseTypeId;
            if ($this->db->fieldExists('house_type_by_sale', $this->table)) {
                $claim['house_type_by_sale'] = 1;   // released again if this sale does not go through
            }
        }
        $this->db->table($this->table)
            ->where('id', $plotId)
            ->where('project_id', $projectId)
            ->groupStart()
                ->where('status', 'available')
                ->orGroupStart()->where('status', 'held')->where('sale_id', $saleId)->groupEnd()
                ->orGroupStart()->where('status', 'held')->where('held_until <', $now)->groupEnd()
                ->orGroupStart()->where('status', 'held')->where('user_id', $userId)->like('sale_id', self::BROKER_HOLD_PREFIX, 'after')->groupEnd()
            ->groupEnd()
            ->update($claim);

        if ($this->db->affectedRows() < 1) {
            // MySQL reports 0 affected rows for a no-op UPDATE (identical values),
            // so a legitimate re-hold by the SAME sale (e.g. the buyer retrying
            // checkout within the same second) would look like a failure. Re-read
            // and treat "already held by this sale" as success.
            $fresh = $this->where('id', $plotId)->where('project_id', $projectId)->first();
            if ($fresh && $fresh['status'] === 'held' && (string) $fresh['sale_id'] === $saleId) {
                return ['ok' => true, 'error' => null, 'plot' => $fresh];
            }

            return ['ok' => false, 'error' => 'That plot has just been taken. Please choose another plot.', 'plot' => $plot];
        }

        return ['ok' => true, 'error' => null, 'plot' => $plot];
    }

    /** Payment statuses that mean money (or a recorded claim of it) is attached to a sale. */
    public const PAID_STATUSES = ['New', 'AVerified', 'Approved', 'Part'];

    /** SQL condition: the sale on this plot row has a recorded payment. $alias = the plot table's name in the query. */
    private function paidSaleSql(string $alias = ''): string
    {
        $alias = $alias !== '' ? $alias : $this->db->prefixTable($this->table);

        return 'EXISTS (SELECT 1 FROM ' . $this->db->prefixTable('payments') . " pay WHERE pay.sale_id = {$alias}.sale_id"
            . " AND pay.status IN ('" . implode("','", self::PAID_STATUSES) . "'))";
    }

    /** The plot columns to save on a payment row, so the plot can be found again once its hold has lapsed. */
    public static function paymentRef(int $plotId, int $houseTypeId = 0): array
    {
        if ($plotId <= 0 || ! \Config\Database::connect()->fieldExists('plot_id', 'payments')) {
            return [];
        }

        return ['plot_id' => $plotId, 'plot_house_type_id' => $houseTypeId > 0 ? $houseTypeId : null];
    }

    /**
     * A payment is recorded for this sale: its plot stays taken (no expiry) until approval or rejection. If the
     * hold already lapsed, the plot saved on the payment is claimed again.
     *
     * @return string 'booked' | 'none' (no plot on this sale) | 'conflict' (another sale has the plot now)
     */
    public function bookForSale(string $saleId): string
    {
        if ($saleId === '') {
            return 'none';
        }
        $this->db->table($this->table)->where('sale_id', $saleId)->where('status', 'held')
            ->update(['status' => 'booked', 'held_until' => null]);
        if ($this->db->table($this->table)->where('sale_id', $saleId)->whereIn('status', ['booked', 'sold'])->countAllResults() > 0) {
            return 'booked';
        }
        if (! $this->db->fieldExists('plot_id', 'payments')) {
            return 'none';
        }
        $ref = $this->db->table('payments')->select('id_user, project_id, plot_id, plot_house_type_id')
            ->where('sale_id', $saleId)->where('plot_id >', 0)->orderBy('id', 'ASC')->get(1)->getRowArray();
        if (! $ref) {
            return 'none';   // shortcut: rows made before plot_id existed cannot be re-claimed; check those by hand
        }
        $this->reclaimExpiredHolds((int) $ref['project_id']);
        $plot = $this->db->table($this->table)->where('id', $ref['plot_id'])->where('project_id', $ref['project_id'])->get()->getRowArray();
        if (! $plot || self::remarkStatus($plot['remark'] ?? null) !== null) {
            return 'conflict';
        }
        $claim = ['status' => 'booked', 'sale_id' => $saleId, 'user_id' => $ref['id_user'], 'held_until' => null];
        if ((int) ($ref['plot_house_type_id'] ?? 0) > 0 && (int) ($plot['house_type_id'] ?? 0) === 0) {
            $claim['house_type_id'] = $ref['plot_house_type_id'];
            if ($this->db->fieldExists('house_type_by_sale', $this->table)) {
                $claim['house_type_by_sale'] = 1;
            }
        }
        $this->db->table($this->table)->where('id', $plot['id'])
            ->groupStart()
                ->where('status', 'available')
                ->orGroupStart()->where('status', 'held')->where('user_id', $ref['id_user'])
                    ->like('sale_id', self::BROKER_HOLD_PREFIX, 'after')->groupEnd()
            ->groupEnd()
            ->update($claim);

        return $this->db->affectedRows() > 0 ? 'booked' : 'conflict';
    }

    /** A payment was rejected or deleted: free the plot unless the sale still has another recorded payment. */
    public function releaseUnpaid(string $saleId): int
    {
        if ($saleId === ''
            || $this->db->table('payments')->where('sale_id', $saleId)->whereIn('status', self::PAID_STATUSES)->countAllResults() > 0) {
            return 0;
        }
        $this->clearSaleHouseType($this->db->table($this->table)->where('sale_id', $saleId)->whereIn('status', ['held', 'booked']))
            ->update(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);

        return $this->db->affectedRows();
    }

    /** A buyer starting a new attempt gives up their own unpaid checkout holds in that project (never broker holds). */
    public function releaseOwnCheckoutHolds(int $userId, int $projectId): int
    {
        if ($userId <= 0 || $projectId <= 0) {
            return 0;
        }
        $b = $this->db->table($this->table)
            ->where('user_id', $userId)->where('project_id', $projectId)->where('status', 'held')
            ->notLike('sale_id', self::BROKER_HOLD_PREFIX, 'after')
            ->where('NOT ' . $this->paidSaleSql(), null, false);
        $this->clearSaleHouseType($b)
            ->update(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);

        return $this->db->affectedRows();
    }

    /**
     * Serialise one buyer's purchase attempts until the request ends (MySQL frees the lock with the connection),
     * so a double tap cannot release the hold the first tap just took.
     */
    public static function lockBuyer(int $userId): bool
    {
        $db = \Config\Database::connect();
        if ($db->DBDriver !== 'MySQLi') {
            return true;
        }

        return (int) ($db->query('SELECT GET_LOCK(?, 10) AS l', [$db->getDatabase() . '-buy-' . $userId])->getRowArray()['l'] ?? 0) === 1;
    }

    /** Mark every plot held by this sale as SOLD (called on payment approval). */
    public function markSoldForSale(string $saleId, int $userId = 0): int
    {
        if ($saleId === '') {
            return 0;
        }
        $set = ['status' => 'sold', 'held_until' => null];
        if ($userId > 0) {
            $set['user_id'] = $userId;
        }
        $this->db->table($this->table)
            ->where('sale_id', $saleId)
            ->whereIn('status', ['held', 'booked'])
            ->update($set);
        $sold = $this->db->affectedRows();

        // Keep the plot number on the sale's payment rows too, so every invoice of the sale
        // shows it even if this table's link is lost later.
        if ($sold > 0 && $this->db->fieldExists('plot_no', 'payments')) {
            $nos = array_column($this->db->table($this->table)->select('plot_no')
                ->where('sale_id', $saleId)->orderBy('id', 'ASC')->get()->getResultArray(), 'plot_no');
            $this->db->table('payments')->where('sale_id', $saleId)
                ->update(['plot_no' => mb_substr(implode(', ', $nos), 0, 120)]);
        }

        return $sold;
    }

    /** Release every plot tied to this sale back to inventory (refund/cancel). */
    public function releaseForSale(string $saleId): int
    {
        if ($saleId === '') {
            return 0;
        }
        $this->clearSaleHouseType($this->db->table($this->table)->where('sale_id', $saleId))
            ->update(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);

        return $this->db->affectedRows();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PLOT-4 — admin inventory management
    // ─────────────────────────────────────────────────────────────────────────

    /** Plot statuses an admin may not silently mutate (money is attached). */
    public const COMMITTED = ['booked', 'sold'];

    /** The four sides, named from the road looking into the plot. */
    public const SIDES = ['front', 'rear', 'left', 'right'];

    /**
     * The company's plot (area) sheet, column by column in its own order: key => [heading as the sheet writes it,
     * other headings accepted for it, how the review list shows it]. Uploads are matched by heading (any case,
     * any spacing); the template and the review list are built from this list. "Block SR. No." and "Block SR. NO."
     * read the same, so the first such column is the serial and the second the block's plot range.
     * auto = worked out, not typed: the serial, NO. OF PLOT (1 per row), AREA (SQM) from the sq. yd.
     */
    public const SHEET_COLUMNS = [
        'sr_no'       => ['Block SR. No.', [], 'auto'],
        'block_range' => ['Block SR. NO.', [], 'text'],
        'plot_no'     => ['Plot No.', ['plot no', 'plot_no', 'plot number', 'plot', 'plot #', 'plot num', 'unit no', 'unit number'], 'text'],
        'remark'      => ['Remark New', ['remark', 'remarks'], 'text'],
        'plot_count'  => ['NO. OF PLOT', [], 'auto'],
        'block'       => ['Block', ['block no', 'block number', 'block name'], 'text'],
        'width'       => ['WIDTH', ['width (ft)', 'breadth', 'width ft'], 'num'],
        'length'      => ['LENTH', ['length', 'length (ft)', 'length ft', 'len'], 'num'],
        'area_sqm'    => ['AREA (SQM)', ['area sq m', 'area (sq. m)', 'sqm', 'sq m', 'area in sqm', 'area sq mtr', 'area (sq mtr)'], 'auto'],
        'size_value'  => ['AREA (SQYDS)', ['size_value', 'area (sq yds)', 'area (sq. yds)', 'area sq yd', 'area (sq yd)', 'sq yds', 'sq yd', 'sqyd', 'sqyds',
                                           'area in sq yds', 'area in sq yd', 'area (gaj)', 'gaj', 'size (sq yds)', 'size', 'plot size', 'area'], 'num'],
        'facing'      => ['Facing', ['face', 'direction', 'facing direction'], 'facing'],
        'front'       => ['Front', ['front side'], 'text'],
        'north'       => ['Noth Side', ['north side', 'north'], 'text'],
        'south'       => ['South Side', ['south'], 'text'],
        'back'        => ['Back Side', ['back', 'rear', 'rear side'], 'text'],
    ];

    /** What a side can abut. Keys match the ENUM in the database. */
    public const SIDE_TYPES = [
        'plot'          => 'Adjoining plot',
        'road'          => 'Road',
        'park'          => 'Park / green',
        'boundary_wall' => 'Boundary wall',
        'open_space'    => 'Open space',
        'other'         => 'Other structure',
    ];

    /** Side types where a width in feet is meaningful. */
    public const SIDE_TYPES_WITH_WIDTH = ['road'];

    /**
     * Inventory counts and area per status for one project, plus totals.
     *
     * @return array{by_status:array<string,array{plots:int,area:float}>,total_plots:int,total_area:float}
     */
    public function statsForProject(int $projectId): array
    {
        $out = ['by_status' => [], 'total_plots' => 0, 'total_area' => 0.0];
        if ($projectId <= 0) {
            return $out;
        }

        foreach (['available', 'held', 'booked', 'sold'] as $s) {
            $out['by_status'][$s] = ['plots' => 0, 'area' => 0.0];
        }

        // a plot the sheet marks taken counts as sold / booked (see remarkStatus)
        $st = $this->hasRemark()
            ? "CASE WHEN status = 'available' AND remark IS NOT NULL AND TRIM(remark) <> '' THEN IF(TRIM(remark) LIKE 'regist%', 'sold', 'booked') ELSE status END"
            : 'status';
        $rows = $this->db->table($this->table)
            ->select("{$st} AS status, COUNT(*) AS plots, COALESCE(SUM(size_value),0) AS area", false)
            ->where('project_id', $projectId)
            ->groupBy('1', false)
            ->get()->getResultArray();

        foreach ($rows as $r) {
            $out['by_status'][$r['status']] = ['plots' => (int) $r['plots'], 'area' => (float) $r['area']];
            $out['total_plots'] += (int) $r['plots'];
            $out['total_area']  += (float) $r['area'];
        }

        return $out;
    }

    /**
     * What the project's inventory is worth, per status (the same statuses as statsForProject: a plot the sheet
     * marks taken counts as sold / booked), read live from the database.
     *
     * - Available / on hold: billable sq. yd × today's rate (the shop rate for shop plots, the house price for a
     *   house), as the purchase page prices them.
     * - Booked / sold: what the sale was billed (its net investment) when the plot carries a live sale; a plot
     *   only the sheet marks taken has none, so it is valued at today's rate and counted in `estimated`.
     * - received: payments approved so far on this project.
     *
     * @return array<string,mixed>
     */
    public function valueForProject(int $projectId): array
    {
        $db      = $this->db;
        $project = $db->table('projects')->where('id', $projectId)->get()->getRowArray();
        $out     = ['project_id' => $projectId, 'rate' => 0, 'received' => 0.0, 'updated_at' => date('c'), 'total' => ['plots' => 0, 'area' => 0.0, 'value' => 0.0]];
        foreach (['available', 'held', 'booked', 'sold'] as $s) {
            $out[$s] = ['plots' => 0, 'area' => 0.0, 'value' => 0.0, 'estimated' => 0];
        }
        if (! $project) {
            return $out;
        }

        $base     = (new \App\Services\ProjectPricingService($db))->calculate($project);
        $rate     = (float) ($base['current_value_raw'] ?? 0);
        $shopRate = $db->fieldExists('shop_rate_per_sqyd', 'projects') ? (float) ($project['shop_rate_per_sqyd'] ?? 0) : 0.0;
        $out['rate'] = $rate;

        // net billed per live sale (rejected and abandoned checkouts are not sales)
        $saleValue = array_column($db->table('payments')->select('sale_id, MAX(amount_billed) AS billed', false)
            ->where('project_id', $projectId)->whereNotIn('status', ['Rejected', 'Abandoned'])
            ->where('sale_id IS NOT NULL', null, false)->groupBy('sale_id')->get()->getResultArray(), 'billed', 'sale_id');
        $out['received'] = (float) ($db->table('payments')->selectSum('amount_paid', 's')->where('project_id', $projectId)
            ->whereIn('status', ['Approved', 'Part'])->get()->getRow()->s ?? 0);

        $hasRemark = $this->hasRemark();
        $plots = $db->table($this->table)->select('id, status, size_value, plot_kind, house_type_id, sale_id' . ($hasRemark ? ', remark' : ''))
            ->where('project_id', $projectId)->get()->getResultArray();
        foreach ($plots as $p) {
            $status = $p['status'];
            if ($hasRemark && $status === 'available' && trim((string) ($p['remark'] ?? '')) !== '') {
                $status = stripos(trim((string) $p['remark']), 'regist') === 0 ? 'sold' : 'booked';
            }
            if (! isset($out[$status])) {
                continue;
            }
            $units = self::billableUnits((float) $p['size_value']);
            $today = $units * (($p['plot_kind'] ?? '') === 'shop' && (int) $p['house_type_id'] === 0 && $shopRate > 0 ? $shopRate : $rate);
            if ((int) $p['house_type_id'] > 0 && ($hp = $this->housePricing((int) $p['id'])) !== null) {
                $today = (float) $hp['total'];
            }
            $value = $today;
            if (in_array($status, ['booked', 'sold'], true)) {
                $sid = (string) ($p['sale_id'] ?? '');
                if ($sid !== '' && isset($saleValue[$sid])) {
                    $value = (float) $saleValue[$sid];
                } else {
                    $out[$status]['estimated']++;
                }
            }
            $out[$status]['plots']++;
            $out[$status]['area']  += (float) $p['size_value'];
            $out[$status]['value'] += $value;
            $out['total']['plots']++;
            $out['total']['area']  += (float) $p['size_value'];
            $out['total']['value'] += $value;
        }

        return $out;
    }

    /** Actual stock grouped by block, property kind, house type and exact area. */
    public function inventoryGroups(int $projectId): array
    {
        $free = $this->hasRemark() ? " AND (p.remark IS NULL OR TRIM(p.remark) = '')" : '';   // as sellableQuery
        return $this->db->table($this->table . ' p')
            ->select('p.block, p.plot_kind, p.house_type_id, h.name AS house_name, p.size_value, COUNT(*) AS total', false)
            ->select("SUM(CASE WHEN p.status = 'available' AND p.size_is_provisional = 0 AND ph.is_open = 1{$free} THEN 1 ELSE 0 END) AS available", false)
            ->join('project_house_types h', 'h.id = p.house_type_id', 'left')
            ->join('project_release_phases ph', 'ph.id = p.release_phase_id', 'left')
            ->where('p.project_id', $projectId)
            ->groupBy('p.block, p.plot_kind, p.house_type_id, h.name, p.size_value')
            ->orderBy('p.block')->orderBy('p.plot_kind')->orderBy('p.size_value')
            ->get()->getResultArray();
    }

    /** Distinct blocks configured for a project (for the filter dropdown). */
    public function blocksForProject(int $projectId): array
    {
        if ($projectId <= 0) {
            return [];
        }
        $rows = $this->db->table($this->table)
            ->distinct()->select('block')
            ->where('project_id', $projectId)
            ->where('block IS NOT NULL', null, false)
            ->where('block !=', '')
            ->orderBy('block', 'ASC')
            ->get()->getResultArray();

        return array_column($rows, 'block');
    }

    // ── Housing (built houses: plot cost + building cost, floor plan) ──────

    /** House types of a housing project, each with its total price. */
    public function houseTypesForProject(int $projectId): array
    {
        if ($projectId <= 0 || ! $this->db->tableExists('project_house_types')) {
            return [];
        }
        $rows = $this->db->table('project_house_types')
            ->where('project_id', $projectId)->orderBy('id', 'ASC')->get()->getResultArray();
        foreach ($rows as &$r) {
            $r['total_cost'] = (float) $r['plot_cost'] + (float) $r['building_cost'];
        }
        unset($r);

        return $rows;
    }

    /**
     * Server-authoritative price of one house: plot + building cost of its type.
     * `rate` is the per-billable-unit equivalent the payment engine multiplies by
     * the billed units, so units x rate always equals the total.
     *
     * @return array{total:float,rate:float,units:int,type:array}|null
     */
    public function housePricing(int $plotId, int $typeId = 0): ?array
    {
        if ($plotId <= 0 || ! $this->db->tableExists('project_house_types')) {
            return null;
        }
        $row = $this->db->table($this->table . ' p')
            ->select('p.size_value, t.*')
            ->join('project_house_types t', 't.id = p.house_type_id')
            ->where('p.id', $plotId)->get()->getRowArray();
        if (! $row && $typeId > 0) {
            // A project that sells both uses one shared inventory: the plot carries no house
            // type until it is bought, so price it from the type the buyer picked, if it fits.
            $plot = $this->db->table($this->table)->select('size_value, project_id')->where('id', $plotId)->get()->getRowArray();
            $type = $plot ? $this->db->table('project_house_types')->where('id', $typeId)->where('project_id', (int) $plot['project_id'])->get()->getRowArray() : null;
            if ($plot && $type && self::billableUnits((float) $type['size_value']) === self::billableUnits((float) $plot['size_value'])) {
                $row = ['size_value' => $plot['size_value']] + $type;
            }
        }
        if (! $row) {
            return null;
        }
        $units = self::billableUnits((float) $row['size_value']);
        $total = (float) $row['plot_cost'] + (float) $row['building_cost'];
        if ($units < 1 || $total <= 0) {
            return null;
        }

        return ['total' => $total, 'rate' => $total / $units, 'units' => $units, 'type' => $row];
    }

    /**
     * Replace the price of a pricing result with the house's own price (housing
     * projects only). Used by every server-side price check so a house is billed
     * plot cost + building cost, never the project's per-sq.yd rate.
     */
    public static function applyHousePricing(array &$calc, array $project, int $plotId): void
    {
        if (!in_array($project['project_type'] ?? '', ['housing', 'both'], true) || $plotId <= 0) {
            return;
        }
        // A house the buyer designed (House builder): plot sq. yd × this plot's rate + the construction they chose.
        // The rate per sq. yd becomes total ÷ sq. yd, so the existing checks (units × rate) charge exactly that total.
        $req = \Config\Services::request();
        $cfg = method_exists($req, 'getPost') ? ($req->getPost('house_config') ?? $req->getGet('house_config')) : null;
        if (is_string($cfg) && trim($cfg) !== '') {
            $db   = \Config\Database::connect();
            $plot = $db->table('project_plots')->select('project_id, size_value')->where('id', $plotId)->get()->getRowArray();
            $proj = $plot ? $db->table('projects')->where('id', (int) $plot['project_id'])->get()->getRowArray() : null;
            if ($proj && \App\Services\HouseBuilderService::enabled($proj)) {
                $units = self::billableUnits((float) $plot['size_value']);
                $q = \App\Services\HouseBuilderService::quote(\App\Services\HouseBuilderService::settings($proj),
                    (float) ($calc['current_value_raw'] ?? 0), $units, \App\Services\HouseBuilderService::selection($cfg));
                if ($units > 0 && $q['total'] > 0) {
                    $rate = round($q['total'] / $units, 4);
                    $calc['current_value_raw'] = $rate;
                    $calc['current_value']     = number_format($rate, 2, '.', '');
                    $calc['house_total']       = $q['total'];
                    $calc['house_quote']       = $q;
                }
                return;
            }
        }
        $typeId = 0;
        if (($project['project_type'] ?? '') === 'both') {
            $req    = \Config\Services::request();
            $typeId = (int) ($req->getPost('house_type_id') ?? $req->getGet('house_type') ?? 0);
        }
        $hp = (new self())->housePricing($plotId, $typeId);
        if ($hp === null) {
            return;
        }
        $rate = (int) round($hp['rate']);
        $calc['current_value_raw'] = $rate;
        $calc['current_value']     = number_format($rate, 0, '.', '');
        $calc['house_total']       = $hp['total'];
    }

    /**
     * A shop plot (commercial land) sells at the project's shop rate per sq. yd when one is set (Project form ›
     * Shop Plots); 0 keeps the project's BSP. A commercial building (a shop plot with a house type) keeps its
     * house type's price. Applied wherever a plot is priced: ProjectPricingService::calculate and the gateway.
     */
    public static function applyShopPricing(array &$calc, int $plotId): void
    {
        if ($plotId <= 0) {
            return;
        }
        $db = \Config\Database::connect();
        if (! $db->fieldExists('shop_rate_per_sqyd', 'projects')) {
            return;
        }
        $row = $db->table('project_plots p')->select('p.plot_kind, p.house_type_id, pr.shop_rate_per_sqyd')
            ->join('projects pr', 'pr.id = p.project_id', 'inner')->where('p.id', $plotId)->get()->getRowArray();
        $rate = (int) round((float) ($row['shop_rate_per_sqyd'] ?? 0));
        if (! $row || $row['plot_kind'] !== 'shop' || (int) ($row['house_type_id'] ?? 0) > 0 || $rate <= 0) {
            return;
        }
        $calc['current_value_raw'] = $rate;
        $calc['current_value']     = number_format($rate, 0, '.', '');
    }

    /** Khasra numbers set up for a project (Project form -> Khasra Mapping). */
    public function khasrasForProject(int $projectId): array
    {
        if ($projectId <= 0 || ! $this->db->tableExists('project_khasra_details')) {
            return [];
        }
        $rows = $this->db->table('project_khasra_details')
            ->select('khasra_no')->where('project_id', $projectId)
            ->orderBy('id', 'ASC')->get()->getResultArray();

        return array_values(array_unique(array_column($rows, 'khasra_no')));
    }

    /** Distinct plot sizes configured for a project (for the filter dropdown). */
    public function sizesForProject(int $projectId): array
    {
        if ($projectId <= 0) {
            return [];
        }
        $rows = $this->db->table($this->table)
            ->distinct()->select('size_value')
            ->where('project_id', $projectId)
            ->orderBy('size_value', 'ASC')
            ->get()->getResultArray();

        return array_map('floatval', array_column($rows, 'size_value'));
    }

    /**
     * Admin inventory listing with optional filters, joined to the holder/owner
     * so the screen can show WHO holds or bought each plot.
     *
     * @param array{project_id:int,status?:string,block?:string,size?:float|string,q?:string} $f
     */
    public function listForAdmin(array $f): array
    {
        $projectId = (int) ($f['project_id'] ?? 0);
        if ($projectId <= 0) {
            return [];
        }

        $b = $this->db->table($this->table . ' p')
            ->select("p.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS holder_name, u.ref_code AS holder_ref, ht.name AS house_type_name")
            ->join('users u', 'u.id = p.user_id', 'left')
            ->join('project_house_types ht', 'ht.id = p.house_type_id', 'left')
            ->where('p.project_id', $projectId);

        if (!empty($f['status'])) {
            if ($this->hasRemark()) {
                // the status the list shows: a plot the sheet marks taken is sold / booked, not available
                $b->where("CASE WHEN p.status = 'available' AND p.remark IS NOT NULL AND TRIM(p.remark) <> '' THEN IF(TRIM(p.remark) LIKE 'regist%', 'sold', 'booked') ELSE p.status END = " . $this->db->escape($f['status']), null, false);
            } else {
                $b->where('p.status', $f['status']);
            }
        }
        if (!empty($f['block'])) {
            $b->where('p.block', $f['block']);
        }
        if (!empty($f['khasra'])) {
            $b->where('p.khasra_no', $f['khasra']);
        }
        if (isset($f['size']) && $f['size'] !== '' && $f['size'] !== null) {
            $b->where('p.size_value', (float) $f['size']);
        }
        if (!empty($f['q'])) {
            $q = trim((string) $f['q']);
            $b->groupStart()
                ->like('p.plot_no', $q)
                ->orLike('p.sale_id', $q)
                ->orLike('u.first_name', $q)
                ->orLike('u.last_name', $q)
                ->orLike('u.ref_code', $q)
              ->groupEnd();
        }

        // the order the plots were entered in: the plot sheet's own sequence
        return $b->orderBy('p.id', 'ASC')->get()->getResultArray();
    }

    /** True if this plot_no already exists in the project (optionally excluding one id). */
    public function plotNoExists(int $projectId, string $plotNo, int $exceptId = 0): bool
    {
        $b = $this->db->table($this->table)
            ->where('project_id', $projectId)
            ->where('plot_no', $plotNo);
        if ($exceptId > 0) {
            $b->where('id !=', $exceptId);
        }

        return (int) $b->countAllResults() > 0;
    }

    /**
     * Force a HELD plot back to available (an admin freeing an abandoned hold).
     *
     * Deliberately refuses booked/sold plots: those have money attached and must
     * be unwound through the refund flow, which also reverses commission.
     *
     * @return array{ok:bool,error:?string}
     */
    public function adminRelease(int $plotId): array
    {
        $plot = $this->find($plotId);
        if (!$plot) {
            return ['ok' => false, 'error' => 'Plot not found.'];
        }
        if ($plot['status'] === 'available') {
            return ['ok' => false, 'error' => 'That plot is already available.'];
        }
        if (in_array($plot['status'], self::COMMITTED, true)) {
            return [
                'ok'    => false,
                'error' => 'This plot is ' . $plot['status'] . ' against sale ' . ($plot['sale_id'] ?: '—')
                         . '. Release it through the refund/cancellation flow so the payment and commission are reversed too.',
            ];
        }

        $this->clearSaleHouseType($this->db->table($this->table)->where('id', $plotId))->update([
            'status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null,
        ]);

        return ['ok' => true, 'error' => null];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MAP step 3 — release phases
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * A plot may only be BOUGHT when ALL of these hold:
     *   available · in a phase · that phase is open · area confirmed.
     *
     * Defined once and reused by the size list, the plot dropdown, the buyer map
     * and the server-side booking gate, so those four can never drift apart.
     *
     * @return \CodeIgniter\Database\BaseBuilder aliased `p`, joined to `ph`
     */
    public function sellableQuery(int $projectId, int $holderId = 0, int $buyerId = 0)
    {
        $q = $this->db->table($this->table . ' p')
            ->join('project_release_phases ph', 'ph.id = p.release_phase_id', 'inner')
            ->where('p.project_id', $projectId);
        if ($holderId > 0 || $buyerId > 0) {   // plus the plots this broker holds, and this buyer's unpaid checkout holds
            $q->groupStart()->where('p.status', 'available');
            if ($holderId > 0) {
                $q->orGroupStart()->where('p.status', 'held')->where('p.user_id', $holderId)->like('p.sale_id', self::BROKER_HOLD_PREFIX, 'after')->groupEnd();
            }
            if ($buyerId > 0) {
                $q->orGroupStart()->where('p.status', 'held')->where('p.user_id', $buyerId)
                    ->notLike('p.sale_id', self::BROKER_HOLD_PREFIX, 'after')->where('NOT ' . $this->paidSaleSql('p'), null, false)->groupEnd();
            }
            $q->groupEnd();
        } else {
            $q->where('p.status', 'available');
        }
        $q->where('p.size_is_provisional', 0)
            ->where('ph.is_open', 1);
        if ($this->hasRemark()) {
            $q->where("(p.remark IS NULL OR p.remark = '')", null, false);   // a plot the sheet marks taken is not for sale
        }

        return $q;
    }

    /**
     * A plot the plot sheet marks as taken (Remark New: Registry, Full Payment, a buyer's name...) was sold outside
     * the app: it is not for sale and counts as sold (Registry...) or booked (anything else).
     */
    public static function remarkStatus(?string $remark): ?string
    {
        $remark = trim((string) $remark);

        return $remark === '' ? null : (preg_match('/^regist/i', $remark) ? 'sold' : 'booked');
    }

    /**
     * Area (whole sq. yd) of the plots the sheet marks taken (see remarkStatus): sold outside the app, so they count
     * as area sold for the price steps although no payment records them.
     */
    public function remarkSoldArea(int $projectId): int
    {
        if ($projectId <= 0 || !$this->hasRemark()) {
            return 0;
        }

        return (int) ($this->db->table($this->table)
            ->select('COALESCE(SUM(ROUND(size_value)), 0) AS a', false)
            ->where('project_id', $projectId)->where('status', 'available')
            ->where("remark IS NOT NULL AND TRIM(remark) <> ''", null, false)
            ->get()->getRow()->a ?? 0);
    }

    private function hasRemark(): bool
    {
        static $has = null;

        return $has ??= $this->db->fieldExists('remark', $this->table);
    }

    /** Is this specific plot on sale right now? Used as the booking gate. */
    public function sellabilityOf(int $projectId, int $plotId): array
    {
        $row = $this->db->table($this->table . ' p')
            ->select('p.*, ph.name AS phase_name, ph.is_open')
            ->join('project_release_phases ph', 'ph.id = p.release_phase_id', 'left')
            ->where('p.id', $plotId)->where('p.project_id', $projectId)
            ->get()->getRowArray();

        if (!$row) {
            return ['ok' => false, 'error' => 'That plot does not belong to the selected project.', 'plot' => null];
        }
        if ($row['status'] !== 'available' || self::remarkStatus($row['remark'] ?? null) !== null) {
            return ['ok' => false, 'error' => 'Plot ' . $row['plot_no'] . ' is no longer available.', 'plot' => $row];
        }
        if ((int) $row['size_is_provisional'] === 1) {
            return ['ok' => false, 'error' => 'Plot ' . $row['plot_no'] . ' does not yet have a confirmed area, so it cannot be sold.', 'plot' => $row];
        }
        if (empty($row['release_phase_id']) || (int) $row['is_open'] !== 1) {
            return ['ok' => false, 'error' => 'Plot ' . $row['plot_no'] . ' has not been released for sale yet.', 'plot' => $row];
        }

        return ['ok' => true, 'error' => null, 'plot' => $row];
    }

    /** Phases for a project, each with its plot counts. */
    public function phasesForProject(int $projectId): array
    {
        if ($projectId <= 0) {
            return [];
        }
        $phases = $this->db->table('project_release_phases')
            ->where('project_id', $projectId)->orderBy('id', 'ASC')->get()->getResultArray();

        foreach ($phases as &$ph) {
            $rows = $this->db->table($this->table)
                ->select('status, COUNT(*) AS n, COALESCE(SUM(size_value),0) AS area,
                          SUM(size_is_provisional) AS prov')
                ->where('release_phase_id', $ph['id'])
                ->groupBy('status')->get()->getResultArray();
            $ph['plots'] = 0; $ph['area'] = 0.0; $ph['provisional'] = 0;
            $ph['by_status'] = ['available' => 0, 'held' => 0, 'booked' => 0, 'sold' => 0];
            foreach ($rows as $r) {
                $ph['plots'] += (int) $r['n'];
                $ph['area']  += (float) $r['area'];
                $ph['provisional'] += (int) $r['prov'];
                $ph['by_status'][$r['status']] = (int) $r['n'];
            }
        }

        return $phases;
    }

    /**
     * The phase newly added plots join so they are on sale straight away.
     * Created open on first use. If an admin later closes it, plots added after
     * that join a closed phase and stay withheld — their decision is respected.
     */
    public function defaultPhaseId(int $projectId): int
    {
        $name = 'Open for sale';
        $row  = $this->db->table('project_release_phases')
            ->where('project_id', $projectId)->where('name', $name)->get()->getRowArray();
        if ($row) {
            return (int) $row['id'];
        }
        $this->db->table('project_release_phases')->insert([
            'project_id' => $projectId,
            'name'       => $name,
            'is_open'    => 1,
            'notes'      => 'Plots added to this project join this phase automatically',
            'opened_at'  => date('Y-m-d H:i:s'),
        ]);
        return (int) $this->db->insertID();
    }

    /**
     * Add a numbered group of properties of one size, e.g. block "A", numbers 1–10 at 100 sq. yd.
     * Numbers already in the project are skipped, so a re-run tops up. New plots join the
     * project's open "Open for sale" phase. Shared by Plot Inventory and the project form.
     *
     * @param array{block?:string,start_no:int,count:int,sizes:list<float>,pad?:int,facing?:?string,khasra_no?:?string,plc_type?:string,plot_kind?:string} $run
     * @return array{added:int,skipped:int}
     */
    public function addRun(int $projectId, array $run, ?int $houseTypeId = null): array
    {
        $block  = trim((string) ($run['block'] ?? ''));
        $pad    = (int) ($run['pad'] ?? 3);
        $sizes  = array_values($run['sizes']);
        if (count($sizes) !== 1) {
            throw new \InvalidArgumentException('Each inventory group must have exactly one size.');
        }
        $size = \App\Services\InventoryGroupService::size((string) $sizes[0]);
        $plc    = in_array((string) ($run['plc_type'] ?? ''), self::PLC_TYPES, true) ? (string) $run['plc_type'] : 'none';
        $existing = array_flip(array_column($this->select('plot_no')->where('project_id', $projectId)->findAll(), 'plot_no'));
        $phaseId  = $this->defaultPhaseId($projectId);

        $rows = [];
        $skipped = 0;
        $numbers = isset($run['numbers'])
            ? \App\Services\InventoryGroupService::numbers(implode(',', $run['numbers']))
            : range((int) $run['start_no'], (int) $run['start_no'] + (int) $run['count'] - 1);
        foreach ($numbers as $n) {
            $numStr = $pad > 0 ? str_pad((string) $n, $pad, '0', STR_PAD_LEFT) : (string) $n;
            $plotNo = $block !== '' ? $block . '-' . $numStr : $numStr;
            if (isset($existing[$plotNo])) {
                $skipped++;
                continue;
            }
            $row = [
                'project_id'       => $projectId,
                'plot_no'          => $plotNo,
                'plot_kind'        => ($run['plot_kind'] ?? 'plot') === 'shop' ? 'shop' : 'plot',
                'block'            => $block !== '' ? $block : null,
                'khasra_no'        => ($run['khasra_no'] ?? null) ?: null,
                'house_type_id'    => $houseTypeId,
                'size_value'       => $size,
                'facing'           => ($run['facing'] ?? null) ?: null,
                'is_corner'        => !empty($run['is_corner']) ? 1 : 0,
                'plc_type'         => $plc,
                'status'           => 'available',
                'release_phase_id' => $phaseId,
                'width_ft'         => isset($run['width']) && $run['width'] !== '' ? (float) $run['width'] : null,
                'length_ft'        => isset($run['length']) && $run['length'] !== '' ? (float) $run['length'] : null,
                'remark'           => ($run['remark'] ?? '') !== '' ? $run['remark'] : null,
            ];
            if (array_filter([$run['front'] ?? '', $run['north'] ?? '', $run['south'] ?? '', $run['back'] ?? ''], 'strlen') !== []) {
                $row += self::sideColumns((string) ($run['facing'] ?? ''), (string) ($run['front'] ?? ''), (string) ($run['north'] ?? ''), (string) ($run['south'] ?? ''), (string) ($run['back'] ?? ''));
            }
            $rows[] = $row;
            $existing[$plotNo] = true;
        }
        if ($rows !== []) {
            if ($this->insertBatch($rows) === false) {
                throw new \RuntimeException('Could not save the inventory. Please try again.');
            }
        }

        return ['added' => count($rows), 'skipped' => $skipped];
    }

    /**
     * Import plots from a CSV or .xlsx: the company's area sheet (Plot No., Block, AREA (SQYDS), Facing, Front,
     * North Side, South Side, Back Side) or the older template (plot_no, size_value, block, ...). Bad rows are
     * reported and skipped, existing numbers are skipped, the rest are added to the open "Open for sale" phase.
     *
     * @return array{added:int,dupes:int,errors:list<string>}|string counts, or why the file could not be read
     */
    public function importCsv(int $projectId, string $path, string $ext = 'csv')
    {
        $res = $this->sheetPlots($projectId, $path, $ext);
        if (is_string($res)) {
            return $res;
        }
        if ($res['rows'] !== []) {
            $this->insertBatch($res['rows']);
        }

        return ['added' => count($res['rows']), 'dupes' => $res['dupes'], 'errors' => $res['errors']];
    }

    /**
     * Read an inventory file into plot rows ready to insert (nothing is saved).
     *
     * @return array{rows:list<array>,dupes:int,errors:list<string>}|string
     */
    public function sheetPlots(int $projectId, string $path, string $ext = 'csv')
    {
        $table = self::sheetTable($path, $ext);

        return is_string($table) ? $table : $this->plotsFromTable($projectId, $table);
    }

    /**
     * An inventory file as one row per plot, keyed by SHEET_COLUMNS (+ khasra_no, is_corner, plc_type of the older
     * template). The block is carried down where the area sheet writes it only on a block's first plot; blank and
     * totals rows are left out. This is what the admin reviews.
     *
     * @return list<array<string,string>>|string
     */
    public static function sheetTable(string $path, string $ext = 'csv')
    {
        $lines = strtolower($ext) === 'xlsx' ? self::xlsxRows($path) : self::csvRows($path);
        if (is_string($lines)) {
            return $lines;
        }
        if ($lines === []) {
            return 'That file is empty.';
        }
        // Headings are matched by name, never by position, and loosely: case, spaces and punctuation are ignored, so
        // "Plot No.", "plot_no" and "PLOT-NO" are the same column.
        $norm = static fn ($h): string => preg_replace('/[^a-z0-9]+/', '', strtolower(trim((string) $h)));
        $known = [];
        foreach (self::SHEET_COLUMNS as $k => [$heading, $also]) {
            $known[$k] = array_map($norm, array_merge([$heading], $also));
        }
        $known += ['khasra_no' => array_map($norm, ['khasra_no', 'khasra no', 'khasra', 'khasra number']),
                   'is_corner' => array_map($norm, ['is_corner', 'corner']), 'plc_type' => array_map($norm, ['plc_type', 'plc'])];
        // Each heading goes to the first column key it names that is still free (the sheet repeats
        // "AREA (SQYDS)" and has two "Block SR. No." columns).
        $mapRow = static function (array $header) use ($known, $norm): array {
            $cols = [];
            foreach ($header as $i => $h) {
                $n = $norm($h);
                if ($n === '') {
                    continue;
                }
                foreach ($known as $k => $names) {
                    if (!isset($cols[$k]) && in_array($n, $names, true)) {
                        $cols[$k] = $i;
                        break;
                    }
                }
            }
            return $cols;
        };
        // The heading row need not be the first: a title, a date or blank rows above it are skipped. It is the row
        // (of the first 20) that names the most known columns, among those with a plot number and an area column.
        $cols = [];
        $headerAt = null;
        foreach (array_slice($lines, 0, 20, true) as $at => $row) {
            $c = $mapRow((array) $row);
            if (isset($c['plot_no'], $c['size_value']) && count($c) > count($cols)) {
                [$cols, $headerAt] = [$c, $at];
            }
        }
        if ($headerAt === null) {
            return 'The file needs a plot number column (Plot No.) and an area column (AREA (SQYDS)).';
        }
        $lines = array_slice($lines, $headerAt + 1);
        // The area sheet (it has the side columns) writes the block once, on the first plot of each block.
        $isSheet = isset($cols['front']) || isset($cols['back']);
        $table = [];
        $block = '';
        foreach ($lines as $r) {
            $v = [];
            foreach ($cols as $k => $i) {
                $v[$k] = trim((string) ($r[$i] ?? ''));
            }
            $block = ($isSheet && ($v['block'] ?? '') === '') ? $block : ($v['block'] ?? '');
            if (self::plotKey($v['plot_no']) === '') {
                continue;   // blank or a totals row
            }
            $v['plot_no'] = self::plotKey($v['plot_no']);
            $v['block'] = $block;
            foreach (['size_value', 'width', 'length'] as $k) {
                if (is_numeric($v[$k] ?? null)) {
                    $v[$k] = (string) round((float) $v[$k], 2);
                }
            }
            unset($v['sr_no'], $v['plot_count'], $v['area_sqm']);   // worked out again from the row
            $table[] = $v;
        }

        return $table;
    }

    /**
     * Plot rows ready to insert from a reviewed table (see sheetTable), and the changes to plots already saved
     * (rows carrying their `id`, as the edit form lists them). Nothing is saved.
     *
     * @param list<array<string,mixed>> $table
     * @return array{rows:list<array>,updates:array<int,array>,dupes:int,errors:list<string>}
     */
    public function plotsFromTable(int $projectId, array $table): array
    {
        $saved = array_column($this->where('project_id', $projectId)->findAll(), null, 'id');
        $existing = array_flip(array_map([self::class, 'plotKey'], array_column($saved, 'plot_no')));
        $updates = [];
        $phaseId = $projectId > 0 ? $this->defaultPhaseId($projectId) : null;
        $rows = [];
        $errors = [];
        $dupes = 0;
        $inFile = [];
        foreach (array_values($table) as $n => $v) {
            $val = static fn (string $key): string => trim((string) ($v[$key] ?? ''));
            $savedId = (int) ($v['id'] ?? 0);
            if ($savedId > 0) {
                if (!isset($saved[$savedId])) {
                    $errors[] = 'Row ' . ($n + 1) . ': that saved plot is no longer in this project. Reload the page.';
                    continue;
                }
                $v['plot_no'] = $saved[$savedId]['plot_no'];   // a saved plot keeps its number
            }
            $plotNo = self::plotKey($val('plot_no'));
            $line = 'Row ' . ($n + 1) . ($plotNo !== '' ? " (plot {$plotNo})" : '');
            $size = $val('size_value');
            if ($plotNo === '' || mb_strlen($plotNo) > 50) {
                $errors[] = "{$line}: enter a plot number (up to 50 characters).";
                continue;
            }
            if (!is_numeric($size) || (float) $size <= 0) {
                $errors[] = "{$line}: enter an area above 0.";
                continue;
            }
            if (isset($inFile[$plotNo])) {
                $errors[] = "{$line}: this plot number is in the list twice.";
                continue;
            }
            foreach (['width' => 'width', 'length' => 'length'] as $k => $label) {
                if ($val($k) !== '' && (!is_numeric($val($k)) || (float) $val($k) < 0)) {
                    $errors[] = "{$line}: the {$label} must be a number.";
                    continue 2;
                }
            }
            $inFile[$plotNo] = true;
            if ($savedId > 0) {
                // a saved plot: its sheet details follow the list; its area only while nobody has bought or held it
                $was = $saved[$savedId];
                if (abs((float) $was['size_value'] - (float) $size) > 0.004 && $was['status'] !== 'available') {
                    $errors[] = "{$line}: this plot is {$was['status']}, so its area cannot change.";
                    continue;
                }
                $facing = ucfirst(strtolower($val('facing')));
                $set = [
                    'block'      => mb_substr($val('block'), 0, 20) ?: null,
                    'size_value' => round((float) $size, 2),
                    'width_ft'   => $val('width') !== '' ? round((float) $val('width'), 2) : null,
                    'length_ft'  => $val('length') !== '' ? round((float) $val('length'), 2) : null,
                    'remark'     => mb_substr($val('remark'), 0, 255) ?: null,
                    'facing'     => mb_substr($facing, 0, 30) ?: null,
                ];
                // the sides only when they read differently from what is saved (keeps sides traced from the map)
                if (self::sheetSides($was) != ['front' => $val('front'), 'north' => $val('north'), 'south' => $val('south'), 'back' => $val('back')]
                    || ucfirst(strtolower((string) $was['facing'])) !== $facing) {
                    $set += self::sideColumns($facing, $val('front'), $val('north'), $val('south'), $val('back'));
                }
                // only what changed; an untouched saved plot is not written at all
                $set = array_filter($set, static fn ($v, $k) => (string) ($was[$k] ?? '') !== (string) ($v ?? '')
                    && !(is_numeric($was[$k] ?? null) && is_numeric($v) && abs((float) $was[$k] - (float) $v) < 0.0001), ARRAY_FILTER_USE_BOTH);
                if ($set !== []) {
                    $updates[$savedId] = $set;
                }
                continue;
            }
            if (isset($existing[$plotNo])) {
                $dupes++;
                continue;
            }
            $corner = strtolower($val('is_corner'));
            $plc    = strtolower($val('plc_type'));
            $facing = ucfirst(strtolower($val('facing')));
            $row = [
                'project_id'       => $projectId,
                'plot_no'          => $plotNo,
                'block'            => mb_substr($val('block'), 0, 20) ?: null,
                'khasra_no'        => mb_substr($val('khasra_no'), 0, 100) ?: null,
                'size_value'       => round((float) $size, 2),
                'width_ft'         => $val('width') !== '' ? round((float) $val('width'), 2) : null,
                'length_ft'        => $val('length') !== '' ? round((float) $val('length'), 2) : null,
                'remark'           => mb_substr($val('remark'), 0, 255) ?: null,
                'facing'           => mb_substr($facing, 0, 30) ?: null,
                'is_corner'        => in_array($corner, ['1', 'y', 'yes', 'true'], true) ? 1 : 0,
                'plc_type'         => in_array($plc, self::PLC_TYPES, true) ? $plc : 'none',
                'status'           => 'available',
                'release_phase_id' => $phaseId,
            ];
            if (array_key_exists('front', $v) || array_key_exists('back', $v)) {
                $row += self::sideColumns($facing, $val('front'), $val('north'), $val('south'), $val('back'));
            }
            $rows[] = $row;
        }

        return ['rows' => $rows, 'updates' => $updates, 'dupes' => $dupes, 'errors' => $errors];
    }

    /**
     * A project's saved plots as rows of the plot list on the edit form (sheet order; see plotsFromTable).
     *
     * @return list<array<string,mixed>>
     */
    public function sheetRowsForProject(int $projectId): array
    {
        $out = [];
        foreach ($this->where('project_id', $projectId)->orderBy('id', 'ASC')->findAll() as $p) {
            $num = static fn ($v): string => ($v === null || $v === '') ? '' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
            $out[] = ['id' => (int) $p['id'], 'status' => $p['status'], 'block_range' => '', 'plot_no' => $p['plot_no'],
                'remark' => (string) ($p['remark'] ?? ''), 'block' => (string) ($p['block'] ?? ''),
                'width' => $num($p['width_ft'] ?? null), 'length' => $num($p['length_ft'] ?? null), 'size_value' => $num($p['size_value']),
                'facing' => (string) ($p['facing'] ?? '')] + self::sheetSides($p);
        }

        return $out;
    }

    /**
     * The plot sheet's Front / North Side / South Side / Back Side as the plot's side columns. Sides are seen from
     * the road: an East-facing plot has north on its right, a West-facing one on its left.
     */
    public static function sideColumns(string $facing, string $front, string $north, string $south, string $back): array
    {
        $sides = ['front' => $front, 'rear' => $back];
        if ($facing === 'East') {
            $sides += ['right' => $north, 'left' => $south];
        } elseif ($facing === 'West') {
            $sides += ['left' => $north, 'right' => $south];
        }
        $out = [];
        foreach (self::SIDES as $sd) {
            [$out["side_{$sd}_type"], $out["side_{$sd}_ref"], $out["side_{$sd}_width_ft"]] = self::sideCell($sides[$sd] ?? '');
        }
        $out['sides_source'] = 'manual';

        return $out;
    }

    /**
     * A saved plot's sides written back the way the plot sheet writes them (Front, Noth Side, South Side, Back Side);
     * the reverse of sideColumns().
     *
     * @return array{front:string,north:string,south:string,back:string}
     */
    public static function sheetSides(array $p): array
    {
        $text = static fn (string $sd): string => self::sideText($p, $sd);
        $facing = ucfirst(strtolower((string) ($p['facing'] ?? '')));
        [$north, $south] = match ($facing) {
            'East'  => [$text('right'), $text('left')],
            'West'  => [$text('left'), $text('right')],
            default => ['', ''],
        };

        return ['front' => $text('front'), 'north' => $north, 'south' => $south, 'back' => $text('rear')];
    }

    /** One side of a saved plot as the sheet writes it: "Road 30 Ft", "Boundary Wall", a neighbour's plot no. */
    public static function sideText(array $p, string $sd): string
    {
        $type = (string) ($p["side_{$sd}_type"] ?? '');
        $ref  = trim((string) ($p["side_{$sd}_ref"] ?? ''));
        $w    = $p["side_{$sd}_width_ft"] ?? null;

        return match ($type) {
            'road'          => 'Road' . ($w !== null && $w !== '' ? ' ' . rtrim(rtrim(number_format((float) $w, 2, '.', ''), '0'), '.') . ' Ft' : ''),
            'boundary_wall' => 'Boundary Wall',
            ''              => '',
            default         => $ref !== '' ? $ref : (self::SIDE_TYPES[$type] ?? ''),
        };
    }

    /** "112 A" and "112A" are the same plot. */
    public static function plotKey(string $no): string
    {
        return (string) preg_replace('/^(\d+)\s+([A-Za-z])$/', '$1$2', (string) preg_replace('/\s+/', ' ', trim($no)));
    }

    /**
     * One side cell of the area sheet: "Road 30 Ft", "Boundry Wall", a park / open space, or a neighbour's plot no.
     *
     * @return array{0:?string,1:?string,2:?float} type, reference, road width (ft)
     */
    public static function sideCell(string $v): array
    {
        $v = trim($v);
        if ($v === '') {
            return [null, null, null];
        }
        if (preg_match('/^road\b/i', $v)) {
            return ['road', null, preg_match('/(\d+(?:\.\d+)?)/', $v, $m) ? (float) $m[1] : null];
        }
        if (preg_match('/^bound\w*\s*wall/i', $v)) {
            return ['boundary_wall', null, null];
        }
        if (preg_match('/park|green/i', $v)) {
            return ['park', mb_substr($v, 0, 100), null];
        }
        if (preg_match('/open/i', $v)) {
            return ['open_space', mb_substr($v, 0, 100), null];
        }
        if (preg_match('/^\d/', $v)) {
            return ['plot', mb_substr(self::plotKey($v), 0, 100), null];
        }

        return ['other', mb_substr($v, 0, 100), null];
    }

    /** @return list<list<string>>|string */
    private static function csvRows(string $path)
    {
        $fh = fopen($path, 'r');
        if ($fh === false) {
            return 'Could not read the uploaded file.';
        }
        $rows = [];
        while (($r = fgetcsv($fh)) !== false) {
            $rows[] = $r;
        }
        fclose($fh);
        if (isset($rows[0][0])) {
            $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $rows[0][0]);
        }

        return $rows;
    }

    /**
     * The first worksheet of an .xlsx as rows of cell text (cached formula results, not formulas).
     *
     * @return list<list<string>>|string
     */
    public static function xlsxRows(string $path)
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return 'Could not open that Excel file. Save it as .xlsx or CSV and try again.';
        }
        $strings = [];
        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            foreach (simplexml_load_string($xml)->si as $si) {
                $t = '';
                foreach ($si->xpath('.//*[local-name()="t"]') as $part) {
                    $t .= (string) $part;
                }
                $strings[] = $t;
            }
        }
        // shortcut: reads sheet1 (the first sheet as saved); follow workbook.xml rels if a file ever puts data elsewhere
        $xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($xml === false) {
            return 'That Excel file has no worksheet.';
        }
        $rows = [];
        foreach (simplexml_load_string($xml)->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                $col = 0;
                foreach (str_split((string) preg_replace('/\d/', '', (string) $c['r'])) as $ch) {
                    $col = $col * 26 + ord($ch) - 64;
                }
                $type = (string) $c['t'];
                $v = $type === 'inlineStr' ? (string) $c->is->t : (string) $c->v;
                $cells[$col - 1] = $type === 's' ? ($strings[(int) $v] ?? '') : $v;
            }
            $line = [];
            for ($i = 0, $max = $cells === [] ? -1 : max(array_keys($cells)); $i <= $max; $i++) {
                $line[] = $cells[$i] ?? '';
            }
            $rows[] = $line;
        }

        return $rows;
    }

    /** How many plots in this project are not in any phase (i.e. withheld). */
    public function unassignedCount(int $projectId): int
    {
        return (int) $this->db->table($this->table)
            ->where('project_id', $projectId)
            ->where('release_phase_id IS NULL', null, false)
            ->countAllResults();
    }

    /**
     * Expand a plot selector into concrete plot numbers.
     *
     * Accepts comma-separated tokens, each either a single plot number
     * ("214", "113-A", "S-01") or a numeric range ("1-120"). Ranges only span
     * plain numbers; lettered sub-plots must be named individually so nobody
     * accidentally releases 113-A..F by typing 112-114.
     *
     * @return array{nos:string[],unknown:string[]}
     */
    public function expandSelector(int $projectId, string $selector): array
    {
        $have = array_column(
            $this->select('plot_no')->where('project_id', $projectId)->findAll(), 'plot_no'
        );
        $haveSet = array_flip($have);

        $nos = [];
        $unknown = [];
        foreach (preg_split('/[,\n]+/', $selector) as $tok) {
            $tok = trim($tok);
            if ($tok === '') {
                continue;
            }
            if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $tok, $m)) {
                [$a, $b] = [(int) $m[1], (int) $m[2]];
                if ($a > $b) { [$a, $b] = [$b, $a]; }
                $hit = false;
                for ($i = $a; $i <= $b; $i++) {
                    if (isset($haveSet[(string) $i])) { $nos[(string) $i] = true; $hit = true; }
                }
                if (!$hit) { $unknown[] = $tok; }
                continue;
            }
            if (isset($haveSet[$tok])) {
                $nos[$tok] = true;
            } else {
                $unknown[] = $tok;
            }
        }

        // array_keys() hands back INTEGERS for numeric-looking keys, and an int
        // bound against a VARCHAR makes MySQL cast the column to a number — so
        // '112-A' would equal 112 and a "1-120" range would silently sweep in
        // every lettered sub-plot. Force strings so comparison stays textual.
        return ['nos' => array_map('strval', array_keys($nos)), 'unknown' => $unknown];
    }

    /**
     * Put plots into a phase (or take them out when $phaseId is null).
     * Committed plots are never re-assigned — their sale is already tied to the
     * phase they were sold under.
     *
     * @return array{moved:int,locked:array}
     */
    public function assignToPhase(int $projectId, array $plotNos, ?int $phaseId): array
    {
        if (empty($plotNos)) {
            return ['moved' => 0, 'locked' => []];
        }

        // Defence in depth: bind plot numbers as strings so MySQL never coerces
        // the VARCHAR column to a number (which would match '112-A' against 112).
        $plotNos = array_map('strval', $plotNos);

        $locked = array_column(
            $this->select('plot_no')->where('project_id', $projectId)
                 ->whereIn('plot_no', $plotNos)
                 ->whereIn('status', self::COMMITTED)->findAll(),
            'plot_no'
        );

        $this->db->table($this->table)
            ->where('project_id', $projectId)
            ->whereIn('plot_no', $plotNos)
            ->whereNotIn('status', self::COMMITTED)
            ->update(['release_phase_id' => $phaseId]);

        return ['moved' => $this->db->affectedRows(), 'locked' => $locked];
    }

    /**
     * Open or close a phase. Opening is refused while any plot in it still has
     * a provisional area — pricing is area x rate, so an unconfirmed area must
     * never reach a buyer.
     *
     * @return array{ok:bool,error:?string}
     */
    public function setPhaseOpen(int $projectId, int $phaseId, bool $open): array
    {
        $ph = $this->db->table('project_release_phases')
            ->where('id', $phaseId)->where('project_id', $projectId)->get()->getRowArray();
        if (!$ph) {
            return ['ok' => false, 'error' => 'Phase not found.'];
        }

        if ($open) {
            $prov = (int) $this->db->table($this->table)
                ->where('release_phase_id', $phaseId)->where('size_is_provisional', 1)
                ->countAllResults();
            if ($prov > 0) {
                return ['ok' => false, 'error' => "Cannot open “{$ph['name']}”: {$prov} plot(s) in it still have a "
                    . 'provisional area. Price is area × rate, so download the schedule template below, fill in the '
                    . 'confirmed areas and upload it from Map & Schedule.'];
            }
            $n = (int) $this->db->table($this->table)->where('release_phase_id', $phaseId)->countAllResults();
            if ($n === 0) {
                return ['ok' => false, 'error' => "Cannot open “{$ph['name']}”: it has no plots in it yet."];
            }
        }

        $this->db->table('project_release_phases')->where('id', $phaseId)->update([
            'is_open'   => $open ? 1 : 0,
            'opened_at' => $open ? date('Y-m-d H:i:s') : $ph['opened_at'],
        ]);

        return ['ok' => true, 'error' => null];
    }

    /** Marker written into placeholder side data so it can be found and removed. */
    public const PLACEHOLDER_REF = 'TEST placeholder';

    /**
     * TESTING ONLY — describe every still-undescribed side with an obvious
     * stand-in, so the sides UI can be exercised before real survey data.
     *
     * The front gets a nominal road, the rest a boundary; every one is stamped
     * with PLACEHOLDER_REF so `clearPlaceholderSides()` can strip them and
     * nobody mistakes them for surveyed fact.
     */
    public function fillPlaceholderSides(int $projectId): int
    {
        $filled = 0;
        $rows = $this->select('id, side_front_type, side_rear_type, side_left_type, side_right_type')
            ->where('project_id', $projectId)->findAll();

        foreach ($rows as $r) {
            $set = [];
            foreach (self::SIDES as $side) {
                if ($r["side_{$side}_type"] !== null) {
                    continue;                       // already described — leave it
                }
                $isFront = $side === 'front';
                $set["side_{$side}_type"] = $isFront ? 'road' : 'boundary_wall';
                $set["side_{$side}_ref"]  = self::PLACEHOLDER_REF;
                $set["side_{$side}_width_ft"] = $isFront ? 30.0 : null;
                $filled++;
            }
            if (!empty($set)) {
                $this->db->table($this->table)->where('id', $r['id'])->update($set);
            }
        }

        return $filled;
    }

    /** Remove anything written by fillPlaceholderSides(); real data is untouched. */
    public function clearPlaceholderSides(int $projectId): int
    {
        $cleared = 0;
        foreach (self::SIDES as $side) {
            $this->db->table($this->table)
                ->where('project_id', $projectId)
                ->where("side_{$side}_ref", self::PLACEHOLDER_REF)
                ->update([
                    "side_{$side}_type"     => null,
                    "side_{$side}_ref"      => null,
                    "side_{$side}_width_ft" => null,
                ]);
            $cleared += $this->db->affectedRows();
        }

        return $cleared;
    }

    /**
     * Load traced layout geometry (scripts/trace_layout_pdf.py output) into a
     * project: upsert the map frame, then match each unit to a plot by number.
     *
     * Existing plots keep their identity — only geometry is refreshed. A plot's
     * SIZE is only touched when $updateSizes is on AND the plot is still
     * available, because a committed plot's size is what its buyer was billed.
     *
     * Pass $apply = false for a dry run: the report is identical, nothing is
     * written.
     *
     * @return array{ok:bool,error:?string,create:int,update:int,resize:int,
     *               locked:array,orphans:array,total:int}
     */
    public function importMapGeometry(int $projectId, array $payload, bool $apply, bool $updateSizes): array
    {
        $fail = static fn(string $m) => ['ok' => false, 'error' => $m, 'create' => 0, 'update' => 0,
                                         'resize' => 0, 'locked' => [], 'orphans' => [], 'total' => 0];

        if ($projectId <= 0) {
            return $fail('No project selected.');
        }
        if (($payload['format'] ?? '') !== 'gsipl.plotmap/1') {
            return $fail('Unrecognised file. Expected a map file produced by scripts/trace_layout_pdf.py.');
        }
        $units = $payload['units'] ?? [];
        if (!is_array($units) || empty($units)) {
            return $fail('That map file contains no plots.');
        }
        $vb = $payload['view_box'] ?? null;
        if (!is_array($vb) || count($vb) !== 4) {
            return $fail('That map file has no valid view_box.');
        }

        // Duplicate numbers would make plots unaddressable — refuse the whole file.
        $seen = [];
        foreach ($units as $u) {
            $no = trim((string) ($u['plot_no'] ?? ''));
            if ($no === '') {
                return $fail('The map file contains a unit with no plot number.');
            }
            if (isset($seen[$no])) {
                return $fail("The map file lists plot {$no} more than once.");
            }
            $seen[$no] = true;
        }

        $existing = [];
        foreach ($this->select('id, plot_no, status, size_value')->where('project_id', $projectId)->findAll() as $p) {
            $existing[$p['plot_no']] = $p;
        }

        $create = $update = $resize = 0;
        $locked = [];
        $inserts = [];

        foreach ($units as $u) {
            $no   = trim((string) $u['plot_no']);
            $poly = trim((string) ($u['poly'] ?? ''));
            $lab  = $u['label'] ?? [null, null];
            $area = isset($u['area_sqyd']) ? (float) $u['area_sqyd'] : null;
            $kind = ($u['kind'] ?? 'plot') === 'shop' ? 'shop' : 'plot';

            if (!isset($existing[$no])) {
                $create++;
                $inserts[] = [
                    'project_id'          => $projectId,
                    'plot_no'             => mb_substr($no, 0, 50),
                    'plot_kind'           => $kind,
                    'size_value'          => $area ?? 0.01,
                    'size_is_provisional' => $area !== null ? 1 : 0,
                    'status'              => 'available',
                    'map_poly'            => $poly,
                    'map_label_x'         => $lab[0] ?? null,
                    'map_label_y'         => $lab[1] ?? null,
                ];
                continue;
            }

            $row  = $existing[$no];
            $set  = ['map_poly' => $poly, 'map_label_x' => $lab[0] ?? null,
                     'map_label_y' => $lab[1] ?? null, 'plot_kind' => $kind];
            $committed = $row['status'] !== 'available';

            if ($updateSizes && $area !== null) {
                if ($committed) {
                    $locked[] = $no;                       // size stays as billed
                } elseif (abs((float) $row['size_value'] - $area) > 0.005) {
                    $set['size_value']          = $area;
                    $set['size_is_provisional'] = 1;
                    $resize++;
                }
            }
            $update++;
            if ($apply) {
                $this->db->table($this->table)->where('id', $row['id'])->update($set);
            }
        }

        // Plots already in the system that the new plan does not mention.
        $orphans = array_values(array_diff(array_keys($existing), array_keys($seen)));

        if ($apply) {
            if (!empty($inserts)) {
                $this->insertBatch($inserts);
            }
            $this->db->table('project_maps')->where('project_id', $projectId)->delete();
            $this->db->table('project_maps')->insert([
                'project_id'  => $projectId,
                'view_x'      => (float) $vb[0],
                'view_y'      => (float) $vb[1],
                'view_w'      => (float) $vb[2],
                'view_h'      => (float) $vb[3],
                'ft_per_unit' => (float) ($payload['ft_per_unit'] ?? 1),
                'base_svg'    => (string) ($payload['base_svg'] ?? ''),
                'source_note' => mb_substr((string) ($payload['source'] ?? 'Imported layout'), 0, 255),
            ]);
            $this->syncProjectTotals($projectId);
        }

        return ['ok' => true, 'error' => null, 'create' => $create, 'update' => $update,
                'resize' => $resize, 'locked' => $locked, 'orphans' => $orphans,
                'total' => count($units)];
    }

    /** Drop a project's layout map (geometry on the plots is left intact). */
    public function removeMap(int $projectId): void
    {
        if ($projectId > 0) {
            $this->db->table('project_maps')->where('project_id', $projectId)->delete();
        }
    }

    /**
     * Apply the OFFICIAL plot schedule: set each plot's authoritative area and
     * clear the "provisional" flag, so the project becomes safe to sell.
     *
     * Every row is cross-checked against the size already held (which for a
     * traced project is measured off the drawing). Anything differing by more
     * than $tolPct is reported — that is how a transcription error in either
     * the schedule or the drawing gets caught before it becomes a wrong invoice.
     *
     * @param array $rows  [ ['plot_no'=>string,'size_value'=>float], ... ]
     * If the sheet also carries `side_*` / `facing` columns those are applied
     * too — they describe surroundings rather than price, so they are safe to
     * update even on a sold plot.
     *
     * @return array{ok:bool,error:?string,updated:int,unchanged:int,sides:int,
     *               locked:array,unknown:array,mismatch:array,missing:array}
     */
    public function importSchedule(int $projectId, array $rows, bool $apply, float $tolPct = 2.0): array
    {
        $fail = static fn(string $m) => ['ok' => false, 'error' => $m, 'updated' => 0, 'unchanged' => 0,
                                         'locked' => [], 'unknown' => [], 'mismatch' => [], 'missing' => []];
        if ($projectId <= 0) {
            return $fail('No project selected.');
        }
        if (empty($rows)) {
            return $fail('No usable rows found in that file.');
        }

        $existing = [];
        foreach ($this->select('id, plot_no, status, size_value, size_is_provisional')
                      ->where('project_id', $projectId)->findAll() as $p) {
            $existing[$p['plot_no']] = $p;
        }

        $updated = $unchanged = $sides = 0;
        $locked = $unknown = $mismatch = [];
        $touched = [];

        foreach ($rows as $r) {
            $no   = trim((string) ($r['plot_no'] ?? ''));
            $size = (float) ($r['size_value'] ?? 0);
            if ($no === '' || $size <= 0) {
                continue;
            }
            if (!isset($existing[$no])) {
                $unknown[] = $no;
                continue;
            }
            $row = $existing[$no];
            $touched[$no] = true;
            $was = (float) $row['size_value'];

            if ($was > 0) {
                $diff = abs($size - $was) / $was * 100;
                if ($diff > $tolPct) {
                    $mismatch[] = ['plot_no' => $no, 'was' => round($was, 2),
                                   'now' => round($size, 2), 'diff' => round($diff, 1)];
                }
            }

            // Side attributes, when the sheet carries them. These are safe to
            // apply even on a sold plot — they describe surroundings, not price.
            $sideSet = [];
            $validTypes = array_keys(self::SIDE_TYPES);
            if (array_key_exists('facing', $r) && $r['facing'] !== '') {
                $sideSet['facing'] = mb_substr((string) $r['facing'], 0, 30);
            }
            foreach (self::SIDES as $sd) {
                if (array_key_exists("side_{$sd}_type", $r)) {
                    $t = strtolower(trim((string) $r["side_{$sd}_type"]));
                    $sideSet["side_{$sd}_type"] = in_array($t, $validTypes, true) ? $t : null;
                }
                if (array_key_exists("side_{$sd}_ref", $r)) {
                    $v = trim((string) $r["side_{$sd}_ref"]);
                    $sideSet["side_{$sd}_ref"] = $v !== '' ? mb_substr($v, 0, 100) : null;
                }
                if (array_key_exists("side_{$sd}_width_ft", $r)) {
                    $w = trim((string) $r["side_{$sd}_width_ft"]);
                    $sideSet["side_{$sd}_width_ft"] = ($w !== '' && is_numeric($w)) ? (float) $w : null;
                }
            }
            if (!empty($sideSet)) {
                $sideSet['sides_source'] = 'manual';
                $sides++;
                if ($apply) {
                    $this->db->table($this->table)->where('id', $row['id'])->update($sideSet);
                }
            }

            if ($row['status'] !== 'available') {
                // Already sold/held at the old size — changing it would restate
                // an invoice. Report it and move on.
                if (abs($was - $size) > 0.005) {
                    $locked[] = ['plot_no' => $no, 'status' => $row['status'],
                                 'was' => round($was, 2), 'schedule' => round($size, 2)];
                }
                continue;
            }

            if (abs($was - $size) <= 0.005 && (int) $row['size_is_provisional'] === 0) {
                $unchanged++;
                continue;
            }
            $updated++;
            if ($apply) {
                $this->db->table($this->table)->where('id', $row['id'])
                    ->update(['size_value' => $size, 'size_is_provisional' => 0]);
            }
        }

        $missing = array_values(array_diff(array_keys($existing), array_keys($touched)));

        if ($apply) {
            $this->syncProjectTotals($projectId);
        }

        return ['ok' => true, 'error' => null, 'updated' => $updated, 'unchanged' => $unchanged,
                'sides' => $sides, 'locked' => $locked, 'unknown' => $unknown,
                'mismatch' => $mismatch, 'missing' => $missing];
    }

    /**
     * The map frame for a project (viewBox + drawing scale). `base_svg` is
     * deliberately NOT selected here — it is ~117 KB and is served separately,
     * cached, by the basemap endpoint.
     */
    public function mapForProject(int $projectId): ?array
    {
        if ($projectId <= 0) {
            return null;
        }

        return $this->db->table('project_maps')
            ->select('project_id, view_x, view_y, view_w, view_h, ft_per_unit, source_note')
            ->where('project_id', $projectId)
            ->get()->getRowArray();
    }

    /** Just the base linework (roads + site boundary) for the map. */
    public function baseSvgForProject(int $projectId): string
    {
        if ($projectId <= 0) {
            return '';
        }
        $row = $this->db->table('project_maps')->select('base_svg')
            ->where('project_id', $projectId)->get()->getRowArray();

        return (string) ($row['base_svg'] ?? '');
    }

    /**
     * Every plot that has map geometry, with only the fields the map needs.
     * Expired holds are reclaimed first so the colours reflect reality.
     */
    public function plotsForMap(int $projectId): array
    {
        if ($projectId <= 0) {
            return [];
        }
        $this->reclaimExpiredHolds($projectId);

        return $this->db->table($this->table)
            ->select('id, plot_no, plot_kind, size_value, size_is_provisional, status, block, khasra_no, facing, is_corner, '
                     . 'side_front_type, side_front_ref, side_front_width_ft, '
                     . 'side_rear_type, side_rear_ref, side_rear_width_ft, '
                     . 'side_left_type, side_left_ref, side_left_width_ft, '
                     . 'side_right_type, side_right_ref, side_right_width_ft, '
                     . 'map_poly, map_label_x, map_label_y')
            ->where('project_id', $projectId)
            ->where('map_poly IS NOT NULL', null, false)
            ->where('map_poly !=', '')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Re-reconcile the project's headline totals to the actual plotted area.
     *
     * For a plot project a "unit" IS a square yard, so
     * `projects.project_size = projects.total_units = SUM(size_value)` — the same
     * invariant the Nova Grid seed established. Any inventory change must restore
     * it or pricing and the khasra allocation drift out of sync.
     *
     * The single-khasra row is synced too; projects with several khasras are left
     * alone (the split is a manual allocation decision).
     */
    /** SQL: how many of a plot's four sides are roads. */
    // null-safe (<=>, COALESCE): an unrecorded side counts as "not a road", never NULL
    public const ROAD_SIDES_SQL = "((side_front_type <=> 'road') + (side_rear_type <=> 'road') + (side_left_type <=> 'road') + (side_right_type <=> 'road'))";

    /** SQL: the plot is on a road wider than 30 ft (Triple PLC). */
    public const WIDE_ROAD_SQL = "((side_front_type <=> 'road' AND COALESCE(side_front_width_ft, 0) > 30) OR (side_rear_type <=> 'road' AND COALESCE(side_rear_width_ft, 0) > 30)"
        . " OR (side_left_type <=> 'road' AND COALESCE(side_left_width_ft, 0) > 30) OR (side_right_type <=> 'road' AND COALESCE(side_right_width_ft, 0) > 30))";

    /** PLC kinds a plot can carry. */
    public const PLC_TYPES = ['single', 'double', 'triple'];

    /**
     * SQL: how many of the four PLC conditions a plot meets — corner (roads on 2+ sides), facing a park, on a road
     * wider than 30 ft, east facing. 1 = Single PLC, 2 = Double, 3 or 4 = Triple.
     */
    public const PLC_POINTS_SQL = "((" . self::ROAD_SIDES_SQL . " >= 2)"
        . " + ((side_front_type <=> 'park') OR (side_rear_type <=> 'park') OR (side_left_type <=> 'park') OR (side_right_type <=> 'park'))"
        . " + (" . self::WIDE_ROAD_SQL . ")"
        . " + (LOWER(COALESCE(facing, '')) = 'east'))";

    /** SQL: the plot has its sides or facing recorded (a plot without them keeps the PLC set by hand). */
    public const PLC_KNOWN_SQL = "(side_front_type IS NOT NULL OR side_rear_type IS NOT NULL OR side_left_type IS NOT NULL OR side_right_type IS NOT NULL OR facing IS NOT NULL AND facing <> '')";

    /**
     * PLC from the plot's sides and facing: one of the four conditions (corner, park facing, road wider than 30 ft,
     * east facing) = Single, two = Double, three or four = Triple, none = no PLC. Plots with no sides / facing on
     * record keep what was set by hand. Runs after every save / import of plots (syncProjectTotals); returns the
     * plots changed.
     */
    public function derivePlc(int $projectId = 0): int
    {
        if (! $this->db->fieldExists('side_front_type', $this->table)) {
            return 0;
        }
        $b = $this->db->table($this->table)->where(self::PLC_KNOWN_SQL, null, false)
            ->set('plc_type', "CASE " . self::PLC_POINTS_SQL . " WHEN 0 THEN 'none' WHEN 1 THEN 'single' WHEN 2 THEN 'double' ELSE 'triple' END", false);
        if ($projectId > 0) {
            $b->where('project_id', $projectId);
        }
        $b->update();

        return $this->db->affectedRows();
    }

    public function syncProjectTotals(int $projectId): float
    {
        if ($projectId <= 0) {
            return 0.0;
        }
        $this->derivePlc($projectId);   // two-road plots carry Single PLC

        $area = (float) ($this->db->table($this->table)
            ->selectSum('size_value', 'a')
            ->where('project_id', $projectId)
            ->get()->getRow()->a ?? 0);

        $this->db->table('projects')
            ->where('id', $projectId)
            ->update(['project_size' => $area, 'total_units' => $area]);

        // `units_available` is a GENERATED column (total_units - units_sold) —
        // MySQL rejects any attempt to write it, so only total_units is set.
        $khasras = $this->db->table('project_khasra_details')->where('project_id', $projectId)->get()->getResultArray();
        if (count($khasras) === 1) {
            $this->db->table('project_khasra_details')
                ->where('id', $khasras[0]['id'])
                ->update(['total_units' => $area]);
        }

        return $area;
    }
}
