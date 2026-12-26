<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProjectModel;

class ProjectController extends BaseController
{
    protected $projectModel;
    protected $db;

    /** Purchases additional charges can apply to. */
    private const CHARGE_KINDS = ['plot', 'house', 'shop'];

    /** The admin's own additional charges (name, basis, amount, for) as stored JSON; incomplete rows are dropped. */
    private static function extraChargesFromPost(array $names, array $bases, array $amounts, array $fors = []): ?string
    {
        $out = [];
        foreach ($names as $i => $name) {
            $name   = mb_substr(trim((string) $name), 0, 60);
            $basis  = (string) ($bases[$i] ?? '');
            $amount = round((float) ($amounts[$i] ?? 0), 2);
            // which purchases this charge applies to (plot / house / shop); none ticked = the charge is dropped
            $for    = array_values(array_intersect(self::CHARGE_KINDS, explode(',', (string) ($fors[$i] ?? implode(',', self::CHARGE_KINDS)))));
            if ($name === '' || ! in_array($basis, ['fixed', 'per_sqyd', 'percent'], true) || $amount <= 0 || $for === []) {
                continue;
            }
            $out[] = ['name' => $name, 'basis' => $basis, 'amount' => $basis === 'percent' ? min(100.0, $amount) : $amount, 'for' => $for];
        }

        return $out === [] ? null : json_encode($out, JSON_UNESCAPED_UNICODE);
    }

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url']);
    }

    public function list()
    {
        $data['projects'] = $this->projectModel->findAll();
        return view('projects/list', $data);
    }

    /**
     * AJAX: the project's value — total, available, on hold, booked and sold, and the money received — read
     * live from the database each time (ProjectPlotModel::valueForProject). The "Total project value" popup
     * asks for it when opened and again every few seconds while it stays open.
     */
    public function value(int $id)
    {
        if (! $this->projectModel->find($id)) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Project not found.']);
        }

        return $this->response->setJSON((new \App\Models\ProjectPlotModel())->valueForProject($id));
    }

    /**
     * Set a project's lifecycle status (Active / Disabled / Sold Out / Completed).
     *
     * Only an ACTIVE project accepts a NEW purchase. Every other state still lets
     * existing buyers see their property and payment history and pay outstanding
     * dues — those run through the top-up routes, which are never gated by status.
     *
     * Choosing a status here marks it admin-set, so the automatic sold-out sync
     * will not overwrite the decision.
     */
    public function setStatus()
    {
        // Every outcome returns to the projects list (the only page with this form). redirect()->back() used the
        // last page the session remembered, which sent admins to Project Access when that was opened in between.
        $projectId = (int) $this->request->getPost('project_id');
        $status    = (string) $this->request->getPost('status');
        $note      = trim((string) $this->request->getPost('status_note'));

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            return redirect()->to(site_url('projects/list'))->with('error', 'Project not found.');
        }
        if (!array_key_exists($status, \App\Models\ProjectModel::STATUSES)) {
            return redirect()->to(site_url('projects/list'))->with('error', 'Unknown project status.');
        }

        $before = $project['status'] ?? 'active';
        if ($before === $status) {
            return redirect()->to(site_url('projects/list'))->with('success', 'Status unchanged.');
        }

        // Marking Active hands control back to the automatic sold-out sync, so it
        // cannot sit "Active" while genuinely having no inventory left.
        $manual = $status !== \App\Models\ProjectModel::STATUS_ACTIVE;
        $this->projectModel->setStatus($projectId, $status, $note ?: null, $manual);

        $msg = esc($project['project_name']) . ' is now ' . strtoupper(str_replace('_', ' ', $status)) . '.';
        if ($status !== \App\Models\ProjectModel::STATUS_ACTIVE) {
            $msg .= ' New purchases are closed; existing buyers keep access to their property, history and dues.';
        } else {
            // Re-evaluate immediately — if there is genuinely nothing sellable,
            // the sync flips it straight back to Sold Out.
            $synced = $this->projectModel->syncSoldOut($projectId);
            if ($synced === \App\Models\ProjectModel::STATUS_SOLD_OUT) {
                $msg = esc($project['project_name'])
                     . ' has no sellable inventory, so it stays SOLD OUT. Release stock (or add plots) to reopen it.';
            }
        }

        return redirect()->to(site_url('projects/list'))->with('success', $msg);
    }

    /**
     * Shows the creation form (initial landing)
     */
    public function index()
    {
        return view('projects/index');
    }

    /**
     * Refactored Create/Store Method
     * Handles Project data, Relational Khasras, Relational Pricing Tiers, and Multi-Image Uploads.
     */
    /**
     * Why this project's type can no longer be changed, or NULL if it still can.
     *
     * `project_type` decides which purchase experience a buyer gets: 'unit'
     * shows the quantity picker, 'plot' shows the interactive layout map and
     * sells named plots out of project_plots. It is chosen once, at creation,
     * because switching it later strands whatever has already been committed:
     *
     *   plot -> unit  the layout map stops being reachable, and any held,
     *                 booked or sold plot is orphaned — still owned by a member,
     *                 no longer visible on any screen.
     *   unit -> plot  the purchase page switches to a map for a project that has
     *                 no plot inventory, so nobody can buy anything, while the
     *                 units already sold carry on existing.
     *
     * Neither is recoverable by flipping the field back, because bookings made
     * in between are keyed to one model or the other. So the field is open only
     * while nothing depends on it.
     *
     * A brand-new project has no commitments, which is the case that matters —
     * it makes the type editable exactly when someone is setting the project up.
     */
    private function projectTypeLockReason(int $projectId): ?string
    {
        if ($projectId <= 0) {
            return null;   // creating — nothing can depend on it yet
        }

        $reasons = [];

        $payments = (int) $this->db->table('payments')
            ->where('project_id', $projectId)
            ->whereNotIn('status', ['Abandoned', 'Rejected'])
            ->countAllResults();
        if ($payments > 0) {
            $reasons[] = $payments . ' payment' . ($payments === 1 ? '' : 's') . ' recorded';
        }

        try {
            $plots = (int) $this->db->table('project_plots')
                ->where('project_id', $projectId)->countAllResults();
            if ($plots > 0) {
                $reasons[] = $plots . ' plot' . ($plots === 1 ? '' : 's') . ' in inventory';
            }
        } catch (\Throwable $e) {
            // project_plots absent on an un-migrated database — payments alone decide.
        }

        return $reasons === [] ? null : implode(' and ', $reasons);
    }

    public function create($id = null)
    {
        if ($this->request->getPost()) {
            if ($id && !$this->projectModel->find($id)) {
                return redirect()->to('/projects/list')->with('error', 'Project not found.');
            }
            // The form offers "Plot" and "Housing" as checkboxes; fold them into the one
            // project_type value (plot / housing / both) the rest of the app works with.
            // The Project Type dropdown names the kinds of property (residential / commercial plot,
            // residential house, commercial building); plots and houses map onto those two.
            $propTypes = array_values(array_intersect(
                array_keys(\App\Models\ProjectModel::PROPERTY_TYPES),
                (array) $this->request->getPost('property_types')
            ));
            if ($this->request->getPost('types_present') && $this->projectTypeLockReason((int) $id) === null) {
                $wantPlot    = $propTypes !== [] ? (bool) array_intersect($propTypes, ['res_plot', 'com_plot']) : (bool) $this->request->getPost('type_plot');
                $wantHousing = $propTypes !== [] ? (bool) array_intersect($propTypes, ['res_house', 'com_building']) : (bool) $this->request->getPost('type_housing');
                if (!$wantPlot && !$wantHousing) {
                    return redirect()->back()->withInput()->with('error', 'Choose at least one project type (residential / commercial plot, residential house or commercial building).');
                }
                $post = $this->request->getPost();
                $post['project_type'] = ($wantPlot && $wantHousing) ? 'both' : ($wantHousing ? 'housing' : 'plot');
                $this->request->setGlobal('post', $post);
            }

            $rules = [
                'project_name' => 'required|max_length[255]',
                'project_size' => 'permit_empty|numeric|greater_than_equal_to[0]',   // the plots' total, worked out on save
                'project_size_unit' => 'required|in_list[Sq. Meters,Sq. Feet,Sq. Yards,Acres]',
                'total_units' => 'permit_empty|is_natural_no_zero',
                'unit_base_price' => 'required|numeric|greater_than[0]',
                'project_base_percent' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[99.99]',
                'min_withdrawal_value' => 'required|is_natural',
                'units_sold' => 'permit_empty|is_natural',
                'project_type' => 'permit_empty|in_list[unit,plot,housing,both]',
                'project_address' => 'permit_empty|max_length[255]',
                'rera_numbers' => 'permit_empty|max_length[255]',
                'city' => 'permit_empty|max_length[100]',
                'state' => 'permit_empty|max_length[100]',
                'pin_code' => 'permit_empty|max_length[20]',
                'country' => 'permit_empty|max_length[100]',
                'location' => 'permit_empty|max_length[255]',
            ];
            // Housing is priced per house type (plot + building cost), not per sq.yd.
            $effType = (string) $this->request->getPost('project_type');
            if ($effType === '' && $id) {
                $effType = (string) ($this->projectModel->find($id)['project_type'] ?? '');
            }
            $isHousing = in_array($effType, ['housing', 'both'], true);

            // Offered price per sq.yd (the project's base price) = basic selling price less the inaugural discount,
            // as on the company's sheet (20,950 - 5,000 = 15,950). With no BSP entered, the offered price is typed directly.
            $offeredPrice = round((float) $this->request->getPost('unit_base_price'), 2);
            $bspPrice     = round((float) $this->request->getPost('list_unit_price'), 2);
            $launchDisc   = round(max(0, (float) $this->request->getPost('launch_discount_per_unit')), 2);
            if ($bspPrice > 0) {
                if ($launchDisc >= $bspPrice) {
                    return redirect()->back()->withInput()->with('error', 'The inaugural discount must be less than the basic selling price.');
                }
                $offeredPrice = round($bspPrice - $launchDisc, 2);
            } else {
                $bspPrice   = null;
                $launchDisc = 0.0;
            }
            $houseRows = [];
            $stageRows = [];
            $plotStageRows = [];
            // Ready-made house types are off for now (the form no longer posts them): houses are designed by the buyer
            // (House builder). Saved ones are left as they are.
            $houseTypesPosted = $this->request->getPost('house_name') !== null;
            if ($isHousing) {
                // (the plot rate is required for housing too: a house's plot cost is size x this rate unless overridden)
                $names = (array) ($this->request->getPost('house_name') ?? []);
                foreach ($names as $i => $nm) {
                    $nm = trim((string) $nm);
                    $size = (float) (($this->request->getPost('house_size') ?? [])[$i] ?? 0);
                    $plotCost = (float) (($this->request->getPost('house_plot_cost') ?? [])[$i] ?? 0);
                    $buildCost = (float) (($this->request->getPost('house_build_cost') ?? [])[$i] ?? 0);

                    // How the two costs are worked out: plot cost = size x rate (or fixed); construction
                    // cost = built-up sq.ft x rate (so it grows with the size) or fixed. The server works
                    // them out itself rather than trusting the figures the page computed.
                    $pm = (string) (($_POST['house_plot_mode'] ?? [])[$i] ?? 'fixed');
                    $bm = (string) (($_POST['house_build_mode'] ?? [])[$i] ?? 'fixed');
                    $plotMode  = $pm === 'rate' ? 'rate' : 'fixed';
                    $buildMode = $bm === 'per_sqft' ? 'per_sqft' : 'fixed';
                    $plotRate  = max(0, (float) (($_POST['house_plot_rate'] ?? [])[$i] ?? 0));
                    if ($plotMode === 'rate' && $plotRate <= 0) {
                        $plotRate = $offeredPrice;   // never a different rate than the project's own unless the admin sets one
                    }
                    $consRate  = max(0, (float) (($_POST['house_build_rate'] ?? [])[$i] ?? 0));
                    $consSqft  = max(0, (float) (($_POST['house_build_sqft'] ?? [])[$i] ?? 0));
                    $consGst   = min(100, max(0, (float) (($_POST['house_gst'] ?? [])[$i] ?? 0)));
                    if ($plotMode === 'rate' && $plotRate > 0 && $size > 0) {
                        $plotCost = (float) round($size * $plotRate);
                    }
                    if ($buildMode === 'per_sqft' && $consRate > 0 && $consSqft > 0) {
                        $buildCost = (float) round($consRate * $consSqft);
                        $buildCost += (float) round($buildCost * $consGst / 100);   // GST on the construction cost, entered by the admin
                        // keep the total an exact multiple of the size, so every payment adds up to the price
                        $uAdj = (int) round($size);
                        if ($uAdj > 0 && ($rem = fmod($plotCost + $buildCost, $uAdj)) > 0) {
                            $buildCost += $uAdj - $rem;
                        }
                    }
                    if ($nm === '' && $size <= 0 && $plotCost <= 0 && $buildCost <= 0) {
                        continue;   // untouched blank row
                    }
                    $units = (int) round($size);
                    $total = $plotCost + $buildCost;
                    if ($nm === '' || strlen($nm) > 120 || $units < 1 || $total <= 0 || $plotCost < 0 || $buildCost < 0) {
                        return redirect()->back()->withInput()->with('error', 'Each house type needs a name, a size and costs greater than zero.');
                    }
                    if (fmod($total, $units) !== 0.0) {
                        return redirect()->back()->withInput()->with('error',
                            'House type "' . $nm . '": plot cost + building cost (' . number_format($total) . ') must divide evenly by its size (' . $units
                            . ' sq.yd) so every payment adds up to the exact price.');
                    }
                    $dx = static fn (string $k, int $max = 255) => mb_substr(trim((string) (($_POST[$k] ?? [])[$i] ?? '')), 0, $max);
                    $dn = static fn (string $k) => (($_POST[$k] ?? [])[$i] ?? '') === '' ? null : max(0, (float) ($_POST[$k][$i]));
                    $houseRows[] = [
                        'details' => [
                            'unit_config' => $dx('house_unit_config') ?: null, 'construction_area' => $dx('house_area') ?: null,
                            'plot_dimensions' => $dx('house_dims', 60) ?: null, 'rental_units' => ($u = $dn('house_rental_units')) === null ? null : (int) $u,
                            'rent_min' => $dn('house_rent_min'), 'rent_max' => $dn('house_rent_max'), 'roi_note' => $dx('house_roi_note') ?: null,
                            'plot_cost_mode' => $plotMode, 'plot_rate' => $plotRate ?: null,
                            'building_cost_mode' => $buildMode, 'construction_rate' => $consRate ?: null, 'construction_sqft' => $consSqft ?: null,
                            'construction_gst_percent' => $buildMode === 'per_sqft' && $consGst > 0 ? $consGst : null,
                            'cost_note' => $dx('house_cost_note', 120) ?: null,
                        ],
                        'id' => (int) (($this->request->getPost('house_id') ?? [])[$i] ?? 0),
                        'name' => $nm, 'size_value' => $size, 'plot_cost' => $plotCost, 'building_cost' => $buildCost,
                        'existing_plan' => trim((string) (($this->request->getPost('house_plan_existing') ?? [])[$i] ?? '')),
                        'index' => $i,
                    ];
                }
                if ($houseTypesPosted && !$houseRows) {
                    return redirect()->back()->withInput()->with('error', 'Add at least one house type for a housing project.');
                }

                // Payment stages a buyer of a house follows (first stage paid at checkout). Edited in
                // Payment Plans > Houses; a form that does not post them leaves the saved ones alone.
                $stageRows = $this->request->getPost('stage_label') === null ? null : \App\Services\MilestonePlanService::stagesFromInput(
                    (array) ($this->request->getPost('stage_label') ?? []),
                    (array) ($this->request->getPost('stage_percent') ?? []),
                    (array) ($this->request->getPost('stage_days') ?? []),
                    (array) ($this->request->getPost('stage_timeline') ?? [])
                );
                if (is_string($stageRows)) {
                    return redirect()->back()->withInput()->with('error', $stageRows);
                }
            }
            // Plot payment plan (company sheet: 10% earnest, then 30% at 30 / 60 / 90 days). Offered only
            // when the admin switches it on; the shares are of the basic cost and must add up to 100%.
            // Edited in Payment Plans > Plots; a form that does not post the switch leaves the saved stages alone.
            $plotStagesPosted = $this->request->getPost('plot_staged_present') !== null;
            $plotPlanOn = $plotStagesPosted && in_array($effType, ['plot', 'both'], true) && (bool) $this->request->getPost('plot_staged');
            if ($plotPlanOn) {
                foreach ((array) ($this->request->getPost('pstage_label') ?? []) as $si => $sl) {
                    $sl  = trim((string) $sl);
                    $pct = (float) (($this->request->getPost('pstage_percent') ?? [])[$si] ?? 0);
                    if ($sl === '' && $pct <= 0) {
                        continue;
                    }
                    if ($sl === '' || strlen($sl) > 160 || $pct <= 0 || $pct > 100) {
                        return redirect()->back()->withInput()->with('error', 'Each plot payment stage needs a name and a share between 0 and 100%.');
                    }
                    $plotStageRows[] = [
                        'label' => $sl, 'percent' => $pct,
                        'due_days' => max(0, (int) (($this->request->getPost('pstage_days') ?? [])[$si] ?? 0)),
                        'timeline_label' => mb_substr(trim((string) (($this->request->getPost('pstage_timeline') ?? [])[$si] ?? '')), 0, 60) ?: null,
                    ];
                }
                if (count($plotStageRows) < 2 || abs(array_sum(array_column($plotStageRows, 'percent')) - 100) > 0.001) {
                    return redirect()->back()->withInput()->with('error', 'The plot payment plan needs at least two stages that add up to exactly 100%.');
                }
            }
            if (!$this->validateData($this->request->getPost(), $rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            if ((int) $this->request->getPost('units_sold') > (int) $this->request->getPost('total_units')) {
                return redirect()->back()->withInput()->with('error', 'Units sold cannot exceed total units.');
            }
            foreach (['khasra_no', 'khasra_units', 'khasra_sold', 'tier_start', 'tier_end', 'tier_value', 'tier_step'] as $field) {
                $value = $this->request->getPost($field);
                if ($value !== null && (!is_array($value) || count(array_filter($value, 'is_array')) > 0)) {
                    return redirect()->back()->withInput()->with('error', 'Invalid mapping or pricing rows.');
                }
            }
            foreach ($this->request->getPost('khasra_no') ?? [] as $i => $no) {
                $total = ($this->request->getPost('khasra_units') ?? [])[$i] ?? '';
                $sold = ($this->request->getPost('khasra_sold') ?? [])[$i] ?? '0';
                if (trim($no) === '' || strlen($no) > 100 || !ctype_digit((string) $total)
                    || (int) $total < 1 || !ctype_digit((string) $sold) || (int) $sold > (int) $total) {
                    return redirect()->back()->withInput()->with('error', 'Each khasra needs a number, positive total units, and sold units between zero and its total.');
                }
            }
            $previousEnd = 0;
            foreach ($this->request->getPost('tier_start') ?? [] as $i => $start) {
                $end = ($this->request->getPost('tier_end') ?? [])[$i] ?? '';
                $step = ($this->request->getPost('tier_step') ?? [])[$i] ?? '';
                $value = ($this->request->getPost('tier_value') ?? [])[$i] ?? '';
                if (!ctype_digit((string) $start) || (int) $start <= $previousEnd
                    || !ctype_digit((string) $end) || (int) $end < (int) $start
                    || !ctype_digit((string) $step) || (int) $step < 1
                    || !is_numeric($value) || (float) $value < 0) {
                    return redirect()->back()->withInput()->with('error', 'Pricing tiers must have ordered, non-overlapping ranges, a positive step, and a non-negative increase.');
                }
                $previousEnd = (int) $end;
            }
            foreach ($this->request->getFileMultiple('project_images_upload') ?? [] as $file) {
                if ($file->getError() === UPLOAD_ERR_NO_FILE) continue;
                if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024
                    || !in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
                    return redirect()->back()->withInput()->with('error', 'Upload valid JPG, PNG, WebP or GIF images up to 5 MB each.');
                }
            }
            // 1. Prepare Main Project Data
            $projectData = [
                'project_name'          => $this->request->getPost('project_name'),
                // not on the form any more: the layout area is the plots' total (syncProjectTotals), kept as is until then
                'project_size'          => $this->request->getPost('project_size') ?? ($id ? ($this->projectModel->find($id)['project_size'] ?? 0) : 0),
                'project_size_unit'     => $this->request->getPost('project_size_unit') ?? 'Sq. Meters',
                // Plot projects have no unit count: the layout area stands in.
                'total_units'           => $this->request->getPost('total_units') ?: max(1, (int) ceil((float) $this->request->getPost('project_size'))),
                // set on Projects > Project Access; a form without the field keeps the saved choice
                'access_mode'           => in_array($this->request->getPost('access_mode'), ['all', 'selected'], true) ? $this->request->getPost('access_mode')
                    : ($id ? ($this->projectModel->find($id)['access_mode'] ?? 'all') : 'all'),
                'unit_base_price'       => $offeredPrice,
                'list_unit_price'       => $bspPrice,
                'launch_discount_per_unit' => $launchDisc,
                // charges paid at registry (EDC per sq.yd, a fixed maintenance charge, PLC as % of the basic cost)
                'edc_per_sqyd'          => round(max(0, (float) $this->request->getPost('edc_per_sqyd')), 2),
                'maintenance_amount'    => round(max(0, (float) $this->request->getPost('maintenance_amount')), 2),
                'maintenance_per_sqyd'  => round(max(0, (float) $this->request->getPost('maintenance_per_sqyd')), 2),
                'maintenance_label'     => mb_substr(trim((string) $this->request->getPost('maintenance_label')), 0, 60) ?: null,
                'plc_single_percent'    => min(100, round(max(0, (float) $this->request->getPost('plc_single_percent')), 2)),
                'plc_double_percent'    => min(100, round(max(0, (float) $this->request->getPost('plc_double_percent')), 2)),
                'plc_triple_percent'    => min(100, round(max(0, (float) $this->request->getPost('plc_triple_percent')), 2)),
                'shop_rate_per_sqyd'    => round(max(0, (float) $this->request->getPost('shop_rate_per_sqyd')), 2),
                'extra_charges'         => self::extraChargesFromPost((array) $this->request->getPost('extra_name'), (array) $this->request->getPost('extra_basis'), (array) $this->request->getPost('extra_amount'), (array) $this->request->getPost('extra_for')),
                // the switches on Additional Charges (all off = no additional charges for any purchase)
                'charges_for'           => implode(',', array_intersect(self::CHARGE_KINDS, (array) $this->request->getPost('charges_for'))),
                'project_base_percent'  => $this->request->getPost('project_base_percent'),
                'min_withdrawal_value'  => $this->request->getPost('min_withdrawal_value'),
                'is_processing_payment' => $this->request->getPost('is_processing_payment') ?? 0,
                'project_address'       => $this->request->getPost('project_address'),
                'city'                  => $this->request->getPost('city'),
                'state'                 => $this->request->getPost('state'),
                'pin_code'              => $this->request->getPost('pin_code'),
                'country'               => $this->request->getPost('country') ?? 'IN',
                'description'           => $this->request->getPost('description'),
                'location'              => $this->request->getPost('location'),
                'map'                   => $this->request->getPost('map'),
                'khasra_number'         => null // Migration cleanup: explicitly set to null
            ];

            if ($this->request->getPost('rera_numbers') !== null) {
                $projectData['rera_numbers'] = trim((string) $this->request->getPost('rera_numbers'));
            }

            // House builder (Price List): what a buyer's house is priced from. A form without it keeps the saved settings.
            $hbJson = $this->request->getPost('house_builder_json');
            if ($hbJson !== null && $this->db->fieldExists('house_builder', 'projects')) {
                $projectData['house_builder'] = json_encode(\App\Services\HouseBuilderService::clean((array) (json_decode((string) $hbJson, true) ?: [])), JSON_UNESCAPED_UNICODE);
            }

            // The form no longer posts units_sold (plots track their own sales);
            // keep whatever is stored on edit rather than resetting it to 0.
            if ($this->request->getPost('units_sold') !== null) {
                $projectData['units_sold'] = (int) $this->request->getPost('units_sold');
            }

            // The tier grid controls increases; initialise required legacy fields on creation.
            if (!$id) {
                $projectData += [
                    'price_increase_unit' => 'percentage',
                    'price_increase_value' => 0,
                    'price_increase_threshold' => 500,
                ];
            }

            // ── Project type ────────────────────────────────────────────────
            // Enforced here, not by the disabled attribute on the form: a
            // disabled field simply is not submitted, and a crafted POST could
            // name any type it liked. The lock is a server-side rule.
            $postedType = (string) $this->request->getPost('project_type');
            $postedType = in_array($postedType, ['unit', 'plot', 'housing', 'both'], true) ? $postedType : '';

            $typeLock = $this->projectTypeLockReason((int) $id);

            // The chosen property kinds. A locked project keeps its plot / housing split, so only
            // kinds of that same split are kept (residential <-> commercial may still change).
            if ($propTypes !== [] && $this->db->fieldExists('property_types', 'projects')) {
                $keepType = $typeLock === null ? $postedType : (string) ($this->projectModel->find($id)['project_type'] ?? '');
                $propTypes = array_values(array_filter($propTypes, static fn ($c) =>
                    in_array($c, ['res_plot', 'com_plot'], true) ? in_array($keepType, ['plot', 'both'], true) : in_array($keepType, ['housing', 'both'], true)));
                if ($propTypes !== []) {
                    $projectData['property_types'] = implode(',', $propTypes);
                }
            }

            if ($typeLock === null) {
                // Free to set. A create with nothing posted falls back to the
                // column default rather than guessing.
                if ($postedType !== '') {
                    $projectData['project_type'] = $postedType;
                }
            } elseif ($postedType !== '' && $postedType !== ($this->projectModel->find($id)['project_type'] ?? 'unit')) {
                // Someone tried to change a locked type. Refuse the whole save
                // rather than quietly writing everything except this — a silent
                // partial save is how people come to believe a change took.
                return redirect()->back()->withInput()->with(
                    'error',
                    'The project type cannot be changed now — this project has ' . $typeLock . '. '
                    . 'Create a separate project instead; switching would strand what is already committed.'
                );
            }

            // Inventory tab: numbered runs of plots / houses and an optional CSV, created with the project.
            // Checked here, before anything is written, so a bad row is reported instead of half-saving.
            $plotRuns = [];
            $explicitNumbers = $this->request->getPost('run_numbers');
            $runStarts = (array) ($explicitNumbers ?? $this->request->getPost('run_start') ?? []);
            foreach ($runStarts as $ri => $rs) {
                $count = (int) (($this->request->getPost('run_count') ?? [])[$ri] ?? 0);
                if (trim((string) $rs) === '' && $count <= 0
                    && (trim((string) (($this->request->getPost('run_sizes') ?? [])[$ri] ?? '')) === ''
                        || preg_match('/^(house|bld):/', (string) (($this->request->getPost('run_type') ?? [])[$ri] ?? '')))
                    && trim((string) (($this->request->getPost('run_block') ?? [])[$ri] ?? '')) === '') {
                    continue;   // an empty row
                }
                $label = 'Row ' . ($ri + 1) . ': ';
                $numbers = null;
                if ($explicitNumbers !== null) {
                    try {
                        $numbers = \App\Services\InventoryGroupService::numbers((string) $rs);
                        $count = count($numbers);
                    } catch (\InvalidArgumentException $e) {
                        return redirect()->back()->withInput()->with('error', $label . $e->getMessage());
                    }
                }
                $block = trim((string) (($this->request->getPost('run_block') ?? [])[$ri] ?? ''));
                // Type: 'plot' (residential plot), 'shop' (commercial plot), 'house:<type>' (residential house)
                // or 'bld:<type>' (commercial building: a commercial unit priced by its house type).
                $runType = trim((string) (($this->request->getPost('run_type') ?? [])[$ri] ?? 'plot'));
                if (!in_array($runType, ['plot', 'shop'], true) && !($isHousing && preg_match('/^(house|bld):.+$/', $runType))) {
                    return redirect()->back()->withInput()->with('error', $label . 'choose a valid property type.');
                }
                $house   = $isHousing && preg_match('/^(house|bld):(.+)$/', $runType, $mt) ? trim($mt[2]) : '';
                $kind    = ($runType === 'shop' || str_starts_with($runType, 'bld:')) ? 'shop' : 'plot';
                $sizes = [];
                if ($house === '') {
                    try {
                        $sizes = [\App\Services\InventoryGroupService::size((string) (($this->request->getPost('run_sizes') ?? [])[$ri] ?? ''))];
                    } catch (\InvalidArgumentException $e) {
                        return redirect()->back()->withInput()->with('error', $label . $e->getMessage());
                    }
                }
                if ($numbers === null && (!ctype_digit((string) $rs) || !ctype_digit((string) (($this->request->getPost('run_count') ?? [])[$ri] ?? '')) || (int) $rs < 1 || $count < 1 || $count > 2000)) {
                    return redirect()->back()->withInput()->with('error', $label . 'enter a starting number and how many (1 to 2000).');
                }
                if (mb_strlen($block) > 20) {
                    return redirect()->back()->withInput()->with('error', $label . 'the block can be at most 20 characters.');
                }
                $runPost = fn (string $f): string => trim((string) (($this->request->getPost($f) ?? [])[$ri] ?? ''));
                foreach (['run_width' => 'width', 'run_length' => 'length'] as $f => $what) {
                    if ($runPost($f) !== '' && (!is_numeric($runPost($f)) || (float) $runPost($f) < 0 || (float) $runPost($f) > 99999)) {
                        return redirect()->back()->withInput()->with('error', $label . "the {$what} must be a number of feet.");
                    }
                }
                if ($effType === 'housing' && $house === '' && $houseTypesPosted) {
                    return redirect()->back()->withInput()->with('error', $label . 'choose the house type for this run of houses.');
                }
                if ($house !== '' && !in_array($house, array_column($houseRows, 'name'), true)) {
                    return redirect()->back()->withInput()->with('error', $label . 'the house type "' . $house . '" is not in the house types on the Price List tab.');
                }
                if ($house === '' && $sizes === []) {
                    return redirect()->back()->withInput()->with('error', $label . 'enter at least one plot size (sq. yd).');
                }
                $plotRuns[] = [
                    'block' => $block, 'start_no' => (int) $rs, 'count' => $count, 'numbers' => $numbers, 'sizes' => $sizes, 'house' => $house, 'plot_kind' => $kind,
                    'is_corner' => (int) ((($this->request->getPost('run_corner') ?? [])[$ri] ?? '0') === '1'),
                    'facing' => mb_substr(trim((string) (($this->request->getPost('run_facing') ?? [])[$ri] ?? '')), 0, 30),
                    'plc_type' => (string) (($this->request->getPost('run_plc') ?? [])[$ri] ?? ''),
                    'khasra_no' => mb_substr(trim((string) (($this->request->getPost('run_khasra') ?? [])[$ri] ?? '')), 0, 100),
                    // the plot sheet's other columns, the same for every plot of the row
                    'width' => $runPost('run_width'), 'length' => $runPost('run_length'),
                    'front' => mb_substr($runPost('run_front'), 0, 100), 'north' => mb_substr($runPost('run_north'), 0, 100),
                    'south' => mb_substr($runPost('run_south'), 0, 100), 'back' => mb_substr($runPost('run_back'), 0, 100),
                    'remark' => mb_substr($runPost('run_remark'), 0, 255),
                ];
            }
            try {
                $existingNumbers = $id ? array_column((new \App\Models\ProjectPlotModel())->select('plot_no')->where('project_id', $id)->findAll(), 'plot_no') : [];
                \App\Services\InventoryGroupService::validateRanges($plotRuns, $existingNumbers);
            } catch (\InvalidArgumentException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
            $plotsCsv = $this->request->getFile('plots_csv');
            if ($plotsCsv && $plotsCsv->getError() === UPLOAD_ERR_NO_FILE) {
                $plotsCsv = null;
            }
            if ($plotsCsv) {
                return redirect()->back()->withInput()->with('error', 'Load the plot sheet into the list first, check it, then save the project.');
            }
            // The plot sheet as loaded and corrected on the Inventory tab (one JSON field: see the form).
            $sheetPlots = [];
            $sheetUpdates = [];
            $sheetDupes = 0;
            $sheetJson = trim((string) $this->request->getPost('sheet_json'));
            if ($sheetJson !== '') {
                $table = json_decode($sheetJson, true);
                if (!is_array($table) || !array_is_list($table) || count($table) > 5000 || array_filter($table, static fn ($r) => !is_array($r)) !== []) {
                    return redirect()->back()->withInput()->with('error', 'The plot list could not be read. Load the sheet again.');
                }
                $sheet = (new \App\Models\ProjectPlotModel())->plotsFromTable((int) $id, $table);
                if ($sheet['errors'] !== []) {
                    return redirect()->back()->withInput()->with('error', 'Correct the plot list: ' . implode(' ', array_slice($sheet['errors'], 0, 5)));
                }
                $sheetPlots = $sheet['rows'];
                $sheetUpdates = $sheet['updates'];
                $sheetDupes = $sheet['dupes'];
            }
            if (($plotRuns !== [] || $sheetPlots !== []) && !in_array($effType, ['plot', 'housing', 'both'], true)) {
                return redirect()->back()->withInput()->with('error', 'Choose a project type before adding plots.');
            }
            $inventoryNote = '';

            // Price steps by area sold (plots): "after N sq. yd sold, change the rate by +/- X per sq. yd".
            // A form that does not post the section leaves the saved steps alone.
            $slabRows = null;
            if ($this->request->getPost('slab_present') !== null && in_array($effType, ['plot', 'both'], true)) {
                $slabRows = [];
                $rate = $offeredPrice;
                $afters = (array) ($this->request->getPost('slab_after') ?? []);
                $changes = (array) ($this->request->getPost('slab_change') ?? []);
                foreach ($afters as $si => $a) {
                    $a = trim((string) $a);
                    $c = trim((string) ($changes[$si] ?? ''));
                    if ($a === '' && $c === '') {
                        continue;
                    }
                    if (!is_numeric($a) || !is_numeric($c) || (float) $a <= 0 || (float) $c == 0) {
                        return redirect()->back()->withInput()->with('error', 'Each price step needs the area sold (above 0) and a price change (not 0).');
                    }
                    $slabRows[round((float) $a, 2) . ''] = ['after_sqyd' => round((float) $a, 2), 'change_per_sqyd' => round((float) $c, 2)];
                }
                if (count($slabRows) !== count(array_filter($afters, static fn ($a) => trim((string) $a) !== ''))) {
                    return redirect()->back()->withInput()->with('error', 'Two price steps start at the same area sold. Use each area once.');
                }
                ksort($slabRows, SORT_NUMERIC);
                foreach ($slabRows as $s) {
                    $rate += $s['change_per_sqyd'];
                    if ($rate <= 0) {
                        return redirect()->back()->withInput()->with('error', 'After ' . number_format($s['after_sqyd']) . ' sq. yd the price would be ₹0 or less. Lower the decrease.');
                    }
                }
            }

            // Start Transaction to ensure data integrity
            try {
                $this->db->transException(true)->transStart();

                // 2. Insert or Update the Project
                if ($id) {
                    if (!$this->projectModel->update($id, $projectData)) {
                        throw new \RuntimeException('Project update failed.');
                    }
                    $projectId = $id;
                } else {
                    if (!$this->projectModel->insert($projectData)) {
                        throw new \RuntimeException('Project insert failed.');
                    }
                    $projectId = $this->projectModel->getInsertID();
                    // No per-project rank ladder: every project uses the one
                    // global ladder (see RankModel::canonicalProjectId()).

                    // Standard payment plans, ready to edit in Settings.
                    (new \App\Models\PaymentPlanModel())->seedDefaultsForProject((int) $projectId);
                }

                // 3. Handle Khasra Relational Data
                $khasraNos = $this->request->getPost('khasra_no') ?? [];
                if (is_array($khasraNos)) {
                    // Clear existing mapping before re-inserting
                    $this->db->table('project_khasra_details')->where('project_id', $projectId)->delete();
                
                    $khasraUnits = $this->request->getPost('khasra_units');
                    $khasraSold  = $this->request->getPost('khasra_sold');
                
                    foreach ($khasraNos as $index => $no) {
                        if (!empty($no)) {
                            $this->db->table('project_khasra_details')->insert([
                                'project_id'  => $projectId,
                                'khasra_no'   => $no,
                                'total_units' => $khasraUnits[$index] ?? 0,
                                'units_sold'  => $khasraSold[$index] ?? 0
                            ]);
                        }
                    }
                }

                // 3b. Housing: house types (plot + building cost, floor plan)
                if ($isHousing) {
                    if (is_array($stageRows)) {
                        (new \App\Services\MilestonePlanService())->saveHousingStages((int) $projectId, $stageRows);
                    }
                    $files = $this->request->getFiles();
                    $keepIds = [];
                    foreach ($houseTypesPosted ? $houseRows : [] as $hr) {
                        $plan = $hr['existing_plan'] !== '' ? $hr['existing_plan'] : null;
                        $upl  = $files['house_plan'][$hr['index']] ?? null;
                        if ($upl && $upl->getError() === UPLOAD_ERR_OK && $upl->isValid() && !$upl->hasMoved()) {
                            if ($upl->getSize() > 5 * 1024 * 1024
                                || !in_array($upl->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
                                throw new \RuntimeException('Floor plans must be JPG, PNG, WebP or GIF images up to 5 MB.');
                            }
                            $newName = $upl->getRandomName();
                            $upl->move(FCPATH . 'uploads/floorplans', $newName);
                            $plan = 'uploads/floorplans/' . $newName;
                        }
                        $row = [
                            'project_id' => $projectId, 'name' => $hr['name'], 'size_value' => $hr['size_value'],
                            'plot_cost' => $hr['plot_cost'], 'building_cost' => $hr['building_cost'], 'floor_plan' => $plan,
                        ] + $hr['details'];
                        if ($hr['id'] > 0 && $this->db->table('project_house_types')->where('id', $hr['id'])->where('project_id', $projectId)->countAllResults() > 0) {
                            $this->db->table('project_house_types')->where('id', $hr['id'])->update($row);
                            $keepIds[] = $hr['id'];
                        } else {
                            $this->db->table('project_house_types')->insert($row);
                            $keepIds[] = (int) $this->db->insertID();
                        }
                    }
                    // Types removed from the form: drop them unless houses already use them (only when the form has them).
                    $drop = ! $houseTypesPosted ? [] : $this->db->table('project_house_types')->select('id')->where('project_id', $projectId)->whereNotIn('id', $keepIds)->get()->getResultArray();
                    foreach ($drop as $d) {
                        if ($this->db->table('project_plots')->where('house_type_id', $d['id'])->countAllResults() > 0) {
                            throw new \RuntimeException('A house type that already has houses cannot be removed.');
                        }
                        $this->db->table('project_house_types')->where('id', $d['id'])->delete();
                    }
                }

                // 3c. Plot payment plan stages (kind 'plot'); removed when the plan is switched off
                if ($plotStagesPosted && $this->db->tableExists('project_milestones')) {
                    $this->db->table('project_milestones')->where('project_id', $projectId)->where('kind', 'plot')->delete();
                    foreach ($plotStageRows as $si => $sr) {
                        $this->db->table('project_milestones')->insert($sr + ['project_id' => $projectId, 'kind' => 'plot', 'stage_no' => $si + 1]);
                    }
                }

                // 3d. Inventory: the runs and the CSV from the Inventory tab (house types are saved above,
                // so a run of houses can name one).
                if ($plotRuns !== [] || $sheetPlots !== [] || $sheetUpdates !== [] || $sheetDupes > 0) {
                    $plotModel = new \App\Models\ProjectPlotModel();
                    $types = array_column($this->db->table('project_house_types')->select('id, name, size_value')
                        ->where('project_id', $projectId)->get()->getResultArray(), null, 'name');
                    $added = 0;
                    $skipped = 0;
                    foreach ($plotRuns as $run) {
                        $type = $run['house'] !== '' ? ($types[$run['house']] ?? null) : null;
                        if ($type) {
                            $run['sizes'] = [(float) $type['size_value']];   // a house's size comes from its type
                        }
                        $res = $plotModel->addRun((int) $projectId, $run, $type ? (int) $type['id'] : null);
                        if ($res['skipped'] > 0) {
                            throw new \RuntimeException('A plot number was just added by another save. Reload the project and check the numbers. Nothing from this save was added.');
                        }
                        $added += $res['added'];
                        $skipped += $res['skipped'];
                    }
                    // saved plots corrected in the list (only this project's: plotsFromTable checked the ids)
                    foreach ($sheetUpdates as $pid => $set) {
                        $this->db->table('project_plots')->where('id', $pid)->where('project_id', (int) $projectId)->update($set);
                    }
                    if ($sheetPlots !== []) {
                        $phaseId = $plotModel->defaultPhaseId((int) $projectId);
                        foreach (array_chunk($sheetPlots, 500) as $chunk) {
                            $plotModel->insertBatch(array_map(static fn ($r) => ['project_id' => (int) $projectId, 'release_phase_id' => $phaseId] + $r, $chunk));
                        }
                        $added += count($sheetPlots);
                    }
                    $skipped += $sheetDupes;
                    $plotModel->syncProjectTotals((int) $projectId);
                    $inventoryNote = ' ' . $added . ' plot(s) added' . ($skipped ? ", {$skipped} skipped (number already existed)" : '') . '.' . $inventoryNote;
                }

                // 4. Handle Pricing Tiers Relational Data
                $tierStarts = $this->request->getPost('tier_start') ?? [];
                if (is_array($tierStarts)) {
                    // Clear existing tiers before re-inserting
                    $this->db->table('project_pricing_tiers')->where('project_id', $projectId)->delete();
                
                    $tierEnds   = $this->request->getPost('tier_end');
                    $tierValues = $this->request->getPost('tier_value');
                    $tierSteps  = $this->request->getPost('tier_step');

                    foreach ($tierStarts as $index => $start) {
                        if (!empty($start)) {
                            $this->db->table('project_pricing_tiers')->insert([
                                'project_id'     => $projectId,
                                'start_unit'     => $start,
                                'end_unit'       => $tierEnds[$index] ?? 0,
                                'increase_value' => $tierValues[$index] ?? 0,
                                'increase_type'  => 'percentage',
                                'increase_step'  => $tierSteps[$index] ?? 500
                            ]);
                        }
                    }
                }

                // 5. Handle Multiple Image Uploads
                $imageUrls = [];
            
                // A. Preserve existing images (the ones not removed in UI)
                $existing = $this->request->getPost('existing_project_images');
                if (is_array($existing)) {
                    // kept as site-relative paths so the project works on any server
                    $imageUrls = array_values(array_map(static fn ($u) => \App\Models\ProjectModel::relativeImage((string) $u), $existing));
                }

                // B. Process new file uploads
                $files = $this->request->getFiles();
                if (isset($files['project_images_upload'])) {
                    foreach ($files['project_images_upload'] as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            $newName = $file->getRandomName();
                            // Directory: public/uploads/projects/
                            $file->move(FCPATH . 'uploads/projects', $newName);
                            $imageUrls[] = 'uploads/projects/' . $newName;   // relative: re-based on read (ProjectModel::imageUrls)
                        }
                    }
                }

                // C. Update the images JSON field in the main projects table
                $this->projectModel->update($projectId, ['project_images' => json_encode($imageUrls)]);

                if ($slabRows !== null && $this->db->tableExists('project_price_slabs')) {
                    $this->db->table('project_price_slabs')->where('project_id', $projectId)->delete();
                    $now = date('Y-m-d H:i:s');
                    foreach ($slabRows as $s) {
                        $this->db->table('project_price_slabs')->insert($s + ['project_id' => $projectId, 'created_at' => $now, 'updated_at' => $now]);
                    }
                }

                // Commit Transaction
                $this->db->transComplete();
            } catch (\Throwable $e) {
                $this->db->transRollback();
                log_message('error', 'Project save failed: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Unable to save the project. Please check the details and try again.');
            }

            if ($this->db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Critical database error occurred while saving.');
            }

            return redirect()->to('/projects/list')->with('success', 'Project saved successfully.' . $inventoryNote);
        }

        return view('projects/index');
    }

    /**
     * Shows the Edit form with all relational data
     */
    /** Money and rank history: while any of these hold a row for the project, it cannot be deleted. */
    private const PROJECT_HISTORY_TABLES = ['payments', 'incomes', 'income_adjustments', 'refunds', 'payment_penalties',
        'registry_bookings', 'resale_units', 'user_project_totals', 'user_project_rank', 'ranks'];

    /** The project's own setup and inventory, removed with it. */
    private const PROJECT_SETUP_TABLES = ['project_plots', 'project_house_types', 'project_khasra_details', 'project_maps',
        'project_milestones', 'project_price_slabs', 'project_pricing_tiers', 'price_tiers', 'project_release_phases',
        'project_settings', 'project_user_access', 'project_rank_values', 'payment_plans', 'payment_default_units',
        'registry_available_dates', 'coupons', 'roi_codes', 'notifications'];

    /**
     * Delete a project with its setup and inventory (PROJECT_SETUP_TABLES): plots, houses, price list, payment
     * plans, member access, its notifications. Refused once anyone has bought into it or it carries money / rank
     * history (PROJECT_HISTORY_TABLES, or a plot that is not available): set it Disabled instead.
     */
    public function delete($id = null)
    {
        $id = (int) $id;
        $project = $this->projectModel->find($id);
        if (!$project) {
            return redirect()->to('/projects/list')->with('error', 'That project no longer exists.');
        }
        $bought = $this->db->table('project_plots')->where('project_id', $id)->where('status !=', 'available')->countAllResults()
            + (int) $project['units_sold'];
        foreach (self::PROJECT_HISTORY_TABLES as $t) {
            if ($this->db->tableExists($t) && $this->db->fieldExists('project_id', $t)) {
                $bought += $this->db->table($t)->where('project_id', $id)->countAllResults();
            }
        }
        if ($bought > 0) {
            return redirect()->to('/projects/list')->with('error', $project['project_name'] . ' has purchases or income records, so it cannot be deleted. Set its status to Disabled to stop new purchases.');
        }

        $tables = array_filter(self::PROJECT_SETUP_TABLES, fn ($t) => $this->db->tableExists($t) && $this->db->fieldExists('project_id', $t));
        try {
            $this->db->transException(true)->transStart();
            foreach ($tables as $t) {
                $this->db->table($t)->where('project_id', $id)->delete();
            }
            $this->projectModel->delete($id);
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Project delete failed: ' . $e->getMessage());
            return redirect()->to('/projects/list')->with('error', 'The project could not be deleted. Nothing was removed.');
        }
        (new \App\Models\ActivityLogModel())->logActivity('Deleted project #' . $id . ' ' . $project['project_name'], 'project', session()->get('user_id'), session()->get('user_id'));

        return redirect()->to('/projects/list')->with('success', $project['project_name'] . ' was deleted.');
    }

    public function update($id = null)
    {
        $data['project'] = $this->projectModel->find($id);
        if (!$data['project']) return redirect()->to('/projects/list');
        
        // Fetch child tables relationally for the form
        $data['khasras'] = $this->db->table('project_khasra_details')->where('project_id', $id)->get()->getResultArray();
        $data['tiers'] = $this->db->table('project_pricing_tiers')->where('project_id', $id)->orderBy('start_unit', 'ASC')->get()->getResultArray();
        $data['houseTypes'] = (new \App\Models\ProjectPlotModel())->houseTypesForProject((int) $id);
        $data['milestones'] = (new \App\Services\MilestonePlanService())->stagesForProject((int) $id);
        $data['plotStages'] = (new \App\Services\MilestonePlanService())->stagesForProject((int) $id, 'plot');
        $data['priceSlabs'] = \App\Services\ProjectPricingService::slabsFor($this->db, (int) $id);

        // Null while the type is still editable; otherwise why it is not.
        $data['typeLock'] = $this->projectTypeLockReason((int) $id);

        return view('projects/update', $data);
    }

    /**
     * Logic for progressive price increase and data display for Project Details
     */
    public function getPropertyCost($id = null)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return redirect()->to('/projects/list');
        $id = (int) $id;
        $plots = new \App\Models\ProjectPlotModel();

        // Stock by block, with the plot sheet's remarks counted as sold / booked (as Plot Inventory shows them)
        $hasRemark = $this->db->fieldExists('remark', 'project_plots');
        $st = $hasRemark
            ? "CASE WHEN status = 'available' AND remark IS NOT NULL AND TRIM(remark) <> '' THEN IF(TRIM(remark) LIKE 'regist%', 'sold', 'booked') ELSE status END"
            : 'status';
        $blocks = $this->db->query(
            "SELECT COALESCE(NULLIF(block, ''), '-') AS block, COUNT(*) AS plots, SUM(size_value) AS area,
                    SUM(s = 'available') AS available, SUM(s = 'held') AS held, SUM(s = 'booked') AS booked, SUM(s = 'sold') AS sold
               FROM (SELECT block, size_value, {$st} AS s, id FROM project_plots WHERE project_id = ?) x
              GROUP BY COALESCE(NULLIF(block, ''), '-') ORDER BY MIN(id)", [$id]
        )->getResultArray();

        $plans = $this->db->tableExists('payment_plans')
            ? $this->db->table('payment_plans')->select('label, kind, code')->where('project_id', $id)
                ->where('is_active', 1)->where('superseded_by', null)->orderBy('display_order')->get()->getResultArray()
            : [];

        return view('projects/show', [
            'project' => $project,
            'khasras' => [],
            'tiers'   => [],
            'details' => [
                'stats'      => $plots->statsForProject($id),
                'blocks'     => $blocks,
                'slabs'      => \App\Services\ProjectPricingService::slabsFor($this->db, $id),
                'houseTypes' => $plots->houseTypesForProject($id),
                'plans'      => $plans,
            ],
        ]);
    }

    /**
     * API Endpoint for Project Details
     */
    public function getProjectDetails($id = null)
    {
        $project = $this->projectModel->find($id);
        if ($project) {
            // Fetch Khasras from the proper table for the API
            $project['khasras'] = $this->db->table('project_khasra_details')
                                           ->where('project_id', $id)
                                           ->get()->getResultArray();
            return $this->response->setJSON($project);
        }
        return $this->response->setStatusCode(404)->setJSON(['error' => 'Project not found']);
    }
}
