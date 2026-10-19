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
            $rules = [
                'project_name' => 'required|max_length[255]',
                'project_size' => 'required|numeric|greater_than[0]',
                'project_size_unit' => 'required|in_list[Sq. Meters,Sq. Feet,Sq. Yards,Acres]',
                'total_units' => 'permit_empty|is_natural_no_zero',
                'unit_base_price' => 'required|numeric|greater_than[0]',
                'project_base_percent' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[99.99]',
                'min_withdrawal_value' => 'required|is_natural',
                'units_sold' => 'permit_empty|is_natural',
                'project_type' => 'permit_empty|in_list[unit,plot]',
                'project_address' => 'permit_empty|max_length[255]',
                'city' => 'permit_empty|max_length[100]',
                'state' => 'permit_empty|max_length[100]',
                'pin_code' => 'permit_empty|max_length[20]',
                'country' => 'permit_empty|max_length[100]',
                'location' => 'permit_empty|max_length[255]',
            ];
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
                'unit_base_price'       => $this->request->getPost('unit_base_price'),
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
            $postedType = in_array($postedType, ['unit', 'plot'], true) ? $postedType : '';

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
