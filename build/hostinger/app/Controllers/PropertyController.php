<?php

namespace App\Controllers;
use CodeIgniter\I18n\Time;

use App\Models\PropertyModel;
use App\Models\PropertyDataTableModel;
use App\Models\SaleModel;
use App\Models\ProjectModel;
use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Models\RegistryDateModel;
use App\Models\SettingModel;
use App\Services\ProjectPricingService;
use App\Services\RefundService;

class PropertyController extends BaseController
{
    protected $propertyModel;
    protected $propertyDataModel;
    protected $saleModel;
    protected $projectModel;
    protected $userModel;
    protected $paymentModel;
    protected $registryDateModel;
    protected $settingModel;

    public function __construct()
    {
        $this->propertyModel = new PropertyModel();
        $this->propertyDataModel = new PropertyDataTableModel();
        $this->saleModel = new SaleModel();
        $this->projectModel = new ProjectModel();
        $this->userModel = new UserModel();
        $this->paymentModel = new PaymentModel();
        $this->registryDateModel = new RegistryDateModel();
        $this->settingModel = new SettingModel();
    }

    /**
     * Display all properties with final calculated prices
     */
    public function index()
    {
        $properties = $this->propertyModel->findAll();
        
        foreach ($properties as &$property) {
            $property['final_price'] = $this->propertyModel->getFinalPrice($property['id']);
        }

        $data = [
            'title' => 'Manage Properties',
            'properties' => $properties
        ];

        return view('templates/header', $data)
             . view('properties/index', $data)
             . view('templates/footer');
    }

    /**
     * Purchase Property Page with corrected tiered pricing and availability.
     * Handles the logic for Broker registration status and initial payments.
     */
    /**
     * Current broker registration fee from settings, honouring an explicit 0
     * (free). Only a missing / non-numeric row falls back to the legacy default.
     */
    private function currentBrokerRegFee(): int
    {
        try {
            $val = (new \App\Models\SettingModel())->getSetting('broker_registration_fee');
        } catch (\Throwable $e) {
            return 5100;
        }
        return (is_numeric($val) && (int) $val >= 0) ? (int) $val : 5100;
    }

    public function purchaseProperty()
    {
        $userid = esc(session()->get('user_id'));
        $user = $this->userModel->find($userid);
        if (!$user){
            session()->setFlashdata('error', 'ERROR P01: User Profile Error.');
            return redirect()->to('/dashboard');
        }

        if (!$user['ref_code'] || !$user['sponsor_id']){
            session()->setFlashdata('error', 'ERROR P02: Registration Incomplete.');
            return redirect()->to('/dashboard');
        }

        // Gate: block new purchases when this user already has a pending payment.
        // Controlled by `purchase_with_pending_payment`, which is now resolved
        // PER PROJECT — dues are confined to the project they arose in, so
        // arrears on HYBRID FARMIN must not stop a Nova Grid purchase (owner's
        // decision, 2026-08-03).
        //
        // This page lists every purchasable project at once, so there is no
        // single project to test and the old page-level redirect would block
        // projects the member owes nothing on. The blocked set is computed
        // below, once $projects is loaded, and handed to the view; the
        // authoritative check still runs per project at submit time in
        // PaymentController::createPayment(), initiateGatewayPayment() and
        // PurchaseGatewayService.

        // Logic for first payment: determines if a Broker has paid their
        // registration fee — which gates the "Upgrade to Investor" unit-purchase
        // flow. It must count only an APPROVED registration (a zero-units
        // payment). An abandoned/rejected/new/pending registration row must NOT
        // count, otherwise the broker is wrongly shown the upgrade flow with the
        // unpaid registration fee credited. The server re-enforces this at
        // payment time (hasApprovedBrokerRegistration()).
        $history = $this->paymentModel
            ->where('id_user', $userid)
            ->where('status', 'Approved')
            ->where('sold_units', 0)
            ->first();
        $previous = $history ? 'YES' : 'NO';

        // Broker registration paid but NOT yet approved (New/AVerified/Pending).
        // 'AVerified' = details verified but bank receipt not yet confirmed, so
        // the registration is still under review. Such a broker must neither
        // re-register (avoid double payment) nor upgrade yet — the UI shows an
        // "under review" notice instead.
        $brokerRegPending = false;
        if (!$history) {
            $pendingReg = $this->paymentModel
                ->where('id_user', $userid)
                ->whereIn('status', ['New', 'AVerified', 'Pending'])
                ->where('sold_units', 0)
                ->first();
            $brokerRegPending = (bool) $pendingReg;
        }

        // Get All Projects
        // Only projects OPEN for a new purchase appear in the chooser. Disabled,
        // sold-out and completed projects are hidden here — existing buyers still
        // reach their property, history and dues through their own screens.
        // Only the projects THIS member is allowed to buy. Previously this
        // called purchasableProjects(), which takes no user — so every member
        // saw every active project and could buy any of them.
        $projects = $this->projectModel->purchasableProjectsFor((int) $userid);
        // Projects with shop plots (commercial land) on sale offer a Shop card beside Plot / Housing.
        $plotModel = new \App\Models\ProjectPlotModel();
        foreach ($projects as &$pr) {
            $pr['has_shops'] = in_array($pr['project_type'] ?? '', ['plot', 'both'], true)
                && $plotModel->sellableQuery((int) $pr['id'], 0, (int) $userid)->where('p.plot_kind', 'shop')
                    ->where('(p.house_type_id IS NULL OR p.house_type_id = 0)', null, false)->countAllResults() > 0;
        }
        unset($pr);
        $db = \Config\Database::connect();
        
        foreach($projects as &$project){
            $this->_calculateProjectPricing($project, $db);
            if (in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
                $inventory = new \App\Models\ProjectPlotModel();
                $inventory->reclaimExpiredHolds((int) $project['id']);
                $project['inventory_groups'] = $inventory->inventoryGroups((int) $project['id']);
            }
        }
        unset($project);

        // Which of these projects this member may not buy into right now,
        // because that project blocks on dues AND they owe it money. Keyed by
        // project id, valued with the sale to settle so the view can link
        // straight to Pay Now. Empty for the common case.
        $projSettings      = new \App\Services\ProjectSettingService();
        $blockedProjectIds = [];
        foreach ($projects as $proj) {
            $pid = (int) ($proj['id'] ?? 0);
            if ($pid <= 0 || !$projSettings->getBool('purchase_with_pending_payment', $pid)) {
                continue;
            }
            $pending = $this->paymentModel->getUserPendingPurchase((int)$userid, $pid);
            if ($pending && (float)$pending['balance'] > 0) {
                $blockedProjectIds[$pid] = $pending['sale_id'];
            }
        }

        $data = [
            'title'               => 'Purchase Units',
            'projects'            => $projects,
            'blockedProjects'     => $blockedProjectIds,       // [project_id => sale_id to settle]
            'brokerinvestor'      => $user['broker_investor'], // 'Broker' or 'Investor'
            'previousPurchase'    => $previous,                // 'YES' (approved reg) or 'NO'
            'brokerRegPending'    => $brokerRegPending,        // reg paid, awaiting approval
            // Broker registration fee from settings, honouring 0 (free). When
            // free, the purchase page shows a "complete your profile" CTA
            // instead of a "Pay & Activate" card — nothing is charged.
            'brokerRegFee'        => $this->currentBrokerRegFee(),
            'userId'              => $userid,
            'sponsor'             => session()->get('sponsor'),
            'isPartialPayAllowed' => (int)($user['set_partial_payment'] ?? 0), // 1 = Part Payment tile visible
            // Plan rules from the catalogue, per project — PHASE 3a of
            // PAYMENT_PLANS_DESIGN.md. Every project's rules, not just the
            // selected one: the page switches project without reloading, and
            // keeping the previous project's amounts would show a wrong figure
            // at the moment of purchase. Falls back to the transcription when
            // the catalogue is unseeded, so the page is unchanged either way.
            'planRules'           => (new \App\Services\PlanCatalogueService())
                                        ->rulesForProjects(array_column($projects, 'id')),
            // Houses have their own Full Payment / Milestone plans (Settings > Payment Plans > Houses).
            'planRulesHousing'    => (new \App\Services\PlanCatalogueService())
                                        ->rulesForProjects(array_column($projects, 'id'), \App\Models\PaymentPlanModel::KIND_HOUSING),
            // Commercial Buildings (rental units) have their own plans (Payment Plans > Rental); none = the house plans.
            // Shop plots have their own plans (Payment Plans > Shops); none = the plot plans.
            'planRulesShop'       => (new \App\Services\PlanCatalogueService())
                                        ->rulesForProjects(array_column($projects, 'id'), \App\Models\PaymentPlanModel::KIND_SHOP),
            'planRulesRental'     => (new \App\Services\PlanCatalogueService())
                                        ->rulesForProjects(array_column($projects, 'id'), \App\Models\PaymentPlanModel::KIND_RENTAL),
            // Plots' Staged Plan booking amount (Settings > Payment Plans > Plots), keyed by project.
            'plotStagedBooking'   => (new \App\Services\PlanCatalogueService())
                                        ->plotStagedBookings(array_column($projects, 'id')),
            // Projects booked at a share of the plot price (project setting booking_percent).
            'bookingPercents'     => (new \App\Services\PlanCatalogueService())->bookingPercents(array_column($projects, 'id')),
            // PHASE 3b: which projects render plans from terms rather than from
            // the four hand-written panels. Off by default, so the new renderer
            // can be compared against the old one on a single project before it
            // replaces them everywhere.
            'planGenericRender'   => array_reduce(
                $projects,
                static function (array $carry, array $p) use ($projSettings): array {
                    $carry[(int) $p['id']] = $projSettings->getBool(
                        'plans_generic_renderer', (int) $p['id'], false
                    );
                    return $carry;
                },
                []
            ),
        ];

        (new \App\Models\ProjectPlotModel())->remindBrokerHolds();   // "your plot hold ends soon"

        return view('properties/purchase', $data);
    }

    /**
     * AJAX Helper for individual project data with Step-based Tiers
     */
    /**
     * A member may only read the pricing / inventory of a project they are allowed to buy
     * (project access). Admin and staff screens are not restricted here.
     */
    private function memberProjectDenied(int $projectId)
    {
        if (strtolower((string) session()->get('role_name')) !== 'user') {
            return null;
        }
        $reason = (new \App\Services\ProjectAccessService())->blockReason((int) session()->get('user_id'), $projectId);

        return $reason === null ? null : $this->response->setJSON(['error' => $reason])->setStatusCode(403);
    }

    public function getProject($id = null)
    {
        if ($id === null) {
            $id = $this->request->getUri()->getSegment(3);
        }

        if (empty($id)) {
            return $this->response->setJSON(['error' => 'Project ID is missing'])->setStatusCode(400);
        }

        $project = $this->projectModel->find($id);
        if (!$project) return $this->response->setJSON(['error' => 'Project not found'])->setStatusCode(404);
        if (($denied = $this->memberProjectDenied((int) $project['id'])) !== null) {
            return $denied;
        }

        // Lifecycle gate: this endpoint feeds the PURCHASE screen, so a project
        // that is not open for new purchases must not return buyable pricing.
        $blockReason = $this->projectModel->purchaseBlockReason($project);
        if ($blockReason !== null) {
            return $this->response->setJSON([
                'error'  => $blockReason,
                'status' => $project['status'] ?? 'inactive',
            ])->setStatusCode(409);
        }

        $db = \Config\Database::connect();
        $this->_calculateProjectPricing($project, $db);

        if (isset($project['project_images']) && is_string($project['project_images'])) {
            $project['project_images'] = json_decode($project['project_images'], true);
        }

        // Plot-type projects (e.g. Nova Grid): attach the available plot sizes so
        // the purchase UI can render a plot picker instead of a quantity stepper.
        if (in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            // PLOT-3: expired checkout holds return to inventory before we read it.
            (new \App\Models\ProjectPlotModel())->reclaimExpiredHolds((int) $id);

            // Only SELLABLE plots are offered: released in an open phase, with a
            // confirmed area. Withheld stock stays invisible to buyers.
            // Grouped by BILLABLE units (whole sq.yd), not the raw fractional
            // area: buyers think in whole yards, and a traced plan otherwise
            // yields dozens of near-identical sizes (134.72, 135.12, ...).
            $project['plot_sizes'] = (new \App\Models\ProjectPlotModel())
                ->sellableQuery((int) $id, 0, (int) session()->get('user_id'))
                ->select('ROUND(p.size_value) AS size_value, COUNT(*) AS available', false)
                // a project selling both: a plot the admin made a house is sold as that house, not as a plain plot
                ->where(($project['project_type'] ?? '') === 'both' ? '(p.house_type_id IS NULL OR p.house_type_id = 0)' : '1=1', null, false)
                // Shop: commercial land only; Plot: residential plots only (housing lists its house types instead)
                ->where(self::kindFilter((string) $this->request->getGet('category')), null, false)
                ->groupBy('ROUND(p.size_value)', false)
                ->orderBy('ROUND(p.size_value)', 'ASC', false)
                ->get()->getResultArray();
        }

        // The staged plot plan (when the admin offers one): shares of the basic cost. A Staged Plan the admin
        // disabled (Payment Plans › its card) keeps its stages but is not offered, as the server refuses it too.
        $stagedRow = (new \App\Models\PaymentPlanModel())->currentVersion((int) $id, 'milestone', \App\Models\PaymentPlanModel::KIND_PLOT);
        $project['plot_stages'] = ($stagedRow && (int) $stagedRow['is_active'] === 1)
            ? (new \App\Services\MilestonePlanService())->stagesForProject((int) $id, 'plot') : [];

        // Housing projects: the house types on offer (price = plot + building cost).
        if (in_array($project['project_type'] ?? '', ['housing', 'both'], true)) {
            $plotModel = new \App\Models\ProjectPlotModel();
            $counts = [];
            $bySize = [];
            foreach ($plotModel->sellableQuery((int) $id, 0, (int) session()->get('user_id'))
                ->select('p.house_type_id, ROUND(p.size_value) AS sz, COUNT(*) AS available', false)
                ->groupBy('p.house_type_id, ROUND(p.size_value)', false)->get()->getResultArray() as $c) {
                $counts[(int) $c['house_type_id']] = ($counts[(int) $c['house_type_id']] ?? 0) + (int) $c['available'];
                if ((int) $c['house_type_id'] === 0) {
                    $bySize[(int) $c['sz']] = ($bySize[(int) $c['sz']] ?? 0) + (int) $c['available'];
                }
            }
            $types = [];
            foreach ($plotModel->houseTypesForProject((int) $id) as $t) {
                $units = \App\Models\ProjectPlotModel::billableUnits((float) $t['size_value']);
                $avail = $counts[(int) $t['id']] ?? 0;
                // A project that sells both shares one inventory: any free plot of the house's size can carry it.
                if (($project['project_type'] ?? '') === 'both') {
                    $avail += $bySize[$units] ?? 0;
                }
                if ($avail < 1) {
                    continue;
                }
                $types[] = [
                    'id'            => (int) $t['id'],
                    'name'          => $t['name'],
                    'size'          => $units,
                    'plot_cost'     => (float) $t['plot_cost'],
                    'building_cost' => (float) $t['building_cost'],
                    'total'         => (float) $t['total_cost'],
                    'rate'          => $units > 0 ? (int) round($t['total_cost'] / $units) : 0,
                    'floor_plan'    => !empty($t['floor_plan']) ? base_url($t['floor_plan']) : null,
                    'available'     => $avail,
                    'unit_config'   => $t['unit_config'] ?? null,
                    'construction_area' => $t['construction_area'] ?? null,
                    'plot_dimensions'   => $t['plot_dimensions'] ?? null,
                    'rental_units'  => isset($t['rental_units']) ? (int) $t['rental_units'] : null,
                    'rent_min'      => isset($t['rent_min']) ? (float) $t['rent_min'] : null,
                    'rent_max'      => isset($t['rent_max']) ? (float) $t['rent_max'] : null,
                    'roi_note'      => $t['roi_note'] ?? null,
                    'plot_cost_mode'     => $t['plot_cost_mode'] ?? 'fixed',
                    'plot_rate'          => isset($t['plot_rate']) ? (float) $t['plot_rate'] : null,
                    'building_cost_mode' => $t['building_cost_mode'] ?? 'fixed',
                    'construction_rate'  => isset($t['construction_rate']) ? (float) $t['construction_rate'] : null,
                    'construction_sqft'  => isset($t['construction_sqft']) ? (float) $t['construction_sqft'] : null,
                    'cost_note'          => $t['cost_note'] ?? null,
                    'construction_gst_percent' => isset($t['construction_gst_percent']) ? (float) $t['construction_gst_percent'] : null,
                ];
            }
            // Ready-made house types are off for now: a buyer designs the house on a plot (House builder) instead.
            $project['house_types'] = [];
            $hb = \App\Services\HouseBuilderService::settings($project);
            $project['house_builder'] = \App\Services\HouseBuilderService::enabled($project) ? $hb : null;
            $project['milestones'] = (new \App\Services\MilestonePlanService())->stagesForProject((int) $id);
        }

        return $this->response->setJSON($project);
    }

    /**
     * AJAX: available plots of a given size for a plot-type project.
     * Returns [{id, plot_no, block, size_value}, ...] with status = 'available'.
     */
    /** SQL: the plots a purchase category offers — 'shop' commercial land, 'plot' residential, anything else all. */
    /**
     * AJAX (purchase page, House builder): the price of the house the buyer is designing on a plot, line by line —
     * the same figure checkout charges (ProjectPlotModel::applyHousePricing, via ProjectPricingService::calculate).
     * GET ?plot_id=&house_config={floors, options, extras, floor_plan}
     */
    public function houseQuote($projectId = null)
    {
        $projectId = (int) $projectId;
        $plotId    = (int) $this->request->getGet('plot_id');
        if (($denied = $this->memberProjectDenied($projectId)) !== null) {
            return $denied;
        }
        $project = (new \App\Models\ProjectModel())->find($projectId);
        $plot    = $plotId > 0 ? \Config\Database::connect()->table('project_plots')->select('id')->where('id', $plotId)->where('project_id', $projectId)->get()->getRowArray() : null;
        if (! $project || ! $plot || ! \App\Services\HouseBuilderService::enabled($project)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Choose a plot of this project first.']);
        }
        $calc = (new \App\Services\ProjectPricingService())->calculate($project, $plotId);
        if (empty($calc['house_quote'])) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'This house could not be priced.']);
        }

        return $this->response->setJSON(['quote' => $calc['house_quote'], 'unit_cost' => (float) $calc['current_value_raw']]);
    }

    /**
     * AJAX (purchase page, House builder): the buyer's own floor plan (PDF or image, up to 10 MB), kept privately under
     * writable/ and returned as a token the design carries; checkout keeps it only if it is in this buyer's folder.
     */
    public function houseFloorPlan()
    {
        $file = $this->request->getFile('floor_plan');
        $out  = ['csrf' => csrf_hash()];
        $ext  = $file ? strtolower((string) $file->guessExtension()) : '';
        if (! $file || ! $file->isValid() || $file->getSize() > 10 * 1024 * 1024
            || ! in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true)) {
            return $this->response->setStatusCode(422)->setJSON($out + ['error' => 'Upload the floor plan as a PDF, JPG, PNG or WebP file up to 10 MB.']);
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $file->move(WRITEPATH . 'uploads/house_plans/' . (int) session()->get('user_id'), $name);

        return $this->response->setJSON($out + ['token' => $name, 'name' => $file->getClientName()]);
    }

    private static function kindFilter(string $category): string
    {
        return match ($category) {
            'shop'  => "p.plot_kind = 'shop' AND (p.house_type_id IS NULL OR p.house_type_id = 0)",
            'plot', 'housing' => "p.plot_kind <> 'shop'",   // a house is built on a residential plot
            default => '1=1',
        };
    }

    private function isBroker(): bool
    {
        return (string) session()->get('broker_investor') === 'Broker';
    }

    /** POST properties/hold — a broker holds an available plot for 48 hours (JSON). */
    public function holdPlot()
    {
        $csrf = ['name' => csrf_token(), 'hash' => csrf_hash()];
        if (! $this->isBroker()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Only brokers can hold a property.', 'csrf' => $csrf])->setStatusCode(403);
        }
        $projectId = (int) $this->request->getPost('project_id');
        if (($denied = $this->memberProjectDenied($projectId)) !== null) {
            return $denied;
        }
        $r = (new \App\Models\ProjectPlotModel())->brokerHold($projectId, (int) $this->request->getPost('plot_id'), (int) session()->get('user_id'));

        return $this->response->setJSON([
            'ok'         => $r['ok'],
            'message'    => $r['ok'] ? 'Held for you until ' . date('d M Y, h:i A', strtotime($r['held_until'])) . '.' : $r['error'],
            'held_until' => $r['held_until'],
            'csrf'       => $csrf,
        ]);
    }

    /** POST properties/hold/release — the broker gives a held plot back. */
    public function releaseHold()
    {
        $plots  = new \App\Models\ProjectPlotModel();
        $plotId = (int) $this->request->getPost('plot_id');
        $plot   = $plots->find($plotId);
        $ok     = $this->isBroker() && $plots->brokerRelease($plotId, (int) session()->get('user_id'));
        if (! $ok) {
            return redirect()->to('properties/held')->with('error', 'That hold has already ended.');
        }

        // released: back to Purchase (same project) to choose again
        return redirect()->to('properties/purchase?project=' . (int) ($plot['project_id'] ?? 0))
            ->with('success', 'Hold on plot ' . ($plot['plot_no'] ?? '') . ' released. It is available to everyone again.');
    }

    /** GET properties/held — the broker's Hold Properties page. */
    public function heldProperties()
    {
        if (! $this->isBroker()) {
            return redirect()->to('properties/purchase');
        }
        $plots = new \App\Models\ProjectPlotModel();
        $plots->remindBrokerHolds();

        return view('properties/held', ['title' => 'Hold Properties', 'holds' => $plots->brokerHolds((int) session()->get('user_id'))]);
    }

    /**
     * GET properties/inventory — brokers only: the plot inventory of the projects they may sell,
     * on the admin Inventory sheet in read-only form (no buyer names, no admin tools).
     */
    public function brokerInventory()
    {
        if (! $this->isBroker()) {
            return redirect()->to('properties/purchase');
        }
        $plotModel = new \App\Models\ProjectPlotModel();
        $projects  = array_values(array_filter(
            (new \App\Models\ProjectModel())->purchasableProjectsFor((int) session()->get('user_id')),
            static fn ($p) => in_array($p['project_type'] ?? '', ['plot', 'housing', 'both'], true)
        ));
        $ids       = array_map('intval', array_column($projects, 'id'));
        $projectId = (int) ($this->request->getGet('project_id') ?? 0);
        if (! in_array($projectId, $ids, true)) {
            $projectId = $ids[0] ?? 0;   // a project the broker may not sell falls back to their first one
        }
        $project = null;
        foreach ($projects as $p) {
            if ((int) $p['id'] === $projectId) { $project = $p; }
        }
        if ($projectId > 0) {
            $plotModel->reclaimExpiredHolds($projectId);
        }

        return view('plots/list', [
            'title'    => 'Inventory',
            'broker'   => true,
            'projects' => $projects,
            'project'  => $project,
            'plots'    => $projectId > 0 ? $plotModel->listForAdmin(['project_id' => $projectId]) : [],
            'stats'    => $projectId > 0 ? $plotModel->statsForProject($projectId) : ['by_status' => [], 'total_plots' => 0, 'total_area' => 0],
            'blocks'   => $projectId > 0 ? $plotModel->blocksForProject($projectId) : [],
            'khasras'  => $projectId > 0 ? $plotModel->khasrasForProject($projectId) : [],
            'sizes'    => $projectId > 0 ? $plotModel->sizesForProject($projectId) : [],
            'filters'  => [
                'project_id' => $projectId,
                'status'     => (string) ($this->request->getGet('status') ?? ''),
                'block'      => (string) ($this->request->getGet('block') ?? ''),
                'khasra'     => (string) ($this->request->getGet('khasra') ?? ''),
                'size'       => (string) ($this->request->getGet('size') ?? ''),
                'q'          => (string) ($this->request->getGet('q') ?? ''),
            ],
        ]);
    }

    public function getPlots($projectId = null, $size = null)
    {
        $projectId = (int) $projectId;
        $size      = (int) $size;          // whole sq.yd (billable units)
        if ($projectId <= 0 || $size <= 0) {
            return $this->response->setJSON(['error' => 'projectId and size are required'])->setStatusCode(400);
        }
        if (($denied = $this->memberProjectDenied($projectId)) !== null) {
            return $denied;
        }

        // PLOT-3: reclaim expired holds so abandoned checkouts free their plot.
        (new \App\Models\ProjectPlotModel())->reclaimExpiredHolds($projectId);

        // $size arrives as whole sq.yd (the billable unit), so match on the
        // rounded area — the same rule the buyer was quoted.
        $holder = $this->isBroker() ? (int) session()->get('user_id') : 0;   // a broker's own held plots are theirs to buy
        $q = (new \App\Models\ProjectPlotModel())
            ->sellableQuery($projectId, $holder, (int) session()->get('user_id'))
            ->select("p.id, p.plot_no, p.block, p.khasra_no, p.size_value, p.plc_type, p.facing, p.plot_kind, p.held_until, (p.status = 'held') AS held_by_me", false)
            ->where('ROUND(p.size_value) = ' . (int) $size, null, false);
        // Housing: only the houses of the chosen house type.
        $houseType = (int) $this->request->getGet('house_type');
        if ($houseType > 0) {
            if ((((new \App\Models\ProjectModel())->find($projectId))['project_type'] ?? '') === 'both') {
                // shared inventory: free plots of this house's size, whether or not a type was pre-assigned
                $q->groupStart()->where('p.house_type_id', $houseType)
                    ->orWhere('p.house_type_id IS NULL', null, false)->orWhere('p.house_type_id', 0)->groupEnd();
            } else {
                $q->where('p.house_type_id', $houseType);
            }
        } elseif ((((new \App\Models\ProjectModel())->find($projectId))['project_type'] ?? '') === 'both') {
            // plot category of a project selling both: houses the admin assigned stay out of the plot list
            $q->where('(p.house_type_id IS NULL OR p.house_type_id = 0)', null, false);
        }
        if ($houseType <= 0) {
            $q->where(self::kindFilter((string) $this->request->getGet('category')), null, false);   // Shop vs Plot
        }
        $plots = $q->orderBy('p.plot_no', 'ASC')
            ->limit(300)
            ->get()->getResultArray();

        $out = ['plots' => $plots];
        if ($houseType <= 0) {
            // Plot rate for this size: price steps by area sold can differ by plot size.
            $project = (new \App\Models\ProjectModel())->find($projectId);
            if ($project) {
                $out['rate'] = (int) (new \App\Services\ProjectPricingService())->calculate($project, 0, $size)['current_value_raw'];
            }
        }

        return $this->response->setJSON($out);
    }

    /**
     * AJAX: every plot of a project (no geometry) for the buyer's layout popup:
     * the popup groups them by block and highlights the size being bought.
     */
    public function getPlotGrid($projectId = null)
    {
        $projectId = (int) $projectId;
        if ($projectId <= 0) {
            return $this->response->setJSON(['error' => 'projectId is required'])->setStatusCode(400);
        }
        if (($denied = $this->memberProjectDenied($projectId)) !== null) {
            return $denied;
        }
        $plotModel = new \App\Models\ProjectPlotModel();
        $plotModel->reclaimExpiredHolds($projectId);

        $sellable = array_flip(array_column(
            $plotModel->sellableQuery($projectId, $this->isBroker() ? (int) session()->get('user_id') : 0, (int) session()->get('user_id'))->select('p.id')->get()->getResultArray(), 'id'   // + the member's own holds
        ));
        $rows = db_connect()->table('project_plots')
            ->where('project_id', $projectId)
            ->orderBy('block', 'ASC')->orderBy('plot_no', 'ASC')
            ->limit(3000)->get()->getResultArray();

        $plots = [];
        foreach ($rows as $r) {
            $plots[] = [
                'id'       => (int) $r['id'],
                'no'       => $r['plot_no'],
                'block'    => $r['block'],
                'khasra'   => $r['khasra_no'],
                'size'     => \App\Models\ProjectPlotModel::billableUnits((float) $r['size_value']),
                'area'     => (float) $r['size_value'],
                // a plot the sheet marks taken (Remark: Registry / a buyer...) was sold outside the app: show it as sold / booked
                'status'   => \App\Models\ProjectPlotModel::remarkStatus($r['remark'] ?? null) ?? $r['status'],
                'sellable' => isset($sellable[$r['id']]),
                // the land itself, for the picker's plot view (the sheet's remark is not sent)
                'width'    => isset($r['width_ft']) ? (float) $r['width_ft'] : null,
                'length'   => isset($r['length_ft']) ? (float) $r['length_ft'] : null,
                'facing'   => (string) ($r['facing'] ?? ''),
                'sides'    => array_map(static fn ($sd) => [(string) ($r["side_{$sd}_type"] ?? ''), \App\Models\ProjectPlotModel::sideText($r, $sd)],
                    ['front' => 'front', 'back' => 'rear', 'left' => 'left', 'right' => 'right']),
            ];
        }

        return $this->response->setJSON(['plots' => $plots]);
    }

    /**
     * AJAX: the whole layout map for the buyer's plot picker.
     *
     * Returns the map frame plus every plot with its outline and a `sellable`
     * flag. Sold and withheld plots are still sent — a buyer should see the real
     * layout and what has gone — but only sellable ones can be chosen, and the
     * server re-checks that at booking time regardless.
     */
    public function getPlotMap($projectId = null)
    {
        $projectId = (int) $projectId;
        if ($projectId <= 0) {
            return $this->response->setJSON(['error' => 'projectId is required'])->setStatusCode(400);
        }
        if (($denied = $this->memberProjectDenied($projectId)) !== null) {
            return $denied;
        }

        $plotModel = new \App\Models\ProjectPlotModel();
        $map       = $plotModel->mapForProject($projectId);
        if (!$map) {
            return $this->response->setJSON(['error' => 'no map'])->setStatusCode(404);
        }
        $plotModel->reclaimExpiredHolds($projectId);

        // Ids that are sellable right now — one query, then a set lookup.
        $sellable = array_flip(array_column(
            $plotModel->sellableQuery($projectId, $this->isBroker() ? (int) session()->get('user_id') : 0, (int) session()->get('user_id'))->select('p.id')->get()->getResultArray(), 'id'   // + the member's own holds
        ));

        $plots = [];
        foreach ($plotModel->plotsForMap($projectId) as $p) {
            $plots[] = [
                'id'       => (int) $p['id'],
                'no'       => $p['plot_no'],
                'kind'     => $p['plot_kind'],
                'size'     => (float) $p['size_value'],
                'status'   => $p['status'],
                'sellable' => isset($sellable[$p['id']]),
                'poly'     => $p['map_poly'],
                'lx'       => $p['map_label_x'],
                'ly'       => $p['map_label_y'],
                'facing'   => $p['facing'],
                'khasra'   => $p['khasra_no'] ?? null,
                'corner'   => (int) $p['is_corner'] === 1,
                'sides'    => \App\Models\ProjectPlotModel::describeSides($p),
            ];
        }

        return $this->response->setJSON([
            'view'    => [(float) $map['view_x'], (float) $map['view_y'],
                          (float) $map['view_w'], (float) $map['view_h']],
            'basemap' => site_url('projectplots/basemap/' . $projectId),
            'plots'   => $plots,
        ]);
    }

    /**
     * The function replaces the original _calculateProjectPricing
     * which is now fully commented.
     * 
     */
    private function _calculateProjectPricing(&$project, $db) {
    // Instantiate our new service layer
        $pricingService = new ProjectPricingService($db);
        
        // Process calculation and assign metrics seamlessly back to the reference parameter
        $project = $pricingService->calculate($project);
    }

    // /**
    //  * PRIVATE: Tier-aware pricing for the project, counting both Approved
    //  * AND New (in-queue) payments toward the effective sold count, so
    //  * pricing reacts the moment a buyer's payment lands in the queue —
    //  * not only after admin verification.
    //  *
    //  * Rules:
    //  *   - Effective sold = projects.units_sold (Approved) + sum of sold_units
    //  *     from payments where status='New' (paid but pending verification).
    //  *     Pending and Rejected rows are excluded.
    //  *   - Price walks every completed step within each tier the project has
    //  *     traversed so far. Each step bumps the price by the tier's
    //  *     increase_value (percentage or amount). Step size comes from the
    //  *     tier row's increase_step column (falls back to 500 if missing).
    //  *   - When a transaction crosses a step boundary the front-end will
    //  *     warn the user; the per-unit price returned here is what the
    //  *     *next* committed unit costs.
    //  *
    //  * Returns enriched fields on the project row:
    //  *   - current_value             : per-unit price formatted ("110,550.00")
    //  *   - current_value_raw         : per-unit price as float (110550.00)
    //  *   - effective_units_sold      : units_sold + sum(New payments)
    //  *   - units_left_total          : total inventory left
    //  *   - units_left_at_current_step / price_available_units : per-step inventory
    //  *   - current_tier_id / current_tier_label : active tier metadata
    //  *   - khasra_no                 : first available khasra (existing behaviour)
    //  *   - current_status            : 'Available' | 'SoldOut'
    //  */
    // private function _calculateProjectPricing(&$project, $db) {
    //     $approvedSold = (int)$project['units_sold'];
    //     $basePrice    = (float)$project['unit_base_price'];
    //     $totalUnits   = (int)$project['total_units'];
    //     $defaultStep  = 500;

    //     // ── 1. Effective sold count (Approved + New) ──────────────────────────
    //     // `projects.units_sold` is updated only when a payment is marked
    //     // Approved by accounts. Payments in 'New' status are paid but not
    //     // yet verified — they should still count toward pricing.
    //     $newRow = $db->table('payments')
    //         ->selectSum('sold_units', 'newSold')
    //         ->where('project_id', $project['id'])
    //         ->where('status', 'New')
    //         ->get()
    //         ->getRowArray();
    //     $newSold = (int)($newRow['newSold'] ?? 0);

    //     $effectiveSold = $approvedSold + $newSold;
    //     if ($effectiveSold > $totalUnits) $effectiveSold = $totalUnits;

    //     // Diagnostic trace — exposed in the response as `_pricing_debug` so
    //     // we can verify the tier walk is doing what we expect.
    //     $debug = [
    //         'base_price'      => $basePrice,
    //         'units_sold_db'   => $approvedSold,
    //         'new_sold_added'  => $newSold,
    //         'effective_sold'  => $effectiveSold,
    //         'total_units'     => $totalUnits,
    //         'tier_count'      => 0,
    //         'tier_walk'       => [],
    //         'next_unit_number'=> 0,
    //     ];

    //     // ── 2. Load all tiers for this project ────────────────────────────────
    //     $tiers = $db->table('project_pricing_tiers')
    //         ->where('project_id', $project['id'])
    //         ->orderBy('start_unit', 'ASC')
    //         ->get()
    //         ->getResultArray();

    //     $debug['tier_count'] = count($tiers);

    //     $currentPrice = $basePrice;
    //     $activeTier   = null;
    //     $stepsTakenInActiveTier = 0;
    //     $activeTierStart = 1;
    //     $activeTierEnd   = $totalUnits;
    //     $activeStep      = $defaultStep;

    //     // The "next unit number" is what we look up in the tier table —
    //     // it's the unit number the next buyer will be allotted.
    //     $nextUnitNumber = $effectiveSold + 1;
    //     $debug['next_unit_number'] = $nextUnitNumber;

    //     if (!empty($tiers)) {
    //         foreach ($tiers as $t) {
    //             $tStart = (int)$t['start_unit'];
    //             $tEnd   = (int)$t['end_unit'];
    //             $tStep  = max(1, (int)($t['increase_step'] ?? $defaultStep));
    //             $tValue = (float)$t['increase_value'];
    //             $tType  = $t['increase_type'];

    //             $priceBefore = $currentPrice;

    //             // ── Boundary-based bump counting ──────────────────────────
    //             // Each tier defines step-boundaries at:
    //             //     tStart, tStart + tStep, tStart + 2*tStep, ...
    //             //     up to (but not exceeding) tEnd.
    //             // The price for any unit N >= a boundary B uses the bumped
    //             // price (the increase is applied as soon as a buyer is allotted
    //             // unit B). So:
    //             //
    //             //   - If the next-to-be-sold unit hasn't reached tStart yet,
    //             //     no boundary in this tier has been crossed.
    //             //   - Otherwise, count boundaries in [tStart, min(nextUnit, tEnd)].
    //             $bumps = 0;
    //             if ($nextUnitNumber >= $tStart) {
    //                 // The "highest unit considered" is bounded by both nextUnit
    //                 // (we don't apply future bumps) and tEnd (don't go past
    //                 // this tier into the next one's territory).
    //                 $highestConsidered = min($nextUnitNumber, $tEnd);
    //                 // boundaries are at tStart + i*tStep for i = 0,1,2,...
    //                 // count of i such that tStart + i*tStep <= highestConsidered
    //                 //   <=> i <= (highestConsidered - tStart) / tStep
    //                 //   count = floor((highestConsidered - tStart) / tStep) + 1
    //                 $bumps = intdiv($highestConsidered - $tStart, $tStep) + 1;
    //             }

    //             for ($i = 0; $i < $bumps; $i++) {
    //                 if ($tType === 'percentage') {
    //                     $currentPrice += $currentPrice * ($tValue / 100);
    //                 } else {
    //                     $currentPrice += $tValue;
    //                 }
    //             }

    //             $isActive = ($nextUnitNumber >= $tStart && $nextUnitNumber <= $tEnd);
    //             $debug['tier_walk'][] = [
    //                 'tier_id'         => (int)$t['id'],
    //                 'range'           => "$tStart-$tEnd",
    //                 'step'            => $tStep,
    //                 'increase'        => $tValue . ($tType === 'percentage' ? '%' : ' flat'),
    //                 'bumps_applied'   => $bumps,
    //                 'price_before'    => $priceBefore,
    //                 'price_after'     => $currentPrice,
    //                 'is_active'       => $isActive,
    //             ];

    //             // Identify the active tier (where the next unit lives)
    //             if ($isActive) {
    //                 $activeTier             = $t;
    //                 $activeTierStart        = $tStart;
    //                 $activeTierEnd          = $tEnd;
    //                 $activeStep             = $tStep;
    //                 // For "step left" math we need: how many step-bumps have
    //                 // we already taken in this tier? = bumps for this tier - 0.
    //                 // But we want the next-bump boundary, which is at
    //                 // tStart + bumps * tStep.
    //                 $stepsTakenInActiveTier = $bumps;
    //             }
    //         }
    //     } else {
    //         // ── Legacy fallback when no tier rows exist for this project ──
    //         // Use a simple step-based increase off the project columns.
    //         $stepsCompleted = intdiv($effectiveSold, $defaultStep);
    //         $legacyType  = $project['price_increase_unit'] ?? 'percentage';
    //         $legacyValue = (float)($project['price_increase_value'] ?? 0);

    //         for ($i = 0; $i < $stepsCompleted; $i++) {
    //             if ($legacyType === 'percentage') {
    //                 $currentPrice += $currentPrice * ($legacyValue / 100);
    //             } else {
    //                 $currentPrice += $legacyValue;
    //             }
    //         }
    //         $stepsTakenInActiveTier = $stepsCompleted;
    //     }

    //     // ── 3. Per-step headroom: how many units left at this exact price ─────
    //     // With boundary-based counting, the most recent boundary in the active
    //     // tier was crossed at:    activeTierStart + (bumps - 1) * activeStep
    //     // The next boundary is at: activeTierStart + bumps * activeStep
    //     // Units between the next-unit-number (effectiveSold + 1) and the next
    //     // boundary − 1 share the current price.
    //     if ($stepsTakenInActiveTier > 0) {
    //         $nextBoundary = $activeTierStart + $stepsTakenInActiveTier * $activeStep;
    //         $stepLeft = max(0, $nextBoundary - ($effectiveSold + 1));
    //     } else {
    //         // Active tier hasn't been entered yet (shouldn't happen unless
    //         // tier ranges don't cover unit 1). Use a defensive value.
    //         $stepLeft = max(0, $activeTierStart - ($effectiveSold + 1));
    //     }

    //     // Don't exceed the active tier's end or the total project headroom
    //     $unitsLeftInTier   = max(0, $activeTierEnd - $effectiveSold);
    //     $unitsLeftTotal    = max(0, $totalUnits     - $effectiveSold);
    //     $stepLeft          = min($stepLeft, $unitsLeftInTier, $unitsLeftTotal);

    //     // ── 4. PRICE PROMOTION ────────────────────────────────────────────────
    //     // Per business rule: the user always sees a fixed lot of MAX_LOT (10)
    //     // units at the displayed price. If the current step has fewer than
    //     // MAX_LOT units left, advance the displayed price to the *next* step
    //     // (or next tier, if we're crossing a tier boundary) so the entire
    //     // 10-unit lot is quoted at the higher rate. The residual units in the
    //     // current step + balance units from the next step all transact at the
    //     // promoted price.
    //     //
    //     // No promotion when:
    //     //   - the current step already has MAX_LOT or more left, OR
    //     //   - total project headroom < MAX_LOT (project nearing sold-out — the
    //     //     user will buy the leftover at whatever the current price is)
    //     $MAX_LOT         = 10;     // mirrors PaymentController::MAX_UNITS_PER_TXN_DEFAULT
    //     $displayPrice    = $currentPrice;
    //     $displayStepLeft = $stepLeft;
    //     $promoted        = false;
    //     $nextTierPrice   = null;
    //     $nextTierLabel   = null;

    //     if ($stepLeft > 0
    //         && $stepLeft < $MAX_LOT
    //         && $unitsLeftTotal >= $MAX_LOT) {

    //         // Determine the next tier — usually the same one (next step uses
    //         // same rule), but if crossing into a new tier, use that tier's rule.
    //         $afterResidualSold = $effectiveSold + $stepLeft;
    //         $nextTier          = $activeTier;
    //         if ($activeTier && $afterResidualSold >= $activeTierEnd && !empty($tiers)) {
    //             foreach ($tiers as $t) {
    //                 if ($afterResidualSold + 1 >= (int)$t['start_unit']
    //                     && $afterResidualSold + 1 <= (int)$t['end_unit']) {
    //                     $nextTier = $t;
    //                     break;
    //                 }
    //             }
    //         }

    //         if ($nextTier) {
    //             $bumpType  = $nextTier['increase_type'];
    //             $bumpValue = (float)$nextTier['increase_value'];
    //             if ($bumpType === 'percentage') {
    //                 $displayPrice = $currentPrice + $currentPrice * ($bumpValue / 100);
    //             } else {
    //                 $displayPrice = $currentPrice + $bumpValue;
    //             }
    //             $nextTierLabel = 'Tier ' . $nextTier['id']
    //                 . ' (' . (int)$nextTier['start_unit'] . '-' . (int)$nextTier['end_unit'] . ')';
    //             $nextTierPrice = (int) round($displayPrice);
    //         }

    //         // The displayed lot at the promoted price = MAX_LOT (or fewer if
    //         // total project headroom is the binding limit).
    //         $displayStepLeft = min($MAX_LOT, $unitsLeftTotal);
    //         $promoted        = true;
    //     }

    //     // Fetch first Khasra with available units (unchanged from legacy)
    //     $khasra = $db->table('project_khasra_details')
    //                  ->where('project_id', $project['id'])
    //                  ->where('total_units > units_sold')
    //                  ->orderBy('id', 'ASC')
    //                  ->limit(1)
    //                  ->get()->getRowArray();

    //     // ── Populate response fields ──────────────────────────────────────────
    //     // When promoted: current_value is the next tier's price, the user can
    //     // buy a full MAX_LOT at that price, and the residual + balance all sell
    //     // at the promoted rate.
    //     // When NOT promoted: current_value is the current lot's price, and
    //     // units_left_at_current_step shows units left in this 500-unit lot.
    //     // Per-unit cost is rounded to the nearest rupee — we don't want
    //     // floating-point cents on the customer-facing display or in the
    //     // amount that ultimately reaches the payment gateway.
    //     $displayPriceInt = (int) round($displayPrice);
    //     $project['current_value']                = number_format($displayPriceInt, 0, '.', '');
    //     $project['current_value_raw']            = $displayPriceInt;
    //     $project['effective_units_sold']         = $effectiveSold;
    //     $project['units_left_total']             = $unitsLeftTotal;
    //     $project['units_left_at_current_step']   = $displayStepLeft;
    //     $project['price_available_units']        = $displayStepLeft;     // legacy alias
    //     $project['khasra_no']                    = $khasra ? $khasra['khasra_no'] : 'N/A';
    //     $project['current_status']               = ($unitsLeftTotal > 0) ? 'Available' : 'SoldOut';
    //     $project['price_promoted']               = $promoted;
    //     $project['next_tier_price']              = $nextTierPrice;
    //     if ($promoted && $nextTierLabel) {
    //         $project['current_tier_id']    = 0;
    //         $project['current_tier_label'] = $nextTierLabel;
    //     } else {
    //         $project['current_tier_id']    = $activeTier ? (int)$activeTier['id'] : 0;
    //         $project['current_tier_label'] = $activeTier
    //             ? 'Tier ' . $activeTier['id'] . ' (' . $activeTierStart . '-' . $activeTierEnd . ')'
    //             : 'Default (legacy)';
    //     }

    //     // Diagnostic — inspect this in the AJAX response or browser DevTools
    //     // to verify the tier walk read all rows from project_pricing_tiers.
    //     // If `tier_count = 0` here, the table query returned no rows for this
    //     // project_id (mismatched id, table empty, or DB connection issue).
    //     $debug['final_price']      = $currentPrice;
    //     $debug['displayed_price']  = $displayPrice;
    //     $debug['promoted']         = $promoted;
    //     $debug['active_tier']      = $activeTier ? (int)$activeTier['id'] : null;
    //     $debug['step_left_raw']    = $stepLeft;
    //     $debug['step_left_shown']  = $displayStepLeft;
    //     $project['_pricing_debug'] = $debug;
    // }

    /**
     * Fingerprint of everything the Purchase History page renders that other
     * people change: the refund permission an admin grants, refund requests and
     * their status, and the member's payments. The page polls it and reloads on a change.
     */
    private function historySignature(int $userId): string
    {
        $db   = \Config\Database::connect();
        $me   = $this->userModel->select('refund_request_enabled')->find($userId) ?: [];
        $parts = ['r' . (int) ($me['refund_request_enabled'] ?? 0)];
        foreach ($db->table('refunds')->select('id, status')->where('user_id', $userId)->orderBy('id')->get()->getResultArray() as $r) {
            $parts[] = 'f' . $r['id'] . ':' . $r['status'];
        }
        foreach ($db->table('payments')->select('id, status, amount_paid')->where('id_user', $userId)->orderBy('id')->get()->getResultArray() as $r) {
            $parts[] = 'p' . $r['id'] . ':' . $r['status'] . ':' . (float) $r['amount_paid'];
        }
        return md5(implode('|', $parts));
    }

    /** GET properties/historystate — polled by Purchase History to refresh itself. */
    public function historyState()
    {
        return $this->response->setJSON(['sig' => $this->historySignature((int) session()->get('user_id'))]);
    }

    public function purchaseHistory() {
        $user_id = esc(session()->get('user_id'));
        // Rows are already restricted to this member by id_user; the scope only
        // narrows their OWN purchases to one project.
        $scope   = new \App\Services\ProjectScopeService();
        $history = $this->paymentModel->findAllUserPayments($user_id, $scope->resolve());
        // Whether this user may request refunds (admin-controlled flag). When
        // true, a "Request Refund" action shows on each sale row.
        $me = $this->userModel->find((int) $user_id);

        // Sales this user has already requested/started a refund on → show a
        // "Requested" state instead of the Request Refund button.
        (new \App\Services\RefundService())->releaseExpiredLocks();
        // A sale may now be refunded across more than one tranche — only a
        // request still IN FLIGHT (pending/processing) should hide the
        // "Request Refund" button. A rejected request gets its own clear
        // "Fix & Reapply" action so the member sees the administrator's
        // instructions instead of being presented with a generic new request.
        // A past completed tranche does not block a later request on units
        // that are still left (the Status column shows "Refunded" once nothing
        // remains — see the view).
        $requested = [];
        $myRefunds = (new \App\Models\RefundModel())
            ->select('sale_id, status, refund_code, request_document, notes')
            ->where('user_id', (int) $user_id)
            ->whereIn('status', ['pending', 'processing', 'rejected'])
            ->orderBy('id', 'DESC')
            ->findAll();
        foreach ($myRefunds as $rf) {
            if (isset($requested[$rf['sale_id']])) continue; // keep the latest
            $requested[$rf['sale_id']] = [
                'status'  => $rf['status'],
                'has_doc' => !empty($rf['request_document']),
                'code'    => $rf['refund_code'],
                'notes'   => $rf['notes'] ?? '',
            ];
        }

        // Full refund history per sale (every status) for the expanded rows.
        $refundHistory = [];
        $allRefunds = (new \App\Models\RefundModel())
            ->where('user_id', (int) $user_id)
            ->orderBy('id', 'DESC')
            ->findAll();
        foreach ($allRefunds as $rf) {
            $refundHistory[$rf['sale_id']][] = $rf;
        }

        $data = array_merge([
            'title' => 'Purchase History',
            'payments' => $history,
            'refundRequestEnabled' => (int) ($me['refund_request_enabled'] ?? 0) === 1,
            'requestedSales' => $requested,
            'refundHistory' => $refundHistory,
            'historySig' => $this->historySignature((int) $user_id),
        ], $scope->viewData());
        // the member's recorded agreements for sale, by sale id
        $data['agreements'] = array_column(db_connect()->table('sale_agreements')
            ->where('id_user', (int) session()->get('user_id'))->get()->getResultArray(), null, 'sale_id');

        return view('properties/purchasehistory', $data);
    }

    /**
     * =====================================================================
     * REFUND PROCESS PAGE  (user-facing)
     * =====================================================================
     * Reached after the user accepts the Refund Terms & Conditions on the
     * Purchase History page. Shows, for one sale_id owned by the logged-in
     * user:
     *   • the consolidated purchase details
     *   • the full commission distribution for the sale (recipient, type,
     *     percentage and amount) — i.e. the money that must be recovered
     *     from the network before a refund is settled
     *   • the current Refund Admin Charges per unit (settings) and the
     *     total deduction for this sale's units
     *   • the approx. final amount refundable, assuming all distributed
     *     commission is recovered
     *
     * This page is read-only — it computes and presents figures. The actual
     * refund execution will be wired separately.
     */
    public function refundProcess($saleId = null)
    {
        $userId = (int) session()->get('user_id');
        $saleId = trim((string) $saleId);

        if ($saleId === '') {
            return redirect()->to('properties/purchasehistory')
                ->with('error', 'No sale specified for the refund request.');
        }

        // The refund flow is gated by an admin-controlled per-user flag.
        $me = $this->userModel->find($userId);
        if ((int) ($me['refund_request_enabled'] ?? 0) !== 1) {
            return redirect()->to('properties/purchasehistory')
                ->with('error', 'Refund requests are not enabled for your account.');
        }

        // Pull every payment row for this sale that belongs to this user.
        $rows = $this->paymentModel
            ->where('sale_id', $saleId)
            ->where('id_user', $userId)
            ->findAll();

        if (empty($rows)) {
            return redirect()->to('properties/purchasehistory')
                ->with('error', 'Sale not found or it does not belong to your account.');
        }

        // Refunds apply only to purchased units (Investor sales). Broker
        // registration payments are not refundable.
        foreach ($rows as $r) {
            if (strtolower((string) ($r['broker_investor'] ?? '')) === 'broker') {
                return redirect()->to('properties/purchasehistory')
                    ->with('error', 'Broker registration payments are not refundable. A refund can only be requested for purchased units.');
            }
        }

        // Block if registry is already completed for this sale (any row flagged).
        if (RefundService::registryDone($rows)) {
            return redirect()->to('properties/purchasehistory')
                ->with('error', 'Registry is already completed for this sale — a refund is no longer available.');
        }

        // ── Consolidate the sale (mirror of purchasehistory grouping) ──────
        $verifiedStatuses = ['Approved', 'Part'];
        $units      = 0;
        $billed     = 0.0;
        $paid       = 0.0;
        $tdsTotal   = 0.0;
        $firstDate  = null;
        $lastDate   = null;
        $projectName = '';
        $brokerInvestor = '';
        $paymentIds = [];
        // The sale's project — the admin cost per unit is resolved against it,
        // because a "unit" is not a comparable quantity between projects.
        $projectId  = 0;

        foreach ($rows as $p) {
            $paymentIds[] = (int) $p['id'];
            $projectId = $projectId ?: (int) ($p['project_id'] ?? 0);
            $units  = max($units,  (int) ($p['sold_units'] ?? 0));
            $billed = max($billed, (float) ($p['amount_billed'] ?? 0));
            if (in_array(($p['status'] ?? ''), $verifiedStatuses, true)) {
                $paid     += (float) ($p['amount_paid'] ?? 0);
                $tdsTotal += (float) ($p['tds_amount'] ?? 0);
            }
            $projectName    = $projectName    ?: ($p['project_name'] ?? '');
            $brokerInvestor = $brokerInvestor ?: ($p['broker_investor'] ?? '');
            $d = $p['payment_date'] ?? ($p['created_at'] ?? null);
            if ($d) {
                if ($firstDate === null || $d < $firstDate) $firstDate = $d;
                if ($lastDate  === null || $d > $lastDate)  $lastDate  = $d;
            }
        }

        // Project name fallback (findAllUserPayments joins it, direct find may not).
        if ($projectName === '' && !empty($rows[0]['project_id'])) {
            $proj = $this->projectModel->find((int) $rows[0]['project_id']);
            $projectName = $proj['project_name'] ?? ($proj['name'] ?? '');
        }

        // ── Commission distribution for the whole sale ─────────────────────
        // incomes.payment_id references payments.id. Exclude voided rows
        // (duplicate / already-returned) — they carry no live liability.
        $commissions = [];
        $totalCommission = 0.0;
        if (!empty($paymentIds)) {
            $db = \Config\Database::connect();
            $incRows = $db->table('incomes i')
                // i.project_id is required: retainedAboveCap() resolves the
                // refundable cap against the sale's project. Omit it and the cap
                // silently falls back to the company value, so this page would
                // quote a different refund from the clawback that actually runs.
                ->select('i.id, i.id_user, i.project_id, i.payment_id, i.income_type, i.income_details,
                          i.income_amount, i.status,
                          u.first_name, u.last_name, u.ref_code')
                ->join('users u', 'u.id = i.id_user', 'left')
                ->whereIn('i.payment_id', $paymentIds)
                ->whereNotIn('i.status', ['duplicate', 'returned'])
                ->orderBy('i.income_amount', 'DESC')
                ->get()->getResultArray();

            // Retain the top band above the refundable cap — it is neither clawed
            // back nor shown here (mirrors the clawback rule).
            $refundSvc = new \App\Services\RefundService();

            foreach ($incRows as $inc) {
                $origAmt  = (float) ($inc['income_amount'] ?? 0);
                $retained = $refundSvc->retainedAboveCap($inc);
                $shown    = $origAmt - $retained;
                if ($shown <= 0.001) {
                    continue; // wholly above the cap (the protected top band) — hidden
                }

                // Pull the rank differential / percentage out of the JSON details.
                $pct = '';
                $details = $inc['income_details'] ?? '';
                if ($details !== '') {
                    $decoded = json_decode($details, true);
                    if (is_array($decoded) && !empty($decoded['rank_differential'])) {
                        $pct = (string) $decoded['rank_differential'];
                    }
                }
                // If only part of this row's band is above the cap, scale the % to the shown amount.
                if ($retained > 0.001 && $origAmt > 0 && $pct !== '') {
                    $p   = (float) str_replace('%', '', $pct);
                    $pct = rtrim(rtrim(number_format($p * $shown / $origAmt, 4, '.', ''), '0'), '.') . '%';
                }
                $name = trim((string) ($inc['first_name'] ?? '') . ' ' . (string) ($inc['last_name'] ?? ''));
                // Only income still 'available' can be recovered (available for
                // lien). Withdrawn / on-hold income cannot be recovered directly.
                $incStatus   = (string) ($inc['status'] ?? '');
                $recoverable = ($incStatus === 'available');
                $commissions[] = [
                    'name'        => $name !== '' ? $name : '—',
                    'ref_code'    => $inc['ref_code'] ?? '',
                    'income_type' => $inc['income_type'] ?? '',
                    'percent'     => $pct,
                    'amount'      => $shown,
                    'payment_id'  => (int) ($inc['payment_id'] ?? 0),
                    'status'      => $incStatus,
                    'recoverable' => $recoverable,
                ];
                $totalCommission += $shown;
            }
        }

        // ── Build a clean payments list for this sale (display) ────────────
        // Each verified payment is what triggers a round of commission, so we
        // show every payment row and let the commission table reference it.
        $payments = [];
        $payIndex = [];   // payment_id => 1-based serial, for the commission "Payment" column
        $serial   = 0;
        foreach ($rows as $p) {
            $serial++;
            $pid = (int) $p['id'];
            $payIndex[$pid] = $serial;
            $payments[] = [
                'serial'         => $serial,
                'id'             => $pid,
                'date'           => $p['payment_date'] ?? ($p['created_at'] ?? ''),
                'amount_billed'  => (float) ($p['amount_billed'] ?? 0),
                'amount_paid'    => (float) ($p['amount_paid'] ?? 0),
                'tds_amount'     => (float) ($p['tds_amount'] ?? 0),
                'payment_method' => $p['payment_method'] ?? '',
                'status'         => $p['status'] ?? '',
            ];
        }
        // Stamp each commission with the serial of its source payment.
        foreach ($commissions as &$c) {
            $c['pay_serial'] = $payIndex[$c['payment_id']] ?? null;
        }
        unset($c);

        // ── How many units this request covers ──────────────────────────────
        // Defaults to the whole sale; the member can ask for fewer (down to MIN_REFUND_UNITS, i.e. 1) and
        // get a proportionally smaller estimate on THIS page before submitting.
        $minRefundUnits  = \App\Services\RefundService::MIN_REFUND_UNITS;
        $requestedUnits  = (int) ($this->request->getGet('units') ?: $units);
        if ($requestedUnits <= 0 || $requestedUnits > $units) {
            $requestedUnits = $units;
        }
        if ($requestedUnits < $minRefundUnits && $requestedUnits !== $units) {
            $requestedUnits = min($units, $minRefundUnits);
        }
        $fraction = $units > 0 ? $requestedUnits / $units : 1.0;

        // ── Refund admin charges + final estimate ──────────────────────────
        // Resolved for THIS sale's project. A flat company-wide amount was 9.1%
        // of a HYBRID FARMIN unit but 66.7% of a Nova Grid plot — the same
        // category error as summing units and plots together.
        // Paid/TDS are scaled to the units being requested — the sale's own
        // paid ÷ units ratio, so any RoI/discount-code benefit already baked
        // into what was actually paid carries through evenly per unit rather
        // than re-pricing at the project's current list price.
        $paidForUnits = round($paid * $fraction, 2);
        $tdsForUnits  = round($tdsTotal * $fraction, 2);
        $perUnitAdmin = (new \App\Services\RefundService())->adminChargePerUnit((int) $userId, (int) $projectId);
        $adminCharge  = round($perUnitAdmin * $requestedUnits, 2);
        $netDue       = max(0, $paidForUnits - $adminCharge);

        // Simulate the automatic commission recovery (the same liens that are
        // placed when the request is submitted): how much of the distributed
        // commission can actually be recovered from the network vs. how much is
        // un-recoverable and therefore adjusted against the buyer's refund.
        $recovery              = (new \App\Services\RefundService())->estimateRecovery($saleId, $fraction);
        $commissionRecoverable = (float) $recovery['recoverable'];
        $commissionLien        = (float) $recovery['lien'];   // not recoverable → deducted from refund

        // Final refundable = verified paid − admin charge − the commission that
        // could NOT be recovered from the network.
        $finalRefund = max(0, $netDue - $commissionLien);

        // Clear out any of this user's overdue (documents-never-uploaded) requests
        // first, so the page reflects the true current state.
        $svc = new \App\Services\RefundService();
        $svc->releaseExpiredLocks();

        // Only an in-flight request blocks a new submission. Rejected and
        // completed requests are historical: a member may correct a rejected
        // application or request a later eligible tranche.
        $existingRefund = (new \App\Models\RefundModel())
            ->where('sale_id', $saleId)
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing'])
            ->orderBy('id', 'DESC')->first();

        // For a pending request still awaiting its signed documents, work out the
        // upload deadline so the page can prompt the user.
        $uploadDays        = $svc->documentUploadDays();
        $refundHasDocument = !empty($existingRefund['request_document']);
        $refundDeadline    = null;
        $refundDaysLeft    = null;
        if ($existingRefund && ($existingRefund['status'] ?? '') === 'pending'
            && !$refundHasDocument && !empty($existingRefund['requested_at'])) {
            $deadlineTs      = strtotime($existingRefund['requested_at'] . ' +' . $uploadDays . ' days');
            $refundDeadline  = date('d-m-Y', $deadlineTs);
            $refundDaysLeft  = max(0, (int) ceil(($deadlineTs - time()) / 86400));
        }

        $data = [
            'title'           => 'Refund Process',
            'refundStatus'    => $existingRefund['status'] ?? null,
            'refundCode'      => $existingRefund['refund_code'] ?? null,
            'refundHasDocument' => $refundHasDocument,
            'refundDeadline'  => $refundDeadline,
            'refundDaysLeft'  => $refundDaysLeft,
            'uploadDays'      => $uploadDays,
            'saleId'          => $saleId,
            'projectName'     => $projectName,
            'brokerInvestor'  => $brokerInvestor,
            'units'           => $units,           // whole sale — for the payment-history display
            'billed'          => $billed,
            'paid'            => $paid,
            'tdsTotal'        => $tdsTotal,
            // How many of those units THIS request/estimate covers.
            'requestedUnits'  => $requestedUnits,
            'minRefundUnits'  => $minRefundUnits,
            'paidForUnits'    => $paidForUnits,
            'tdsForUnits'     => $tdsForUnits,
            'firstDate'       => $firstDate,
            'lastDate'        => $lastDate,
            'rows'            => $rows,
            'payments'        => $payments,
            'commissions'     => $commissions,
            'totalCommission' => $totalCommission,
            'perUnitAdmin'    => $perUnitAdmin,
            'adminCharge'     => $adminCharge,
            'netDue'          => $netDue,
            'commissionRecoverable' => $commissionRecoverable,
            'commissionLien'  => $commissionLien,
            'finalRefund'     => $finalRefund,
            'me'              => $me,
        ];

        return view('properties/refundprocess', $data);
    }

    /**
     * Personalised cancellation & refund document pack (PDF).
     *
     * Streams a download of the company's cancellation pack pre-filled with the
     * user's registration, transaction history and the NET refundable amount
     * (paid − admin charge − non-recoverable commission), and archives a copy
     * with a snapshot of those figures for future reference. Fields the user
     * must complete by hand (witnesses, signatures, stamp-paper/notary details)
     * are left blank.
     */
    public function refundFormsPdf($saleId = null)
    {
        $userId = (int) session()->get('user_id');
        $saleId = trim((string) $saleId);
        $user   = $this->userModel->find($userId);

        if (! $user || $saleId === '') {
            return redirect()->to('properties/purchasehistory')->with('error', 'Invalid request.');
        }
        if ((int) ($user['refund_request_enabled'] ?? 0) !== 1) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Refund requests are not enabled for your account.');
        }

        // The sale must belong to this user (and never be a broker registration).
        $rows = $this->paymentModel
            ->where('sale_id', $saleId)->where('id_user', $userId)
            ->whereNotIn('status', ['Rejected'])
            ->orderBy('payment_date', 'ASC')->orderBy('id', 'ASC')
            ->findAll();
        if (empty($rows)) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Sale not found or it does not belong to your account.');
        }
        foreach ($rows as $r) {
            if (strtolower((string) ($r['broker_investor'] ?? '')) === 'broker') {
                return redirect()->to('properties/purchasehistory')->with('error', 'Broker registration payments are not refundable.');
            }
        }

        if (! class_exists('\Dompdf\Dompdf')) {
            return redirect()->back()->with('error', 'PDF library (Dompdf) is not installed.');
        }

        // Preview/download only. Generating the pack does NOT archive anything —
        // the user may pull it any number of times while deciding whether to go
        // ahead. Exactly one authoritative copy is archived later, at the moment
        // the refund request is actually submitted (see refundRequest()).
        // Optional ?units= mirrors the Refund Process page's own partial-unit
        // estimate, so the downloaded pack matches whatever the member is about
        // to request rather than always assuming the whole sale.
        $unitsQ = (int) ($this->request->getGet('units') ?: 0);
        $pack = $this->_buildRefundPack($user, $saleId, $rows, null, $unitsQ > 0 ? $unitsQ : null);

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $pack['fileName'] . '"')
            ->setBody($pack['pdf']);
    }

    /**
     * Build the personalised cancellation pack PDF for a sale — pure generation,
     * no archiving. Backs both the on-demand preview download and the one-time
     * archive taken when the refund is submitted, so the two never diverge.
     *
     * @param array       $rows       payment rows for the sale (Rejected already excluded)
     * @param string|null $refundCode when known (at submission) it stamps the pack;
     *                                 null → look up any existing refund for a preview
     * @return array{pdf:string,fileName:string,refundCode:?string,paid:float,
     *               adminCharge:float,commissionLien:float,finalRefund:float}
     */
    private function _buildRefundPack(array $user, string $saleId, array $rows, ?string $refundCode = null, ?int $unitsOverride = null): array
    {
        $userId = (int) ($user['id'] ?? 0);

        // ── Figures — mirror the Refund Process page; RefundService is the
        //    single source of truth for the non-recoverable commission lien. ──
        // Only completed (approved) payments are listed on the sheet and in the
        // total — abandoned/rejected attempts are left off entirely.
        $verified  = ['Approved', 'Part'];
        $units = 0; $paid = 0.0; $projectId = 0; $pmtRows = [];
        foreach ($rows as $p) {
            $units     = max($units, (int) ($p['sold_units'] ?? 0));
            $projectId = $projectId ?: (int) ($p['project_id'] ?? 0);
            if (! in_array(($p['status'] ?? ''), $verified, true)) {
                continue;
            }
            $paid += (float) ($p['amount_paid'] ?? 0);
            $pmtRows[] = [
                'sno'    => count($pmtRows) + 1,
                'date'   => ! empty($p['payment_date']) ? date('d-m-Y', strtotime($p['payment_date'])) : '',
                'mode'   => $p['payment_method'] ?? '',
                'txn'    => $p['transaction_id'] ?? '',
                'amount' => (float) ($p['amount_paid'] ?? 0),
            ];
        }

        // A partial request (fewer units than the whole sale) scales the
        // TOTALS to match — the payment history above still lists every real
        // transaction made, but the units/paid/charge figures below reflect
        // only what is actually being refunded.
        $requestUnits = ($unitsOverride !== null && $unitsOverride > 0 && $unitsOverride <= $units)
            ? $unitsOverride : $units;
        $fraction = $units > 0 ? $requestUnits / $units : 1.0;
        $paidForRequest = round($paid * $fraction, 2);

        // Per-project (see the estimate method above for why a flat amount was wrong).
        $perUnitAdmin   = (new \App\Services\RefundService())->adminChargePerUnit((int) $userId, (int) $projectId);
        $adminCharge    = round($perUnitAdmin * $requestUnits, 2);
        $recovery       = (new \App\Services\RefundService())->estimateRecovery($saleId, $fraction);
        $commissionLien = (float) ($recovery['lien'] ?? 0);
        $finalRefund    = max(0, ($paidForRequest - $adminCharge) - $commissionLien);
        $units          = $requestUnits;
        $paid           = $paidForRequest;

        $proj        = $projectId ? $this->projectModel->find($projectId) : null;
        $projectName = $proj['project_name'] ?? ($proj['name'] ?? 'Nivara Grand Plotting Project');

        $db   = \Config\Database::connect();
        $bank = $db->table('userbank')->where('id_user', $userId)
                   ->orderBy('`default`', 'DESC')->orderBy('id_bank', 'ASC')->get()->getRowArray();
        $assoc = $db->table('users')
                    ->select("TRIM(CONCAT(COALESCE(first_name,''),' ',COALESCE(last_name,''))) AS nm")
                    ->where('ref_code', $user['sponsor_id'] ?? '')->get()->getRowArray();
        if ($refundCode === null) {
            $existingRefund = (new \App\Models\RefundModel())->where('sale_id', $saleId)->orderBy('id', 'DESC')->first();
            $refundCode = $existingRefund['refund_code'] ?? null;
        }

        $fullAddress = trim(implode(', ', array_filter([
            $user['address'] ?? '', $user['city'] ?? '', $user['state'] ?? '',
            ! empty($user['pincode']) ? ('PIN ' . $user['pincode']) : '',
        ])));

        $d = [
            'genDate'          => date('d-m-Y'),
            'applicantName'    => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
            'pan'              => $user['pancard'] ?? '',
            'address'          => $fullAddress,
            'regNo'            => $saleId,
            'projectName'      => $projectName,
            'units'            => $units,
            'payments'         => $pmtRows,
            'totalPaid'        => $paid,
            'totalPaidWords'   => $this->_rupeesInWords($paid),
            'adminCharge'      => $adminCharge,
            'commissionLien'   => $commissionLien,
            'finalRefund'      => $finalRefund,
            'finalRefundWords' => $this->_rupeesInWords($finalRefund),
            'associate'        => $assoc['nm'] ?? '',
            'bankName'         => $bank['bankname'] ?? '',
            'bankAcctNo'       => $bank['accountnumber'] ?? '',
            'bankAcctName'     => $bank['accountname'] ?? '',
            'bankIfsc'         => $bank['bankifsc'] ?? '',
            'refundCode'       => $refundCode,
        ];

        $dompdf  = new \Dompdf\Dompdf();
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf->setOptions($options);
        $dompdf->loadHtml(view('properties/refund_pack_pdf', $d));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return [
            'pdf'            => $dompdf->output(),
            'fileName'       => 'refund-pack-' . preg_replace('/[^A-Za-z0-9\-]/', '', $saleId) . '-' . date('Ymd-His') . '.pdf',
            'refundCode'     => $refundCode,
            'paid'           => $paid,
            'adminCharge'    => $adminCharge,
            'commissionLien' => $commissionLien,
            'finalRefund'    => $finalRefund,
        ];
    }

    /**
     * Archive one authoritative copy of a generated refund pack (non-public
     * WRITEPATH) plus a snapshot of the figures printed on it. Best-effort:
     * it swallows its own errors so it can never fail the refund submission.
     */
    private function _archiveRefundPack(int $userId, string $saleId, array $pack): void
    {
        try {
            $relDir = 'refund_docs/';
            if (! is_dir(WRITEPATH . $relDir)) { @mkdir(WRITEPATH . $relDir, 0775, true); }
            @file_put_contents(WRITEPATH . $relDir . $pack['fileName'], $pack['pdf']);
            \Config\Database::connect()->table('refund_pack_documents')->insert([
                'user_id'           => $userId,
                'sale_id'           => $saleId,
                'refund_code'       => $pack['refundCode'],
                'file_name'         => $pack['fileName'],
                'file_path'         => $relDir . $pack['fileName'],
                'amount_paid'       => $pack['paid'],
                'admin_charges'     => $pack['adminCharge'],
                'commission_lien'   => $pack['commissionLien'],
                'amount_refundable' => $pack['finalRefund'],
                'generated_at'      => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Refund pack archive failed for ' . $saleId . ': ' . $e->getMessage());
        }
    }

    /** Compact Indian-rupees integer-to-words helper for the legal forms. */
    private function _rupeesInWords(float $amount): string
    {
        $n = (int) round($amount);
        if ($n === 0) return 'Zero Only';
        $ones = ['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
        $tens = ['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
        $two  = function ($x) use ($ones, $tens) {
            return $x < 20 ? $ones[$x] : trim($tens[intdiv($x, 10)] . ' ' . $ones[$x % 10]);
        };
        $three = function ($x) use ($ones, $two) {
            $h = intdiv($x, 100); $r = $x % 100;
            return trim(($h ? $ones[$h] . ' Hundred' . ($r ? ' ' : '') : '') . ($r ? $two($r) : ''));
        };
        $out   = '';
        $crore = intdiv($n, 10000000); $n %= 10000000;
        $lakh  = intdiv($n, 100000);   $n %= 100000;
        $thou  = intdiv($n, 1000);     $n %= 1000;
        if ($crore) $out .= $three($crore) . ' Crore ';
        if ($lakh)  $out .= $two($lakh) . ' Lakh ';
        if ($thou)  $out .= $two($thou) . ' Thousand ';
        if ($n)     $out .= $three($n);
        return trim($out) . ' Only';
    }

    /**
     * =====================================================================
     * SUBMIT REFUND REQUEST  (user-facing)
     * =====================================================================
     * Raised from the Refund Process page after the user reviews the estimate.
     * Creates a PENDING refund record; the admin then actions it from the Sold
     * Properties list (where the "Initiate Refund" button shows only for sales
     * with such a pending request).
     */
    public function refundRequest()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Invalid request method.');
        }

        $userId = (int) session()->get('user_id');
        $saleId = trim((string) $this->request->getPost('sale_id'));

        $me = $this->userModel->find($userId);
        if ((int) ($me['refund_request_enabled'] ?? 0) !== 1) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Refund requests are not enabled for your account.');
        }

        // KYC gate: a refund pays money back to the customer, so ALL THREE checks
        // (Aadhaar + PAN + Bank account) must be verified before it can be
        // initiated. Name the pending ones so the customer knows what to finish.
        if (!\App\Services\KycService::isFullyVerified($me)) {
            $pending = \App\Services\KycService::pendingChecks($me);
            // The "where to go" half is built from what is actually pending and
            // which route this member is on. It used to say Online KYC always --
            // the wrong screen for a member on documents, and the wrong screen
            // for anyone missing only a bank account.
            // Two shapes of the same refusal: a flat sentence for the inline
            // banner and anywhere without a dialog, and the parts a dialog can
            // actually lay out. One sentence carrying all three reads as the
            // same fact three times, with the thing to do buried in the middle.
            $parts = \App\Services\KycService::refusalParts($me, $pending);
            $msg   = $parts['title'] . '. ' . $parts['message'] . ' ' . $parts['detail'];
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
            }
            return redirect()->back()
                ->with('error', $msg)
                ->with('error_parts', $parts);
        }

        if ($saleId === '') {
            return redirect()->to('properties/purchasehistory')->with('error', 'No sale specified.');
        }

        // Submitting the request is the commitment point — it holds the uplines'
        // commission. The scanned documents may be uploaded now OR later (within
        // the allowed window; see uploadRefundDocument). So the PDF is OPTIONAL
        // here and only validated when actually provided.
        $svc        = new RefundService();
        $uploadDays = $svc->documentUploadDays();

        // The user must accept the refund terms & conditions (which include the
        // document-upload deadline) to proceed.
        if ((string) $this->request->getPost('terms_ack') !== '1') {
            return redirect()->back()->with('error', 'Please read and accept the Refund Terms & Conditions to submit your request.');
        }

        $docPath = null;
        $file    = $this->request->getFile('refund_document');
        $providedDoc = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($providedDoc) {
            $rules = [
                'refund_document' => 'uploaded[refund_document]|ext_in[refund_document,pdf]|mime_in[refund_document,application/pdf]|max_size[refund_document,10240]',
            ];
            if (!$this->validate($rules)) {
                return redirect()->back()->with('error', 'The supporting documents must be a single PDF file (max 10 MB). ' . implode(' ', $this->validator->getErrors()));
            }
            if ($file->isValid() && !$file->hasMoved()) {
                helper('upload');
                $docPath = store_private_upload($file);   // signed refund papers stay outside the web folder
            }
        }

        // Optional: how many units this request covers. Blank/0 = the whole
        // sale (unchanged default); createRequest() enforces the min-2 rule
        // and the remaining-units ceiling either way.
        $unitsPosted = trim((string) $this->request->getPost('units'));

        try {
            $refundId = $svc->createRequest($saleId, array_filter([
                'user_id'          => $userId,
                'notes'            => trim((string) $this->request->getPost('notes')) ?: null,
                'request_document' => $docPath,
                'courier_ack'      => true, // implied by accepting the T&C
                'units'            => $unitsPosted !== '' ? (int) $unitsPosted : null,
            ], static fn($v) => $v !== null));
        } catch (\Throwable $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
            }
            return redirect()->to('properties/purchasehistory')->with('error', $e->getMessage());
        }

        // Now that the request is real, archive one authoritative copy of the
        // pre-filled pack, keyed to the new refund_code (previews are never
        // archived). Best-effort — a failure here must not lose the submission.
        if (class_exists('\Dompdf\Dompdf')) {
            try {
                $refund = (new \App\Models\RefundModel())->find($refundId);
                $rows   = $this->paymentModel
                    ->where('sale_id', $saleId)->where('id_user', $userId)
                    ->whereNotIn('status', ['Rejected'])
                    ->orderBy('payment_date', 'ASC')->orderBy('id', 'ASC')->findAll();
                if (! empty($rows)) {
                    $pack = $this->_buildRefundPack($me, $saleId, $rows, $refund['refund_code'] ?? null, (int) ($refund['units'] ?? 0) ?: null);
                    $this->_archiveRefundPack($userId, $saleId, $pack);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Refund pack archive failed for ' . $saleId . ': ' . $e->getMessage());
            }
        }

        $unitsWord = $unitsPosted !== '' ? ((int) $unitsPosted) . ' unit(s) of ' : '';
        if ($docPath) {
            $msg = 'Your refund request for ' . $unitsWord . esc($saleId) . ' has been submitted with documents. The team will verify and process it shortly.';
        } else {
            $deadline = date('d-m-Y', strtotime('+' . $uploadDays . ' days'));
            $msg = 'Your refund request for ' . $unitsWord . esc($saleId) . ' has been submitted and the commission is now on hold. '
                 . 'Please upload your signed, scanned documents by ' . $deadline . ' (within ' . $uploadDays
                 . ' days), or the request will expire and the hold will be released.';
        }
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
        }
        return redirect()->to('properties/purchasehistory')->with('success', $msg);
    }

    /**
     * =====================================================================
     * UPLOAD SIGNED REFUND DOCUMENTS  (user-facing, later stage)
     * =====================================================================
     * After submitting a refund request the user may upload the signed &
     * scanned documents at a later time (within the allowed window). This
     * attaches them to their existing PENDING request; it never places or
     * changes the commission hold, which was set at submission.
     */
    public function uploadRefundDocument()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Invalid request method.');
        }
        $userId = (int) session()->get('user_id');
        $saleId = trim((string) $this->request->getPost('sale_id'));
        if ($saleId === '') {
            return redirect()->to('properties/purchasehistory')->with('error', 'No sale specified.');
        }

        // Expire any overdue requests first, then find this user's still-pending one.
        (new RefundService())->releaseExpiredLocks();
        $refundModel = new \App\Models\RefundModel();
        $refund = $refundModel->where('sale_id', $saleId)->where('user_id', $userId)
            ->where('status', 'pending')->orderBy('id', 'DESC')->first();
        if (!$refund) {
            return redirect()->to('properties/refund-process/' . rawurlencode($saleId))
                ->with('error', 'No pending refund request found for this sale that can accept documents. It may have been processed or expired — you may start a new request.');
        }

        $rules = [
            'refund_document' => 'uploaded[refund_document]|ext_in[refund_document,pdf]|mime_in[refund_document,application/pdf]|max_size[refund_document,10240]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please upload your signed documents as a single PDF file (max 10 MB). ' . implode(' ', $this->validator->getErrors()));
        }
        if ((string) $this->request->getPost('courier_ack') !== '1') {
            return redirect()->back()->with('error', 'Please confirm that you will courier the physical copies of all documents to the ANGC Infra head office.');
        }

        $file    = $this->request->getFile('refund_document');
        $docPath = $refund['request_document'] ?? null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            helper('upload');
            $docPath = store_private_upload($file);
        }

        $refundModel->update((int) $refund['id'], [
            'request_document'     => $docPath,
            'courier_acknowledged' => 1,
        ]);

        return redirect()->to('properties/purchasehistory')
            ->with('success', 'Your signed documents for ' . esc($saleId) . ' have been uploaded. The team will verify and process your refund shortly.');
    }

    /**
     * =====================================================================
     * CANCEL REFUND REQUEST  (user-facing)
     * =====================================================================
     * Lets the user withdraw their own still-pending refund request straight
     * from Purchase History. Releases the commission holds placed at submission.
     */
    public function cancelRefund()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('properties/purchasehistory')->with('error', 'Invalid request method.');
        }
        $userId = (int) session()->get('user_id');
        $saleId = trim((string) $this->request->getPost('sale_id'));
        if ($saleId === '') {
            return redirect()->to('properties/purchasehistory')->with('error', 'No sale specified.');
        }

        $refund = (new \App\Models\RefundModel())
            ->where('sale_id', $saleId)->where('user_id', $userId)
            ->where('status', 'pending')->orderBy('id', 'DESC')->first();
        if (!$refund) {
            return redirect()->to('properties/purchasehistory')
                ->with('error', 'No pending refund request found for this sale to cancel. It may already be under processing.');
        }
        try {
            (new RefundService())->cancelByUser((int) $refund['id'], 'Cancelled by the user from Purchase History.');
        } catch (\Throwable $e) {
            return redirect()->to('properties/purchasehistory')->with('error', $e->getMessage());
        }

        return redirect()->to('properties/purchasehistory')
            ->with('success', 'Your refund request for ' . esc($saleId) . ' has been cancelled and the commission hold released.');
    }

    /**
     * =====================================================================
     * VIEW A SUBMITTED REFUND DOCUMENT  (authenticated stream)
     * =====================================================================
     * Streams the buyer's uploaded refund PDF to the owner or an admin. Serving
     * it through the app (instead of a public URL) both fixes the broken public
     * path and keeps these sensitive documents off the open web.
     */
    public function viewRefundDocument($refundId = null)
    {
        $refund = (new \App\Models\RefundModel())->find((int) $refundId);
        if (!$refund || empty($refund['request_document'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Refund document not found.');
        }

        $userId   = (int) session()->get('user_id');
        $isAdmin  = in_array((int) session()->get('verified'), [4, 8, 9, 10], true);
        if (!$isAdmin && (int) $refund['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody('You are not permitted to view this document.');
        }

        // The path is stored relative to the project root (e.g.
        // public/uploads/refunds/xxx.pdf). Try the sensible on-disk candidates.
        $stored = ltrim((string) $refund['request_document'], '/');
        $candidates = [
            FCPATH . $stored,                                   // new: uploads/refunds/…  · legacy: public/uploads/… (files live under public/public/)
            FCPATH . preg_replace('#^public/#', '', $stored),   // legacy stored path served from the web root
            ROOTPATH . $stored,
            $stored,
        ];
        helper('upload');
        $private = private_upload_path((string) $refund['request_document']);
        $path    = null;
        foreach ($private !== null ? [$private] : $candidates as $c) {
            if (is_file($c)) { $path = $c; break; }
        }
        if ($path === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('The document file is missing on the server.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="refund-' . preg_replace('/[^A-Za-z0-9\-]/', '', (string) $refund['refund_code']) . '.pdf"')
            ->setBody(file_get_contents($path));
    }

    /**
     * =====================================================================
     * COMMISSION DISTRIBUTION FOR A SALE  (admin AJAX, JSON)
     * =====================================================================
     * Returns every commission/income distributed for a given sale_id,
     * grouped by the payment that generated it. Used by the "Show Commission
     * Distribution" action on the Sold Properties (soldlist) admin page so an
     * admin can see exactly how commission was paid out for a sale — which
     * also informs the refund process.
     */
    public function saleCommissions($saleId = null)
    {
        $saleId = trim((string) $saleId);
        if ($saleId === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No sale specified.']);
        }

        $db = \Config\Database::connect();

        // All payment rows for the sale (any user — admin view).
        $rows = $db->table('payments')
            ->select('id, payment_date, created_at, amount_billed, amount_paid, tds_amount, payment_method, status, broker_investor')
            ->where('sale_id', $saleId)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        if (empty($rows)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Sale not found.']);
        }

        $verifiedStatuses = ['Approved', 'Part'];
        $payments   = [];
        $payIndex   = [];   // payment_id => serial
        $paymentIds = [];
        $serial     = 0;
        $totalPaid  = 0.0;
        foreach ($rows as $p) {
            $serial++;
            $pid = (int) $p['id'];
            $payIndex[$pid] = $serial;
            $paymentIds[]   = $pid;
            if (in_array(($p['status'] ?? ''), $verifiedStatuses, true)) {
                $totalPaid += (float) ($p['amount_paid'] ?? 0);
            }
            $payments[] = [
                'serial'         => $serial,
                'date'           => $p['payment_date'] ?? ($p['created_at'] ?? ''),
                'amount_billed'  => (float) ($p['amount_billed'] ?? 0),
                'amount_paid'    => (float) ($p['amount_paid'] ?? 0),
                'tds_amount'     => (float) ($p['tds_amount'] ?? 0),
                'payment_method' => $p['payment_method'] ?? '',
                'status'         => $p['status'] ?? '',
            ];
        }

        $commissions = [];
        $totalCommission = 0.0;
        if (!empty($paymentIds)) {
            $incRows = $db->table('incomes i')
                ->select('i.id, i.id_user, i.payment_id, i.income_type, i.income_details, i.income_amount, i.status,
                          u.first_name, u.last_name, u.ref_code')
                ->join('users u', 'u.id = i.id_user', 'left')
                ->whereIn('i.payment_id', $paymentIds)
                ->whereNotIn('i.status', ['duplicate', 'returned'])
                ->orderBy('i.payment_id', 'ASC')
                ->orderBy('i.income_amount', 'DESC')
                ->get()->getResultArray();

            foreach ($incRows as $inc) {
                $pct = '';
                $details = $inc['income_details'] ?? '';
                if ($details !== '') {
                    $decoded = json_decode($details, true);
                    if (is_array($decoded) && !empty($decoded['rank_differential'])) {
                        $pct = (string) $decoded['rank_differential'];
                    }
                }
                $name = trim((string) ($inc['first_name'] ?? '') . ' ' . (string) ($inc['last_name'] ?? ''));
                $amt  = (float) ($inc['income_amount'] ?? 0);
                $commissions[] = [
                    'pay_serial'  => $payIndex[(int) ($inc['payment_id'] ?? 0)] ?? null,
                    'name'        => $name !== '' ? $name : '—',
                    'ref_code'    => $inc['ref_code'] ?? '',
                    'income_type' => $inc['income_type'] ?? '',
                    'percent'     => $pct,
                    'amount'      => $amt,
                    'status'      => $inc['status'] ?? '',
                ];
                $totalCommission += $amt;
            }
        }

        return $this->response->setJSON([
            'status'           => 'success',
            'sale_id'          => $saleId,
            'payments'         => $payments,
            'commissions'      => $commissions,
            'total_paid'       => $totalPaid,
            'total_commission' => $totalCommission,
        ]);
    }

    /**
     * =====================================================================
     * EXECUTE REFUND  (admin, AJAX/JSON)
     * =====================================================================
     * Initiated from the Sold Properties (soldlist) "Initiate Refund" action.
     * Runs the full refund: create the refund record → claw back commission
     * (instant recovery from upline balances, lien for the rest) → release the
     * units for resale → update project counts → mark the sale's payments
     * Reversed. All inside one transaction (RefundService::executeRefund).
     */
    public function executeRefund()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method.']);
        }

        // Admin-role gate (mirrors the other admin-only actions).
        $verified = (int) session()->get('verified');
        if (!in_array($verified, [4, 8, 9, 10], true)) {
            return $this->response->setStatusCode(403)
                ->setJSON(['status' => 'error', 'message' => 'You are not permitted to process refunds.']);
        }

        $saleId = trim((string) $this->request->getPost('sale_id'));
        $source = $this->request->getPost('source') === 'cancellation' ? 'cancellation' : 'refund';
        $notes  = trim((string) $this->request->getPost('notes'));

        if ($saleId === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No sale specified.']);
        }

        // Documents-verified checkpoint: a customer refund can't be initiated
        // until they have uploaded their signed documents (admin-initiated
        // cancellations, which carry no customer paperwork, are exempt).
        if ($source !== 'cancellation') {
            $pendingRf = (new \App\Models\RefundModel())
                ->where('sale_id', $saleId)->where('status', 'pending')->orderBy('id', 'DESC')->first();
            if ($pendingRf && empty($pendingRf['request_document'])) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'The customer has not uploaded their signed refund documents yet. Verify the documents before initiating the refund.']);
            }
        }

        try {
            $summary = (new RefundService())->executeRefund($saleId, [
                'source'       => $source,
                'initiated_by' => (int) session()->get('user_id'),
                'notes'        => $notes !== '' ? $notes : null,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }

        if (!empty($summary['refund_id'])) {
            (new RefundService())->notifyMember((int) $summary['refund_id'], 'processing', $summary);
        } else {
            $rfRow = \Config\Database::connect()->table('refunds')->select('id')->where('sale_id', $saleId)->orderBy('id', 'DESC')->get()->getRowArray();
            if ($rfRow) { (new RefundService())->notifyMember((int) $rfRow['id'], 'processing', $summary); }
        }

        // Build an informative message, including any liens placed (held amounts).
        $msg = 'Refund ' . $summary['refund_code'] . ' processed for ' . esc($saleId)
             . '. Commission recovered ₹' . number_format($summary['commission_recovered'], 2)
             . '; refundable now ₹' . number_format($summary['amount_refundable'], 2) . '.';
        if (!empty($summary['liens'])) {
            $msg .= ' ₹' . number_format($summary['lien_held'], 2)
                  . ' is held under lien (already-withdrawn commission) and will be released as those members earn further commission.';
        }

        return $this->response->setJSON([
            'status'   => 'success',
            'message'  => $msg,
            'summary'  => $summary,
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }

    public function SoldPropertyList() {
        // All payment rows for sold-property sales (across users). The view
        // consolidates these into one parent row per sale_id with an
        // expandable child table of every individual payment record.
        $scope   = new \App\Services\ProjectScopeService();
        $history = $this->paymentModel->findAllSoldPropertyPayments($scope->resolve());

        // Sale ids the user has REQUESTED a refund for (status 'pending'); the
        // "Initiate Refund" action shows only for these. Already-processed sales
        // (processing/completed) are excluded so the button doesn't reappear.
        $requested = [];
        $pendReq = (new \App\Models\RefundModel())
            ->select('sale_id')->where('status', 'pending')->findAll();
        foreach ($pendReq as $pr) $requested[$pr['sale_id']] = true;

        $data = array_merge([
            'title'           => 'Sold Properties',
            'payments'        => $history,
            'requestedSales'  => $requested,
        ], $scope->viewData());
        return view('properties/soldproperties', $data);
    }

    public function userPurchaseHistory($id = null) {
        $data = ['title' => 'User Purchase History'];
        return view('properties/userpurchasehistory', $data);
    }

    /**
     * Projects this member may book a registry for: the ones they hold a
     * verified purchase in.
     *
     * Registry calendars are per project, so the member must be pinned to one
     * before any dates are shown. With exactly one the choice is made for them;
     * with more than one they pick.
     *
     * @return array<int,array> project rows, ordered
     */
    private function registryEligibleProjects(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        return (new \App\Services\ProjectScopeService($this->projectModel))
            ->projectsForUser($userId);
    }

    public function registryProcess($year = null, $month = null) {
        $userId = (int) session()->get('user_id');

        // ── Which project's registry is being booked ──────────────────────
        // Registry is project-specific: each project has its own dates and
        // slots. A member with a single project awaiting registry goes straight
        // to that project's calendar; a member with more than one chooses the
        // project first.
        $registryProjects = $this->registryEligibleProjects($userId);
        $requestedProject = (int) ($this->request->getPost('project_id')
                                ?: $this->request->getGet('project_id')
                                ?: 0);

        $eligibleIds = array_map(static fn($p) => (int) $p['id'], $registryProjects);

        if ($requestedProject > 0 && in_array($requestedProject, $eligibleIds, true)) {
            $registryProjectId = $requestedProject;
        } elseif (count($eligibleIds) === 1) {
            $registryProjectId = $eligibleIds[0];      // only one — skip the chooser
        } else {
            $registryProjectId = null;                  // none, or must choose
        }

        if ($this->request->getMethod() === 'POST') {
            $selectedDate = $this->request->getPost('selected_date');
            $selectedSlot = $this->request->getPost('selected_slot');
            $cancelPrevious = $this->request->getPost('cancel_previous');
            // var_dump($selectedDate);exit();
            if (empty($selectedDate) || empty($selectedSlot)) {
                return redirect()->back()->with('error', 'Please select both a date and a time slot.');
            }

            if ($registryProjectId === null) {
                return redirect()->back()->with('error', 'Please choose which project you are booking the registry for.');
            }

            $db = \Config\Database::connect();
            $builder = $db->table('registry_bookings');

            // Slot uniqueness is per PROJECT: two projects register at different
            // offices, so the same date and time may legitimately be taken in
            // both. Checking globally would let one project block every other.
            $existing = $builder->where('project_id', $registryProjectId)
                                ->where('booking_date', $selectedDate)
                                ->where('booking_time', $selectedSlot)
                                ->whereIn('status', ['Pending', 'Confirmed', 'Processed'])
                                ->get()->getRow();

            if ($existing) {
                 return redirect()->back()->with('error', 'Sorry, this slot is already booked.');
            }
            
            // One open booking PER PROJECT, not one overall. A member who buys
            // into two projects needs two registries; the old global rule made
            // the second impossible to book.
            $today = Time::now('Asia/Kolkata')->toDateString();
            $futureBooking = $builder->where('user_id', $userId)
                                     ->where('project_id', $registryProjectId)
                                     ->where('booking_date >=', $today)
                                     ->whereIn('status', ['Pending', 'Confirmed'])
                                     ->get()->getRow();
                                     
            if ($futureBooking && $cancelPrevious != '1') {
                return redirect()->back()->withInput()->with('confirm_rebook', true);
            }
            
            if ($futureBooking && $cancelPrevious == '1') {
                $builder->where('id', $futureBooking->id)->update(['status' => 'Cancelled', 'updated_at' => date('Y-m-d H:i:s')]);
            }

            $builder->insert([
                'user_id'      => $userId,
                'project_id'   => $registryProjectId,
                'booking_date' => $selectedDate,
                'booking_time' => $selectedSlot,
                'status'       => 'Pending',
                'created_at'   => date('Y-m-d H:i:s')
            ]);

            return redirect()->to('/properties/registryprocess')->with('success', 'Registry slot booked!');
        }

        if ($year === null || $month === null) {
            $displayDate = Time::now();
        } else {
            try { $displayDate = Time::createFromDate($year, $month, 1); } catch (\Exception $e) { $displayDate = Time::now(); }
        }
        
        $startDate = $displayDate->toDateString(); 
        $endDate = (clone $displayDate)->addMonths(1)->subDays(1)->toDateString();

        // Only the chosen project's dates and slots. Until a project is chosen
        // there is no calendar to show — the view renders the chooser instead.
        $availableDates = $registryProjectId !== null
            ? $this->registryDateModel->getMonthlyAvailability($startDate, $endDate, $registryProjectId)
            : [];
        
        $db = \Config\Database::connect();
        $existingBookings = $registryProjectId === null ? [] : $db->table('registry_bookings')
                               ->where('project_id', $registryProjectId)
                               ->where('booking_date >=', $startDate)
                               ->where('booking_date <=', $endDate)
                               ->whereIn('status', ['Pending', 'Confirmed', 'Processed'])
                               ->get()->getResultArray();
                               
        $bookedLookup = [];
        foreach ($existingBookings as $booking) {
            $bookedLookup[$booking['booking_date']][$booking['booking_time']] = true;
        }

        $availableDatesFiltered = [];
        foreach ($availableDates as $dateString => $record) {
            if (isset($record['is_available']) && $record['is_available'] == 1) {
                $slots = [];
                if (!empty($record['time_slots'])) {
                    $rawSlots = json_decode($record['time_slots'], true);
                    if (is_array($rawSlots)) {
                        foreach ($rawSlots as $time) {
                            $slots[] = ['time' => $time, 'booked' => isset($bookedLookup[$dateString][$time])];
                        }
                    }
                }
                if (!empty($slots)) $availableDatesFiltered[$dateString] = $slots; 
            }
        }
        
        $now = Time::now();
        $minSelectableDate = $now->addDays(7)->toDateString(); 

        $data = [
            // Registry project context: the projects this member has awaiting
            // registry, and which one is currently selected. With exactly one
            // the view skips the chooser and shows its calendar directly.
            'registryProjects'    => $registryProjects,
            'registryProjectId'   => $registryProjectId,
            'registryProjectName' => $registryProjectId !== null
                ? ($this->projectModel->find($registryProjectId)['project_name'] ?? '')
                : '',
            'availableDates' => $availableDatesFiltered, 
            'displayYear' => $displayDate->getYear(),
            'displayMonth' => $displayDate->getMonth(),
            'currentMonthTime' => $now, 
            'minSelectableDate' => $minSelectableDate,
        ];

        return view('properties/registryprocess', $data);
    }

    /**
     * POST  payments/savetdschallan
     * Saves TDS challan number, payment date, and uploads challan + receipt files.
     * Marks tds_status = 'Paid' on the payments row.
     */
    public function saveTdsChallan()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.'])->setStatusCode(400);
        }

        $paymentId  = (int) $this->request->getPost('payment_id');
        $challanNo  = trim($this->request->getPost('tds_challan_no'));
        $payDate    = trim($this->request->getPost('tds_payment_date'));

        // Basic validation
        if (!$paymentId || !$challanNo || !$payDate) {
            return $this->response->setJSON(['success' => false, 'message' => 'All fields are required.']);
        }

        // Validate date format (YYYY-MM-DD or DD-MM-YYYY accepted)
        $parsedDate = date_create_from_format('d-m-Y', $payDate);
        if (!$parsedDate) {
            $parsedDate = date_create_from_format('Y-m-d', $payDate);
        }
        if (!$parsedDate) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid date format. Use DD-MM-YYYY.']);
        }
        $formattedDate = $parsedDate->format('Y-m-d');

        // Verify the payment record belongs to the logged-in user
        $userId  = esc(session()->get('user_id'));
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || (int)$payment['id_user'] !== (int)$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Payment not found.']);
        }

        if ($payment['tds_status'] === 'Paid') {
            return $this->response->setJSON(['success' => false, 'message' => 'TDS already marked as paid.']);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $maxSize      = 5 * 1024 * 1024; // 5 MB

        $challanFile  = $this->request->getFile('tds_challan_file');
        $receiptFile  = $this->request->getFile('tds_receipt_file');

        foreach (['tds_challan_file' => $challanFile, 'tds_receipt_file' => $receiptFile] as $fieldName => $file) {
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON(['success' => false, 'message' => 'File upload error for ' . $fieldName . '.']);
            }
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Only PDF, JPG and PNG files are allowed.']);
            }
            if ($file->getSize() > $maxSize) {
                return $this->response->setJSON(['success' => false, 'message' => 'File size must not exceed 5 MB.']);
            }
        }

        // Store compliance documents outside the public web root. They are
        // served later through SecureFileController after ownership checks.
        helper('upload');
        try {
            $challanStorePath = store_private_upload($challanFile);
            $receiptStorePath = store_private_upload($receiptFile);
        } catch (\Throwable $e) {
            log_message('error', 'TDS document storage failed: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Could not store the uploaded documents.'])->setStatusCode(500);
        }

        // ---- Update the payments record ----
        $db = \Config\Database::connect();
        $db->table('payments')->update([
            'tds_challan_no'    => $challanNo,
            'tds_payment_date'  => $formattedDate,
            'tds_status'        => 'Paid',
            'tds_challan_file'  => $challanStorePath,   // store path; add column if missing (see note)
            'tds_receipt_file'  => $receiptStorePath,
        ], ['id' => $paymentId]);

        return $this->response->setJSON(['success' => true, 'message' => 'TDS details saved successfully.']);
    }

    /**
     * GET  payments/gettdsdetails/{id}
     * Returns TDS file paths for the view-only modal (Paid status).
     */
    public function getTdsDetails($id = null)
    {
        if ($id === null) {
            $id = $this->request->getUri()->getSegment(3);
        }

        $userId  = esc(session()->get('user_id'));
        $payment = $this->paymentModel->find((int)$id);

        if (!$payment || (int)$payment['id_user'] !== (int)$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not found.'])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success'      => true,
            'challan_file' => $payment['tds_challan_file'] ?? '',
            'receipt_file' => $payment['tds_receipt_file'] ?? '',
            'challan_no'   => $payment['tds_challan_no']   ?? '',
            'tds_date'     => $payment['tds_payment_date'] ?? '',
        ]);
    }

    public function AgreementProcess() {
        $data = ['title' => 'Agreement Process'];
        return view('properties/agreementprocess', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add New Property',
            'validation' => \Config\Services::validation(),
            'property' => null,
            'create' => '0',
        ];
        return view('properties/form', $data);
    }

    public function store()
    {
        $rules = ['name' => 'required', 'location' => 'required', 'area_sq_ft' => 'required|numeric', 'base_price_per_sq_ft' => 'required|numeric'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->propertyModel->save($this->request->getPost());
        return redirect()->to('/properties/list')->with('success', 'Property created successfully.');
    }

    public function edit($id = null)
    {
        $property = $this->propertyModel->find($id);
        if (!$property) return redirect()->to('/properties')->with('error', 'Property not found.');

        $data = ['title' => 'Edit Property', 'property' => $property];
        return view('templates/header', $data) . view('properties/form', $data) . view('templates/footer');
    }

    public function update($id = null)
    {
        $rules = ['name' => 'required', 'location' => 'required', 'area_sq_ft' => 'required|numeric', 'base_price_per_sq_ft' => 'required|numeric', 'status' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->propertyModel->update($id, $this->request->getPost());
        return redirect()->to('/properties/list')->with('success', 'Property updated successfully.');
    }

    public function delete($id = null)
    {
        $this->propertyModel->delete($id);
        return redirect()->to('/properties')->with('success', 'Property deleted successfully.');
    }

    public function list(){
        return view('properties/list', ['csrf_token' => csrf_token(), 'csrf_hash'  => csrf_hash()]);
    }

    public function soldlist(){
        return view('properties/soldlist', ['csrf_token' => csrf_token(), 'csrf_hash'  => csrf_hash()]);
    }

    public function getRecords()
    {
        $propertyDataModel = new PropertyDataTableModel();
        $recordsTotal = $propertyDataModel->count_all();
        $recordsFiltered = $propertyDataModel->count_filtered();
        $records = $propertyDataModel->get_datatables();
        
        $data = [];
        foreach ($records as $record) {
            $row = [esc($record->id), esc($record->name), esc($record->location), esc($record->area_per_unit).' Mt.', '&#8377; '.esc($record->unit_base_price).'/-', esc($record->status)];
            $data[] = $row;
        }

        return $this->response->setJSON(["draw" => $this->request->getPost('draw'), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsFiltered, "data" => $data]);
    }

    public function getSoldRecords()
    {
        $propertyDataModel = new PropertyDataTableModel();
        $recordsTotal = $propertyDataModel->count_soldall();
        $recordsFiltered = $propertyDataModel->count_soldfiltered();
        $records = $propertyDataModel->get_solddatatables();
        
        $data = [];
        foreach ($records as $record) {
            $row = [esc($record->id), esc($record->name), esc($record->location), esc($record->area), esc($record->status)];
            $data[] = $row;
        }

        return $this->response->setJSON(["draw" => $this->request->getPost('draw'), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsFiltered, "data" => $data]);
    }

    public function uploadRegistryForm(){
        return view('registry/uploadregistry', []);
    }

    public function setRegistrySlot(){
        return view('registry/registryslot', []);
    }

    public function registryBookingsList(){
        $data = ['title' => 'Registry Bookings List', 'csrf_token' => csrf_token(), 'csrf_hash' => csrf_hash()];
        return view('registry/bookings_list', $data);
    }

    public function getRegistryBookingsRecords()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');
        $builder->select('registry_bookings.*, users.name as user_name, users.email as user_email');
        $builder->join('users', 'users.id = registry_bookings.user_id', 'left');
        
        $recordsTotal = $builder->countAllResults(false);
        $records = $builder->orderBy('booking_date', 'DESC')->orderBy('booking_time', 'ASC')->get()->getResult();
        
        $data = [];
        foreach ($records as $record) {
            $badgeClass = 'bg-secondary';
            if ($record->status == 'Pending') $badgeClass = 'bg-warning text-dark';
            if ($record->status == 'Confirmed') $badgeClass = 'bg-success';
            if ($record->status == 'Cancelled') $badgeClass = 'bg-danger';
            if ($record->status == 'Processed') $badgeClass = 'bg-primary';
            if ($record->status == 'Missed') $badgeClass = 'bg-dark';

            $data[] = [
                esc($record->id),
                esc($record->user_name) . '<br><small>' . esc($record->user_email) . '</small>',
                date('d M Y', strtotime($record->booking_date)),
                esc($record->booking_time),
                '<span class="badge ' . $badgeClass . '\">' . esc($record->status) . '</span>',
                date('d M Y h:i A', strtotime($record->created_at))
            ];
        }

        return $this->response->setJSON(["draw" => intval($this->request->getPost('draw')), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsTotal, "data" => $data]);
    }
}
