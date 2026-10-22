<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProjectModel;

class ProjectController extends BaseController
{
    protected $projectModel;
    protected $db;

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
        $projectId = (int) $this->request->getPost('project_id');
        $status    = (string) $this->request->getPost('status');
        $note      = trim((string) $this->request->getPost('status_note'));

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            return redirect()->back()->with('error', 'Project not found.');
        }
        if (!array_key_exists($status, \App\Models\ProjectModel::STATUSES)) {
            return redirect()->back()->with('error', 'Unknown project status.');
        }

        $before = $project['status'] ?? 'active';
        if ($before === $status) {
            return redirect()->back()->with('success', 'Status unchanged.');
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

        return redirect()->back()->with('success', $msg);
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
            if ($this->request->getPost('types_present') && $this->projectTypeLockReason((int) $id) === null) {
                $wantPlot    = (bool) $this->request->getPost('type_plot');
                $wantHousing = (bool) $this->request->getPost('type_housing');
                if (!$wantPlot && !$wantHousing) {
                    return redirect()->back()->withInput()->with('error', 'Choose at least one project type: Plot, Housing, or both.');
                }
                $post = $this->request->getPost();
                $post['project_type'] = ($wantPlot && $wantHousing) ? 'both' : ($wantHousing ? 'housing' : 'plot');
                $this->request->setGlobal('post', $post);
            }

            $rules = [
                'project_name' => 'required|max_length[255]',
                'project_size' => 'required|numeric|greater_than[0]',
                'project_size_unit' => 'required|in_list[Sq. Meters,Sq. Feet,Sq. Yards,Acres]',
                'total_units' => 'permit_empty|is_natural_no_zero',
                'unit_base_price' => 'required|numeric|greater_than[0]',
                'project_base_percent' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[99.99]',
                'min_withdrawal_value' => 'required|is_natural',
                'units_sold' => 'permit_empty|is_natural',
                'project_type' => 'permit_empty|in_list[unit,plot,housing,both]',
                'project_address' => 'permit_empty|max_length[255]',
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
                if (!$houseRows) {
                    return redirect()->back()->withInput()->with('error', 'Add at least one house type for a housing project.');
                }

                // Payment stages a buyer of a house follows (first stage paid at checkout).
                $labels = (array) ($this->request->getPost('stage_label') ?? []);
                foreach ($labels as $si => $sl) {
                    $sl  = trim((string) $sl);
                    $pct = (float) (($this->request->getPost('stage_percent') ?? [])[$si] ?? 0);
                    if ($sl === '' && $pct <= 0) {
                        continue;
                    }
                    if ($sl === '' || strlen($sl) > 160 || $pct <= 0 || $pct > 100) {
                        return redirect()->back()->withInput()->with('error', 'Each payment stage needs a name and a share between 0 and 100%.');
                    }
                    $stageRows[] = [
                        'label' => $sl, 'percent' => $pct,
                        'due_days' => max(0, (int) (($this->request->getPost('stage_days') ?? [])[$si] ?? 0)),
                        'timeline_label' => mb_substr(trim((string) (($this->request->getPost('stage_timeline') ?? [])[$si] ?? '')), 0, 60) ?: null,
                    ];
                }
                if (count($stageRows) < 2 || abs(array_sum(array_column($stageRows, 'percent')) - 100) > 0.001) {
                    return redirect()->back()->withInput()->with('error', 'Housing payment stages need at least two stages that add up to exactly 100%.');
                }
            }
            // Plot payment plan (company sheet: 10% earnest, then 30% at 30 / 60 / 90 days). Offered only
            // when the admin switches it on; the shares are of the basic cost and must add up to 100%.
            $plotPlanOn = in_array($effType, ['plot', 'both'], true) && (bool) $this->request->getPost('plot_staged');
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
                'project_size'          => $this->request->getPost('project_size'),
                'project_size_unit'     => $this->request->getPost('project_size_unit') ?? 'Sq. Meters',
                // Plot projects have no unit count: the layout area stands in.
                'total_units'           => $this->request->getPost('total_units') ?: max(1, (int) ceil((float) $this->request->getPost('project_size'))),
                'access_mode'           => in_array($this->request->getPost('access_mode'), ['all', 'selected'], true) ? $this->request->getPost('access_mode') : 'all',
                'unit_base_price'       => $offeredPrice,
                'list_unit_price'       => $bspPrice,
                'launch_discount_per_unit' => $launchDisc,
                // charges paid at registry (EDC per sq.yd, a fixed maintenance charge, PLC as % of the basic cost)
                'edc_per_sqyd'          => round(max(0, (float) $this->request->getPost('edc_per_sqyd')), 2),
                'maintenance_amount'    => round(max(0, (float) $this->request->getPost('maintenance_amount')), 2),
                'maintenance_label'     => mb_substr(trim((string) $this->request->getPost('maintenance_label')), 0, 60) ?: null,
                'plc_single_percent'    => min(100, round(max(0, (float) $this->request->getPost('plc_single_percent')), 2)),
                'plc_double_percent'    => min(100, round(max(0, (float) $this->request->getPost('plc_double_percent')), 2)),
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
                    $this->db->table('project_milestones')->where('project_id', $projectId)->where('kind', 'housing')->delete();
                    foreach ($stageRows as $si => $sr) {
                        $this->db->table('project_milestones')->insert($sr + ['project_id' => $projectId, 'kind' => 'housing', 'stage_no' => $si + 1]);
                    }
                    $files = $this->request->getFiles();
                    $keepIds = [];
                    foreach ($houseRows as $hr) {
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
                    // Types removed from the form: drop them unless houses already use them.
                    $drop = $this->db->table('project_house_types')->select('id')->where('project_id', $projectId)->whereNotIn('id', $keepIds)->get()->getResultArray();
                    foreach ($drop as $d) {
                        if ($this->db->table('project_plots')->where('house_type_id', $d['id'])->countAllResults() > 0) {
                            throw new \RuntimeException('A house type that already has houses cannot be removed.');
                        }
                        $this->db->table('project_house_types')->where('id', $d['id'])->delete();
                    }
                }

                // 3c. Plot payment plan stages (kind 'plot'); removed when the plan is switched off
                if ($this->db->tableExists('project_milestones')) {
                    $this->db->table('project_milestones')->where('project_id', $projectId)->where('kind', 'plot')->delete();
                    foreach ($plotStageRows as $si => $sr) {
                        $this->db->table('project_milestones')->insert($sr + ['project_id' => $projectId, 'kind' => 'plot', 'stage_no' => $si + 1]);
                    }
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
                    $imageUrls = $existing;
                }

                // B. Process new file uploads
                $files = $this->request->getFiles();
                if (isset($files['project_images_upload'])) {
                    foreach ($files['project_images_upload'] as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            $newName = $file->getRandomName();
                            // Directory: public/uploads/projects/
                            $file->move(FCPATH . 'uploads/projects', $newName);
                            $imageUrls[] = base_url('uploads/projects/' . $newName);
                        }
                    }
                }

                // C. Update the images JSON field in the main projects table
                $this->projectModel->update($projectId, ['project_images' => json_encode($imageUrls)]);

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

            return redirect()->to('/projects/list')->with('success', 'Project saved successfully.');
        }

        return view('projects/index');
    }

    /**
     * Shows the Edit form with all relational data
     */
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

        // 1. Fetch Relational Data
        $khasras = $this->db->table('project_khasra_details')->where('project_id', $id)->get()->getResultArray();
        $tiers   = $this->db->table('project_pricing_tiers')->where('project_id', $id)->orderBy('start_unit', 'ASC')->get()->getResultArray();

        // 2. PRICING CALCULATION LOGIC
        $basePrice = (float)$project['unit_base_price'];
        $unitsSold = (int)$project['units_sold'];
        $currentPrice = $basePrice;

        // Iterate through tiers to apply compounded interest
        foreach ($tiers as $tier) {
            $t_start = (int)$tier['start_unit'];
            $t_end   = (int)$tier['end_unit'];
            $step    = (int)$tier['increase_step'];
            $val     = (float)$tier['increase_value'] / 100;

            if ($unitsSold >= $t_start) {
                // Determine how many units in this tier have been sold
                $tierCoverage = min($unitsSold, $t_end) - ($t_start - 1);
                $increments = floor($tierCoverage / $step);
                
                for ($i = 0; $i < $increments; $i++) {
                    $currentPrice += ($currentPrice * $val);
                }
            }
        }

        // 3. PREPARE DATA FOR VIEW
        $project['current_value'] = number_format($currentPrice, 2);
        $data['project'] = $project;

        // Note: 'khasras' and 'tiers' keys are already set in $data above.
        // return view('projects/show', $data);
        // var_dump($project);exit();
        return view('projects/show', [
            'project' => $project,
            'khasras' => $khasras,
            'tiers'   => $tiers,
            'current_value' => number_format($currentPrice, 2)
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
