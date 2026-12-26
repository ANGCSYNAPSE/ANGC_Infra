<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\ProjectPlotModel;

/**
 * PLOT-4 — admin management of plot inventory for plot-type projects.
 *
 * Guiding rule: inventory is money. A plot that is `held` belongs to a checkout
 * in flight; `booked`/`sold` plots have a payment (and commission) attached. So:
 *
 *   • `plot_no` and `size_value` can only change while a plot is `available`
 *     — the size is what the buyer was billed for.
 *   • Delete is only allowed while `available`.
 *   • An admin may force-release a `held` plot (abandoned checkout) but NEVER a
 *     `booked`/`sold` one — that has to go through the refund flow so the
 *     payment and commission reversal happen too.
 *
 * Every write that changes the plotted area re-syncs the project totals, keeping
 * `projects.project_size = projects.total_units = SUM(size_value)`.
 */
class ProjectPlotController extends BaseController
{
    protected $plotModel;
    protected $projectModel;

    public function __construct()
    {
        $this->plotModel    = new ProjectPlotModel();
        $this->projectModel = new ProjectModel();
        helper(['form', 'url']);
    }

    /** Projects that actually hold plot inventory. */
    private function plotProjects(): array
    {
        return $this->projectModel->whereIn('project_type', ['plot', 'housing', 'both'])->orderBy('id', 'ASC')->findAll();
    }

    /**
     * Resolve the project being managed: an explicit ?project_id, else the first
     * plot project. Returns 0 when the app has no plot project at all.
     */
    private function resolveProjectId($requested = null): int
    {
        $projects = $this->plotProjects();
        if (empty($projects)) {
            return 0;
        }

        $requested = (int) $requested;
        foreach ($projects as $p) {
            if ((int) $p['id'] === $requested) {
                return $requested;
            }
        }

        return (int) $projects[0]['id'];
    }

    // ── Overview of every project's inventory ───────────────────────────────

    /**
     * Plot inventory is per PROJECT — each plot-type project owns its own plots
     * and its own layout map. This is the landing screen: every plot project
     * with its stock position, so a multi-project operator can see them side by
     * side before drilling into one.
     */
    public function index()
    {
        $projects = $this->plotProjects();

        $rows = [];
        foreach ($projects as $p) {
            $pid = (int) $p['id'];
            $this->plotModel->reclaimExpiredHolds($pid);
            $rows[] = [
                'project' => $p,
                'stats'   => $this->plotModel->statsForProject($pid),
                'has_map' => $this->plotModel->mapForProject($pid) !== null,
                'provisional' => (int) $this->plotModel->where('project_id', $pid)
                    ->where('size_is_provisional', 1)->countAllResults(),
            ];
        }

        return view('plots/overview', [
            'title' => 'Inventory',
            'rows'  => $rows,
        ]);
    }

    // ── One project's inventory ─────────────────────────────────────────────

    public function inventory()
    {
        $projects  = $this->plotProjects();
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));

        if ($projectId <= 0) {
            return redirect()->to('/projectplots');
        }

        // Self-heal abandoned checkouts before showing availability.
        $this->plotModel->reclaimExpiredHolds($projectId);

        $filters = [
            'project_id' => $projectId,
            'status'     => (string) ($this->request->getGet('status') ?? ''),
            'block'      => (string) ($this->request->getGet('block')  ?? ''),
            'khasra'     => (string) ($this->request->getGet('khasra') ?? ''),
            'size'       => (string) ($this->request->getGet('size')   ?? ''),
            'q'          => (string) ($this->request->getGet('q')      ?? ''),
        ];

        return view('plots/list', [
            'title'    => 'Inventory',
            'projects' => $projects,
            'project'  => $this->projectModel->find($projectId),
            // every plot of the project: the filters above the table apply in the browser, instantly, as they change
            // (the page opens with the ones in the address already applied)
            'plots'    => $this->plotModel->listForAdmin(['project_id' => $projectId]),
            'stats'    => $this->plotModel->statsForProject($projectId),
            'blocks'   => $this->plotModel->blocksForProject($projectId),
            'khasras'  => $this->plotModel->khasrasForProject($projectId),
            'sizes'    => $this->plotModel->sizesForProject($projectId),
            'filters'  => $filters,
        ]);
    }

    // ── Interactive layout map ──────────────────────────────────────────────

    /**
     * The layout-plan map: every plot drawn to its real shape and position,
     * colour-coded by status. Read-only for now — selection is wired into the
     * purchase flow in the next step.
     */
    public function map()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'Create a plot-type project first.');
        }

        $map = $this->plotModel->mapForProject($projectId);
        if (!$map) {
            return redirect()->to('/projectplots/inventory?project_id=' . $projectId)
                ->with('error', 'No layout map has been loaded for this project yet.');
        }

        return view('plots/map', [
            'title'     => 'Layout Map',
            'projects'  => $this->plotProjects(),
            'project'   => $this->projectModel->find($projectId),
            'map'       => $map,
            'plots'     => $this->plotModel->plotsForMap($projectId),
            'stats'     => $this->plotModel->statsForProject($projectId),
        ]);
    }

    /**
     * The base linework (roads, site boundary) as a standalone cached SVG so it
     * stays out of the page HTML — it is ~117 KB and never changes between
     * layout revisions.
     */
    public function basemap($projectId = null)
    {
        $projectId = (int) $projectId;
        $path = $this->plotModel->baseSvgForProject($projectId);
        if ($path === '') {
            return $this->response->setStatusCode(404)->setBody('No base map for this project.');
        }

        $map = $this->plotModel->mapForProject($projectId);
        $vb  = sprintf('%s %s %s %s', $map['view_x'], $map['view_y'], $map['view_w'], $map['view_h']);

        // NB: esc(..., 'attr') escapes spaces as &#x20;, which would bloat this
        // path data by ~50%. The values are generated numbers/path commands, so
        // escaping the XML-significant characters is both sufficient and exact.
        $enc = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="' . $enc($vb) . '">'
             . '<path d="' . $enc($path) . '" fill="none" stroke="#94a3b8" stroke-width="1.1" '
             . 'stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>'
             . '</svg>';

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody($svg);
    }

    // ── Release phases ──────────────────────────────────────────────────────

    public function phases()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'Create a plot-type project first.');
        }

        return view('plots/phases', [
            'title'       => 'Release Phases',
            'project'     => $this->projectModel->find($projectId),
            'projectId'   => $projectId,
            'phases'      => $this->plotModel->phasesForProject($projectId),
            'unassigned'  => $this->plotModel->unassignedCount($projectId),
            'stats'       => $this->plotModel->statsForProject($projectId),
            'provisional' => (int) $this->plotModel->where('project_id', $projectId)
                ->where('size_is_provisional', 1)->countAllResults(),
            'testAreas'   => $this->isTestAreas($projectId),
        ]);
    }

    public function phaseCreate()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $name      = trim((string) $this->request->getPost('name'));
        $notes     = trim((string) $this->request->getPost('notes'));
        $back      = '/projectplots/phases?project_id=' . $projectId;

        if ($projectId <= 0 || $name === '') {
            return redirect()->to($back)->with('error', 'Give the phase a name.');
        }

        $db = db_connect();
        $dupe = $db->table('project_release_phases')
            ->where('project_id', $projectId)->where('name', $name)->countAllResults();
        if ($dupe > 0) {
            return redirect()->to($back)->with('error', "This project already has a phase called “{$name}”.");
        }

        $db->table('project_release_phases')->insert([
            'project_id' => $projectId,
            'name'       => mb_substr($name, 0, 100),
            'notes'      => mb_substr($notes, 0, 255) ?: null,
            'is_open'    => 0,
        ]);

        return redirect()->to($back)->with('success', "Phase “{$name}” created. Add plots to it, then open it for sale.");
    }

    /** Move plots into a phase, or (phase_id = 0) withhold them from sale. */
    public function phaseAssign()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $phaseId   = (int) $this->request->getPost('phase_id');
        $selector  = (string) $this->request->getPost('selector');
        $back      = '/projectplots/phases?project_id=' . $projectId;

        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'No project selected.');
        }
        if (trim($selector) === '') {
            return redirect()->to($back)->with('error', 'Enter the plots to move, e.g. 1-120, 214, 113-A.');
        }
        if ($phaseId > 0) {
            $ph = db_connect()->table('project_release_phases')
                ->where('id', $phaseId)->where('project_id', $projectId)->countAllResults();
            if ($ph === 0) {
                return redirect()->to($back)->with('error', 'That phase does not belong to this project.');
            }
        }

        $exp = $this->plotModel->expandSelector($projectId, $selector);
        if (empty($exp['nos'])) {
            return redirect()->to($back)->with('error',
                'No matching plots. Unrecognised: ' . implode(', ', array_slice($exp['unknown'], 0, 10)));
        }

        $res = $this->plotModel->assignToPhase($projectId, $exp['nos'], $phaseId > 0 ? $phaseId : null);

        $msg = $phaseId > 0
            ? "{$res['moved']} plot(s) added to the phase."
            : "{$res['moved']} plot(s) withheld from sale.";
        if (!empty($res['locked'])) {
            $msg .= ' ' . count($res['locked']) . ' sold/held plot(s) left as they were: '
                  . implode(', ', array_slice($res['locked'], 0, 10)) . '.';
        }
        if (!empty($exp['unknown'])) {
            $msg .= ' Unrecognised: ' . implode(', ', array_slice($exp['unknown'], 0, 10)) . '.';
        }

        return redirect()->to($back)->with('success', $msg);
    }

    public function phaseToggle($id = null)
    {
        $projectId = (int) $this->request->getGet('project_id');
        $open      = $this->request->getGet('open') === '1';
        $back      = '/projectplots/phases?project_id=' . $projectId;

        $res = $this->plotModel->setPhaseOpen($projectId, (int) $id, $open);

        // Opening/closing a phase changes how much stock is actually sellable,
        // so re-evaluate whether the project is Sold Out.
        if ($res['ok']) {
            $this->projectModel->syncSoldOut($projectId);
        }

        return $res['ok']
            ? redirect()->to($back)->with('success', $open
                ? 'Phase opened — its plots are now on sale.'
                : 'Phase closed — its plots are no longer selectable by buyers.')
            : redirect()->to($back)->with('error', $res['error']);
    }

    public function phaseDelete($id = null)
    {
        $projectId = (int) $this->request->getGet('project_id');
        $back      = '/projectplots/phases?project_id=' . $projectId;
        $db        = db_connect();

        $ph = $db->table('project_release_phases')
            ->where('id', (int) $id)->where('project_id', $projectId)->get()->getRowArray();
        if (!$ph) {
            return redirect()->to($back)->with('error', 'Phase not found.');
        }

        $committed = (int) $db->table('project_plots')
            ->where('release_phase_id', (int) $id)
            ->whereIn('status', \App\Models\ProjectPlotModel::COMMITTED)
            ->countAllResults();
        if ($committed > 0) {
            return redirect()->to($back)->with('error',
                "“{$ph['name']}” has {$committed} sold/held plot(s) and cannot be deleted — those sales are tied to it.");
        }

        $db->table('project_plots')->where('release_phase_id', (int) $id)
            ->update(['release_phase_id' => null]);
        $db->table('project_release_phases')->where('id', (int) $id)->delete();

        return redirect()->to($back)->with('success', "Phase “{$ph['name']}” deleted; its plots are back in inventory, withheld from sale.");
    }

    // ── Map management: import traced geometry / the official schedule ──────

    public function mapManage()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'Create a plot-type project first.');
        }

        return view('plots/map_manage', [
            'title'     => 'Layout Map & Schedule',
            'projects'  => $this->plotProjects(),
            'project'   => $this->projectModel->find($projectId),
            'projectId' => $projectId,
            'map'       => $this->plotModel->mapForProject($projectId),
            'stats'     => $this->plotModel->statsForProject($projectId),
            'provisional' => (int) $this->plotModel->where('project_id', $projectId)
                ->where('size_is_provisional', 1)->countAllResults(),
            'testAreas' => $this->isTestAreas($projectId),
            'report'    => session()->getFlashdata('report'),
        ]);
    }

    /** Import traced layout geometry (JSON from scripts/trace_layout_pdf.py). */
    public function mapImport()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $project   = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->back()->with('error', 'That project does not hold plot inventory.');
        }

        $file = $this->request->getFile('map_file');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please choose a map file to upload.');
        }
        $raw = file_get_contents($file->getTempName());
        if ($raw === false) {
            return redirect()->back()->with('error', 'Could not read the uploaded file.');
        }
        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            return redirect()->back()->with('error', 'That file is not valid JSON.');
        }

        $apply       = (bool) $this->request->getPost('apply');
        $updateSizes = (bool) $this->request->getPost('update_sizes');

        $res = $this->plotModel->importMapGeometry($projectId, $payload, $apply, $updateSizes);
        if (!$res['ok']) {
            return redirect()->back()->with('error', $res['error']);
        }

        $res['kind']  = 'map';
        $res['apply'] = $apply;
        $msg = $apply
            ? "Map imported: {$res['create']} plot(s) created, {$res['update']} updated"
              . ($res['resize'] > 0 ? ", {$res['resize']} resized" : '') . '.'
            : "Dry run only — nothing was written. {$res['create']} would be created, {$res['update']} updated.";

        return redirect()->to('/projectplots/mapmanage?project_id=' . $projectId)
            ->with($apply ? 'success' : 'warning', $msg)->with('report', $res);
    }

    /** Import the official plot schedule (CSV: plot_no, size_value). */
    public function scheduleImport()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $project   = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->back()->with('error', 'That project does not hold plot inventory.');
        }

        $file = $this->request->getFile('schedule_file');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please choose a schedule CSV to upload.');
        }
        $fh = fopen($file->getTempName(), 'r');
        if ($fh === false) {
            return redirect()->back()->with('error', 'Could not read the uploaded file.');
        }
        $header = fgetcsv($fh);
        if ($header === false) {
            fclose($fh);
            return redirect()->back()->with('error', 'That CSV file is empty.');
        }
        $cols = [];
        foreach ($header as $i => $h) {
            $cols[strtolower(trim((string) $h))] = $i;
        }
        if (!isset($cols['plot_no'], $cols['size_value'])) {
            fclose($fh);
            return redirect()->back()->with('error', 'The schedule CSV must contain the columns: plot_no, size_value.');
        }

        $rows = [];
        while (($r = fgetcsv($fh)) !== false) {
            if (count(array_filter($r, static fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [
                'plot_no'    => trim((string) ($r[$cols['plot_no']] ?? '')),
                'size_value' => (float) ($r[$cols['size_value']] ?? 0),
            ];
            // Optional: the same sheet may also describe what each side abuts.
            if (isset($cols['facing'])) {
                $row['facing'] = trim((string) ($r[$cols['facing']] ?? ''));
            }
            foreach (\App\Models\ProjectPlotModel::SIDES as $sd) {
                foreach (['type', 'ref', 'width_ft'] as $part) {
                    $key = "side_{$sd}_{$part}";
                    if (isset($cols[$key])) {
                        $row[$key] = trim((string) ($r[$cols[$key]] ?? ''));
                    }
                }
            }
            $rows[] = $row;
        }
        fclose($fh);

        $apply = (bool) $this->request->getPost('apply');
        $tol   = (float) ($this->request->getPost('tolerance') ?: 2.0);

        $res = $this->plotModel->importSchedule($projectId, $rows, $apply, $tol);
        if (!$res['ok']) {
            return redirect()->back()->with('error', $res['error']);
        }

        $res['kind']  = 'schedule';
        $res['apply'] = $apply;
        $msg = $apply
            ? "Schedule applied: {$res['updated']} plot size(s) confirmed."
            : "Dry run only — nothing was written. {$res['updated']} size(s) would be confirmed.";

        return redirect()->to('/projectplots/mapmanage?project_id=' . $projectId)
            ->with($apply ? 'success' : 'warning', $msg)->with('report', $res);
    }

    /**
     * Download a ready-to-fill plot schedule.
     *
     * Pre-filled with this project's actual plot numbers and their current
     * (usually drawing-measured) area, so the schedule is a matter of correcting
     * figures rather than retyping 500 plot numbers. Only `plot_no` and
     * `size_value` are read back on import; the rest is context for whoever
     * fills it in.
     *
     * ?scope=provisional  only plots whose area is still unconfirmed
     * ?phase_id=N         only the plots in one release phase
     */
    public function scheduleTemplate()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        $project   = $this->projectModel->find($projectId);
        if (!$project) {
            return redirect()->to('/projectplots')->with('error', 'No project selected.');
        }

        $scope   = (string) ($this->request->getGet('scope') ?? 'all');
        $phaseId = (int) ($this->request->getGet('phase_id') ?? 0);

        $sideCols = [];
        foreach (\App\Models\ProjectPlotModel::SIDES as $sd) {
            $sideCols[] = "side_{$sd}_type";
            $sideCols[] = "side_{$sd}_ref";
            $sideCols[] = "side_{$sd}_width_ft";
        }
        $b = $this->plotModel
            ->select('plot_no, plot_kind, block, facing, size_value, size_is_provisional, status, '
                     . implode(', ', $sideCols))
            ->where('project_id', $projectId);

        $suffix = 'all';
        if ($phaseId > 0) {
            $b->where('release_phase_id', $phaseId);
            $suffix = 'phase-' . $phaseId;
        } elseif ($scope === 'provisional') {
            $b->where('size_is_provisional', 1);
            $suffix = 'provisional';
        }

        // Natural-ish order: 1,2,…,470 with 113-A beside 113, shops last.
        $rows = $b->orderBy("plot_kind = 'shop'", 'ASC', false)
                  ->orderBy('CAST(plot_no AS UNSIGNED)', 'ASC', false)
                  ->orderBy('plot_no', 'ASC')
                  ->findAll();

        $out = fopen('php://temp', 'r+');
        // Header names are what the importer matches on — do not rename
        // plot_no / size_value / side_*. Adjoining plot numbers are already
        // filled in from the layout; the blanks are the sides that need naming.
        $head = ['plot_no', 'size_value', 'unit', 'billed_units', 'current_source', 'facing'];
        foreach (\App\Models\ProjectPlotModel::SIDES as $sd) {
            $head[] = "side_{$sd}_type";
            $head[] = "side_{$sd}_ref";
            $head[] = "side_{$sd}_width_ft";
        }
        array_push($head, 'plot_type', 'block', 'status');
        fputcsv($out, $head);

        foreach ($rows as $r) {
            $area = (float) $r['size_value'];
            $line = [
                $r['plot_no'],
                number_format($area, 2, '.', ''),
                $project['project_size_unit'] ?? 'Sq. Yards',
                \App\Models\ProjectPlotModel::billableUnits($area),
                ((int) $r['size_is_provisional'] === 1) ? 'measured from drawing (PROVISIONAL)' : 'confirmed',
                $r['facing'],
            ];
            foreach (\App\Models\ProjectPlotModel::SIDES as $sd) {
                $line[] = $r["side_{$sd}_type"];
                $line[] = $r["side_{$sd}_ref"];
                $line[] = $r["side_{$sd}_width_ft"];
            }
            array_push($line, $r['plot_kind'], $r['block'], $r['status']);
            fputcsv($out, $line);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        $name = 'plot-schedule-' . preg_replace('/[^A-Za-z0-9]+/', '-', (string) $project['project_name'])
              . '-' . $suffix . '-' . date('Ymd') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '"')
            ->setBody($csv);
    }

    /** Settings key marking a project as running on stand-in (test) areas. */
    private function testAreasKey(int $projectId): string
    {
        return 'plot_areas_test_mode_' . $projectId;
    }

    /** True when this project's areas are stand-ins, not an official schedule. */
    public function isTestAreas(int $projectId): bool
    {
        return (string) (new \App\Models\SettingModel())->getSetting($this->testAreasKey($projectId)) === '1';
    }

    /**
     * TESTING ONLY — accept the drawing-measured areas as if they were the
     * official schedule, so phases can be opened and the sale flow exercised
     * before the surveyor's figures arrive.
     *
     * Fully reversible: `revertTestAreas()` puts every plot back to provisional.
     * While this is on, a banner appears on the plot screens, because these
     * areas are accurate to roughly ±0.2% of the drawing — good enough to click
     * through, NOT good enough to invoice.
     *
     * Sold/held plots are left alone; their size is already billed.
     */
    public function useTestAreas()
    {
        $projectId = (int) $this->request->getGet('project_id');
        $withSides = $this->request->getGet('sides') === '1';
        $back      = '/projectplots/mapmanage?project_id=' . $projectId;

        $project = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->to('/projectplots')->with('error', 'That project does not hold plot inventory.');
        }

        $n = (int) $this->plotModel->where('project_id', $projectId)
            ->where('size_is_provisional', 1)->countAllResults();

        $this->plotModel->builder()
            ->where('project_id', $projectId)
            ->whereNotIn('status', \App\Models\ProjectPlotModel::COMMITTED)
            ->update(['size_is_provisional' => 0]);

        $msg = "Test mode ON — {$n} measured area(s) accepted as confirmed. "
             . 'Phases can now be opened. These are drawing measurements, not surveyed figures.';

        if ($withSides) {
            $filled = $this->plotModel->fillPlaceholderSides($projectId);
            $msg .= " Placeholder details added to {$filled} open side(s).";
        }

        (new \App\Models\SettingModel())->setSetting($this->testAreasKey($projectId), '1');

        return redirect()->to($back)->with('warning', $msg);
    }

    /** Undo useTestAreas(): every area goes back to provisional. */
    public function revertTestAreas()
    {
        $projectId = (int) $this->request->getGet('project_id');
        $back      = '/projectplots/mapmanage?project_id=' . $projectId;

        $this->plotModel->builder()
            ->where('project_id', $projectId)
            ->whereNotIn('status', \App\Models\ProjectPlotModel::COMMITTED)
            ->update(['size_is_provisional' => 1]);

        // Anything on sale under test areas must stop being sellable.
        db_connect()->table('project_release_phases')
            ->where('project_id', $projectId)->update(['is_open' => 0]);

        $cleared = $this->plotModel->clearPlaceholderSides($projectId);
        (new \App\Models\SettingModel())->setSetting($this->testAreasKey($projectId), '0');

        return redirect()->to($back)->with('success',
            'Test mode OFF — all areas are provisional again, every phase has been closed, and '
            . $cleared . ' placeholder side(s) were removed. Import the official schedule to go live.');
    }

    public function mapRemove()
    {
        $projectId = (int) $this->request->getGet('project_id');
        $this->plotModel->removeMap($projectId);

        return redirect()->to('/projectplots/mapmanage?project_id=' . $projectId)
            ->with('success', 'Layout map removed. Plot geometry is retained, so re-importing restores the map.');
    }

    // ── Single create / edit ────────────────────────────────────────────────

    public function create()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'Create a plot-type project first.');
        }

        return view('plots/form', [
            'title'     => 'Add Plot',
            'projects'  => $this->plotProjects(),
            'projectId' => $projectId,
            'khasras'   => $this->plotModel->khasrasForProject($projectId),
            'houseTypes' => $this->houseTypesIfHousing($projectId),
            'housingOptional' => $this->isBothProject($projectId),
            'plot'      => null,
        ]);
    }

    public function edit($id = null)
    {
        $plot = $this->plotModel->find((int) $id);
        if (!$plot) {
            return redirect()->to('/projectplots')->with('error', 'Plot not found.');
        }

        return view('plots/form', [
            'title'     => 'Edit Plot',
            'projects'  => $this->plotProjects(),
            'projectId' => (int) $plot['project_id'],
            'khasras'   => $this->plotModel->khasrasForProject((int) $plot['project_id']),
            'houseTypes' => $this->houseTypesIfHousing((int) $plot['project_id']),
            'housingOptional' => $this->isBothProject((int) $plot['project_id']),
            'plot'      => $plot,
        ]);
    }

    /** A project that sells both plots and houses: the house type is optional per plot. */
    private function isBothProject(int $projectId): bool
    {
        $p = $this->projectModel->find($projectId);

        return $p && ($p['project_type'] ?? '') === 'both';
    }

    /** House types when the project is a housing project, otherwise none. */
    private function houseTypesIfHousing(int $projectId): array
    {
        $p = $this->projectModel->find($projectId);

        return ($p && in_array($p['project_type'] ?? '', ['housing', 'both'], true))
            ? $this->plotModel->houseTypesForProject($projectId) : [];
    }

    /** Handles both insert and update (id present = update). */
    public function store($id = null)
    {
        $id    = (int) ($id ?: $this->request->getPost('id'));
        $isNew = $id <= 0;

        $rules = [
            'project_id' => 'required|is_natural_no_zero',
            'plot_no'    => 'required|max_length[50]',
            'size_value' => 'required|greater_than[0]',
            'block'      => 'permit_empty|max_length[20]',
            'khasra_no'  => 'permit_empty|max_length[100]',
            'facing'     => 'permit_empty|max_length[30]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId = (int) $this->request->getPost('project_id');
        $plotNo    = trim((string) $this->request->getPost('plot_no'));
        $size      = (float) $this->request->getPost('size_value');

        $project = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->back()->withInput()->with('error', 'That project does not hold plot inventory.');
        }

        // Housing: every house is of a house type, which fixes its size and price.
        // (a project that sells both may leave it blank = a plain plot)
        $isHousingProject = ($project['project_type'] ?? '') === 'housing'
            || (($project['project_type'] ?? '') === 'both' && (int) $this->request->getPost('house_type_id') > 0);
        if ($isHousingProject) {
            $typeId = (int) $this->request->getPost('house_type_id');
            $type = $this->db_house_type($typeId, $projectId);
            if (!$type) {
                return redirect()->back()->withInput()->with('error', 'Choose a house type for this house.');
            }
            $size = (float) $type['size_value'];
        }

        $data = [
            'project_id' => $projectId,
            'house_type_id' => isset($type) ? (int) $type['id'] : null,
            'block'      => trim((string) $this->request->getPost('block')) ?: null,
            'khasra_no'  => trim((string) $this->request->getPost('khasra_no')) ?: null,
            'facing'     => trim((string) $this->request->getPost('facing')) ?: null,
            'is_corner'  => $this->request->getPost('is_corner') ? 1 : 0,
            'plc_type'   => in_array((string) $this->request->getPost('plc_type'), \App\Models\ProjectPlotModel::PLC_TYPES, true) ? (string) $this->request->getPost('plc_type') : 'none',
        ];

        // ── what each side abuts ────────────────────────────────────────────
        // Saving by hand wins over the geometry-derived values, so a later
        // `plots:derive-sides` run leaves this plot alone unless forced.
        $validTypes = array_keys(\App\Models\ProjectPlotModel::SIDE_TYPES);
        $touchedSides = false;
        foreach (\App\Models\ProjectPlotModel::SIDES as $side) {
            $type  = trim((string) $this->request->getPost("side_{$side}_type"));
            $ref   = trim((string) $this->request->getPost("side_{$side}_ref"));
            $width = $this->request->getPost("side_{$side}_width_ft");

            $type = in_array($type, $validTypes, true) ? $type : null;
            $data["side_{$side}_type"] = $type;
            $data["side_{$side}_ref"]  = $ref !== '' ? mb_substr($ref, 0, 100) : null;
            // A width is only meaningful for a road.
            $data["side_{$side}_width_ft"] =
                (in_array($type, \App\Models\ProjectPlotModel::SIDE_TYPES_WITH_WIDTH, true) && $width !== null && $width !== '')
                    ? (float) $width
                    : null;

            if ($type !== null || $data["side_{$side}_ref"] !== null) {
                $touchedSides = true;
            }
        }
        if ($touchedSides) {
            $data['sides_source'] = 'manual';
        }

        if ($isNew) {
            if ($this->plotModel->plotNoExists($projectId, $plotNo)) {
                return redirect()->back()->withInput()
                    ->with('error', "Plot number {$plotNo} already exists in this project.");
            }
            $data['plot_no']    = $plotNo;
            $data['size_value'] = $size;
            $data['status']     = 'available';
            // Listed straight away: join the project's open sale phase.
            if (empty($data['release_phase_id'])) {
                $data['release_phase_id'] = $this->plotModel->defaultPhaseId($projectId);
            }

            $this->plotModel->insert($data);
            $this->plotModel->syncProjectTotals($projectId);

            return redirect()->to('/projectplots/inventory?project_id=' . $projectId)
                ->with('success', "Plot {$plotNo} added.");
        }

        $existing = $this->plotModel->find($id);
        if (!$existing) {
            return redirect()->to('/projectplots')->with('error', 'Plot not found.');
        }

        // Identity and size are what the buyer was billed for — only editable
        // while the plot is still free.
        if ($existing['status'] === 'available') {
            if ($plotNo !== $existing['plot_no'] && $this->plotModel->plotNoExists($projectId, $plotNo, $id)) {
                return redirect()->back()->withInput()
                    ->with('error', "Plot number {$plotNo} already exists in this project.");
            }
            $data['plot_no']    = $plotNo;
            $data['size_value'] = $size;
        } else {
            $data['project_id'] = (int) $existing['project_id']; // never move a committed plot
        }

        $this->plotModel->update($id, $data);
        $this->plotModel->syncProjectTotals((int) $existing['project_id']);

        $note = $existing['status'] === 'available'
            ? ''
            : ' (plot number and size were left unchanged — this plot is ' . $existing['status'] . ')';

        return redirect()->to('/projectplots/inventory?project_id=' . $existing['project_id'])
            ->with('success', 'Plot ' . $existing['plot_no'] . ' updated.' . $note);
    }

    /**
     * POST projectplots/setstatus (JSON) — quick status change from the Inventory list, for a plot sold
     * outside the app. Such a plot's status is its plot-sheet remark (remarkStatus): Registry = sold,
     * other text = booked, none = available. Plots held, booked or sold in the app are left to their own flows.
     */
    public function setStatus()
    {
        $csrf = ['name' => csrf_token(), 'hash' => csrf_hash()];
        $plot = $this->plotModel->find((int) $this->request->getPost('plot_id'));
        $want = (string) $this->request->getPost('status');
        if (!$plot || !in_array($want, ['available', 'booked', 'sold'], true)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Plot or status not recognised.', 'csrf' => $csrf])->setStatusCode(400);
        }
        if ($plot['status'] !== 'available') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Plot ' . $plot['plot_no'] . ' is ' . $plot['status'] . ' in the app; change it through its sale, hold or refund.', 'csrf' => $csrf])->setStatusCode(409);
        }
        $old = trim((string) ($plot['remark'] ?? ''));
        $remark = match ($want) {
            'available' => null,
            'sold'      => \App\Models\ProjectPlotModel::remarkStatus($old) === 'sold' ? $old : 'Registry',
            'booked'    => \App\Models\ProjectPlotModel::remarkStatus($old) === 'booked' ? $old : 'Booked',
        };
        $this->plotModel->update((int) $plot['id'], ['remark' => $remark]);
        $this->plotModel->syncProjectTotals((int) $plot['project_id']);

        return $this->response->setJSON(['ok' => true, 'status' => $want, 'remark' => $remark, 'csrf' => $csrf]);
    }

    public function delete($id = null)
    {
        $plot = $this->plotModel->find((int) $id);
        if (!$plot) {
            return redirect()->to('/projectplots')->with('error', 'Plot not found.');
        }
        if ($plot['status'] !== 'available') {
            return redirect()->to('/projectplots/inventory?project_id=' . $plot['project_id'])
                ->with('error', 'Plot ' . $plot['plot_no'] . ' is ' . $plot['status'] . ' and cannot be deleted. Release or refund it first.');
        }

        $this->plotModel->delete((int) $id);
        $this->plotModel->syncProjectTotals((int) $plot['project_id']);

        return redirect()->to('/projectplots/inventory?project_id=' . $plot['project_id'])
            ->with('success', 'Plot ' . $plot['plot_no'] . ' deleted.');
    }

    // ── Holds ───────────────────────────────────────────────────────────────

    /** Force one abandoned hold back to available. */
    public function release($id = null)
    {
        $plot = $this->plotModel->find((int) $id);
        if (!$plot) {
            return redirect()->to('/projectplots')->with('error', 'Plot not found.');
        }

        $res = $this->plotModel->adminRelease((int) $id);
        $to  = '/projectplots/inventory?project_id=' . $plot['project_id'];

        return $res['ok']
            ? redirect()->to($to)->with('success', 'Plot ' . $plot['plot_no'] . ' released back to inventory.')
            : redirect()->to($to)->with('error', $res['error']);
    }

    /** Sweep every hold whose timer has run out. */
    public function reclaim()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        $n = $this->plotModel->reclaimExpiredHolds($projectId);

        return redirect()->to('/projectplots/inventory?project_id=' . $projectId)
            ->with('success', $n > 0 ? "Reclaimed {$n} expired hold(s)." : 'No expired holds to reclaim.');
    }

    /**
     * Tag existing plots with a khasra, in bulk.
     *
     *  mode=range : every plot of the project (optionally one block) whose number
     *               sorts between "from" and "to" gets the chosen khasra.
     *  mode=auto  : untagged plots are filled into the project's khasras in order,
     *               each up to its Khasra Mapping area (less what is already tagged).
     */
    public function assignKhasra()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $back      = '/projectplots/inventory?project_id=' . $projectId;
        $project   = $this->projectModel->find($projectId);
        if (!$project) {
            return redirect()->to('/projectplots')->with('error', 'Project not found.');
        }

        $db      = db_connect();
        $khasras = $db->table('project_khasra_details')
            ->where('project_id', $projectId)->orderBy('id', 'ASC')->get()->getResultArray();
        if (!$khasras) {
            return redirect()->to($back)->with('error', 'Add khasras to the project first (Edit Project -> Khasra Mapping).');
        }

        $mode = (string) $this->request->getPost('mode');

        if ($mode === 'range') {
            $khasra = trim((string) $this->request->getPost('khasra_no'));
            if (!in_array($khasra, array_column($khasras, 'khasra_no'), true)) {
                return redirect()->to($back)->with('error', 'Pick one of the project\'s khasras.');
            }
            $b = $db->table('project_plots')->where('project_id', $projectId);
            $block = trim((string) $this->request->getPost('block'));
            if ($block !== '') {
                $b->where('block', $block);
            }
            $from = trim((string) $this->request->getPost('from_no'));
            $to   = trim((string) $this->request->getPost('to_no'));
            if ($from !== '') {
                $b->where('plot_no >=', $from);
            }
            if ($to !== '') {
                $b->where('plot_no <=', $to);
            }
            $b->update(['khasra_no' => $khasra]);
            $n = $db->affectedRows();

            return redirect()->to($back)->with('success', "Khasra {$khasra} assigned to {$n} plot(s).");
        }

        // auto: fill in order, never past a khasra's mapped area
        $plots = $this->plotModel->where('project_id', $projectId)
            ->orderBy('block', 'ASC')->orderBy('plot_no', 'ASC')->findAll();

        $room = [];
        foreach ($khasras as $k) {
            $room[$k['khasra_no']] = (float) $k['total_units'];
        }
        foreach ($plots as $p) {                       // area already tagged counts as used
            if (!empty($p['khasra_no']) && isset($room[$p['khasra_no']])) {
                $room[$p['khasra_no']] -= (float) $p['size_value'];
            }
        }

        $assigned = 0;
        $left     = 0;
        foreach ($plots as $p) {
            if (!empty($p['khasra_no'])) {
                continue;
            }
            $placed = false;
            foreach ($room as $no => $free) {
                if ((float) $p['size_value'] <= $free + 0.0001) {
                    $this->plotModel->update((int) $p['id'], ['khasra_no' => $no]);
                    $room[$no] -= (float) $p['size_value'];
                    $assigned++;
                    $placed = true;
                    break;
                }
            }
            if (!$placed) {
                $left++;
            }
        }

        $msg = "Assigned {$assigned} plot(s) to khasras.";
        if ($left > 0) {
            $msg .= " {$left} plot(s) did not fit in the khasra areas set under Khasra Mapping and were left unassigned.";
        }

        return redirect()->to($back)->with($left > 0 ? 'error' : 'success', $msg);
    }

    /** A house type of this project, or null. */
    private function db_house_type(int $typeId, int $projectId): ?array
    {
        if ($typeId <= 0) {
            return null;
        }

        return db_connect()->table('project_house_types')
            ->where('id', $typeId)->where('project_id', $projectId)->get()->getRowArray() ?: null;
    }

    // ── Bulk generate ───────────────────────────────────────────────────────

    public function bulk()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'Create a plot-type project first.');
        }

        return view('plots/bulk', [
            'title'     => 'Add Plots in Bulk',
            'projects'  => $this->plotProjects(),
            'projectId' => $projectId,
            'khasras'   => $this->plotModel->khasrasForProject($projectId),
            'houseTypes' => $this->houseTypesIfHousing($projectId),
            'housingOptional' => $this->isBothProject($projectId),
            'stats'     => $this->plotModel->statsForProject($projectId),
        ]);
    }

    /**
     * Generate a numbered group with an explicit quantity and one size.
     */
    public function generate()
    {
        $rules = [
            'project_id'  => 'required|is_natural_no_zero',
            'block'       => 'permit_empty|max_length[20]',
            'khasra_no'   => 'permit_empty|max_length[100]',
            'start_no'    => 'required|is_natural_no_zero',
            'count'       => 'required|is_natural_no_zero|less_than_equal_to[2000]',
            'sizes'       => 'required',
            'pad'         => 'permit_empty|is_natural',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId = (int) $this->request->getPost('project_id');
        $project   = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->back()->withInput()->with('error', 'That project does not hold plot inventory.');
        }

        $block   = trim((string) $this->request->getPost('block'));
        $startNo = (int) $this->request->getPost('start_no');
        $count   = (int) $this->request->getPost('count');
        $pad     = (int) ($this->request->getPost('pad') ?: 3);
        $facing  = trim((string) $this->request->getPost('facing')) ?: null;
        $khasra  = trim((string) $this->request->getPost('khasra_no')) ?: null;

        $houseTypeId = null;
        if (($project['project_type'] ?? '') === 'housing'
            || (($project['project_type'] ?? '') === 'both' && (int) $this->request->getPost('house_type_id') > 0)) {
            $type = $this->db_house_type((int) $this->request->getPost('house_type_id'), $projectId);
            if (!$type) {
                return redirect()->back()->withInput()->with('error', 'Choose a house type for this run of houses.');
            }
            $houseTypeId = (int) $type['id'];
        }
        // Housing: the size comes from the house type, whatever the form posted.
        $sizesRaw = $houseTypeId ? (string) (float) $type['size_value'] : (string) $this->request->getPost('sizes');

        try {
            $sizes = [\App\Services\InventoryGroupService::size($sizesRaw)];
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $res = $this->plotModel->addRun($projectId, [
            'block' => $block, 'start_no' => $startNo, 'count' => $count, 'sizes' => $sizes, 'pad' => $pad,
            'facing' => $facing, 'khasra_no' => $khasra, 'plc_type' => (string) $this->request->getPost('plc_type'),
        ], $houseTypeId);
        $skipped = $res['skipped'];

        if ($res['added'] === 0) {
            return redirect()->back()->withInput()
                ->with('error', "Nothing to add — all {$count} plot numbers already exist in this project.");
        }

        $area = $this->plotModel->syncProjectTotals($projectId);

        $msg = $res['added'] . ' plot(s) added.';
        if ($skipped > 0) {
            $msg .= " {$skipped} skipped (plot number already existed).";
        }
        $msg .= ' Project area is now ' . number_format($area, 2) . ' ' . ($project['project_size_unit'] ?? 'units') . '.';

        return redirect()->to('/projectplots/inventory?project_id=' . $projectId)->with('success', $msg);
    }

    // ── CSV import / template ───────────────────────────────────────────────

    /** A ready-to-fill CSV showing the exact expected header. */
    public function template()
    {
        $out = fopen('php://temp', 'r+');
        if ($this->request->getGet('review')) {
            // the company's plot sheet, every column in its order (ProjectPlotModel::SHEET_COLUMNS);
            // the block and its plot range are written once, on the first plot of each block
            fputcsv($out, array_column(ProjectPlotModel::SHEET_COLUMNS, 0));
            $samples = [
                ['sr_no' => 1, 'block_range' => '1 to 16', 'plot_no' => '1', 'plot_count' => 1, 'block' => '1', 'width' => '24.41', 'length' => '55.00', 'area_sqm' => '124.76', 'size_value' => '149.21', 'facing' => 'East', 'front' => 'Road 30 Ft', 'north' => '2', 'south' => 'Boundry Wall', 'back' => '16'],
                ['sr_no' => 2, 'plot_no' => '2', 'plot_count' => 1, 'width' => '24.41', 'length' => '55.00', 'area_sqm' => '124.76', 'size_value' => '149.21', 'facing' => 'East', 'front' => 'Road 30 Ft', 'north' => '3', 'south' => '1', 'back' => '15'],
                ['sr_no' => 3, 'block_range' => '99 - 113F', 'plot_no' => '112 A', 'remark' => 'Registry', 'plot_count' => 1, 'block' => '5', 'width' => '19.43', 'length' => '45.00', 'area_sqm' => '81.25', 'size_value' => '97.15', 'facing' => 'West', 'front' => 'Road 30 Ft', 'north' => 'Road 30 Ft', 'south' => '112 B', 'back' => '113 A'],
            ];
            foreach ($samples as $r) {
                fputcsv($out, array_map(static fn ($k) => $r[$k] ?? '', array_keys(ProjectPlotModel::SHEET_COLUMNS)));
            }
        } else {
        fputcsv($out, ['plot_no', 'block', 'khasra_no', 'size_value', 'facing', 'is_corner']);
        fputcsv($out, ['A-001', 'A', '', '95', 'East', '0']);
        fputcsv($out, ['A-002', 'A', '', '120', 'North', '1']);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="nivara-plot-sheet-template.csv"')
            ->setBody($csv);
    }

    /**
     * Import plots from CSV. Rows that are invalid or duplicate are reported and
     * skipped rather than aborting the whole file — a 500-row upload with three
     * bad rows should still land the other 497.
     */
    /**
     * AJAX (Add / Edit Project, Inventory tab): the plot sheet (.xlsx or CSV) as rows for the admin to check and
     * correct before saving the project. Nothing is saved here.
     */
    public function readSheet()
    {
        $file = $this->request->getFile('sheet');
        $ext  = $file ? strtolower((string) $file->getClientExtension()) : '';
        $out  = ['csrf' => csrf_hash()];   // the token turns over on every POST; the form needs the new one to save
        if (!$file || !$file->isValid() || !in_array($ext, ['csv', 'xlsx'], true) || $file->getSize() > 5 * 1024 * 1024) {
            return $this->response->setJSON($out + ['error' => 'Choose the plot sheet as an .xlsx or .csv file under 5 MB.']);
        }
        $table = ProjectPlotModel::sheetTable($file->getTempName(), $ext);
        if (is_string($table)) {
            return $this->response->setJSON($out + ['error' => $table]);
        }
        if (count($table) > 5000) {
            return $this->response->setJSON($out + ['error' => 'Load up to 5,000 plots at a time.']);
        }

        return $this->response->setJSON($out + ['rows' => $table]);
    }

    public function import()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $project   = $this->projectModel->find($projectId);
        if (!$project || !in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
            return redirect()->back()->with('error', 'That project does not hold plot inventory.');
        }

        $file = $this->request->getFile('csv_file');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please choose a CSV file to upload.');
        }
        $ext = strtolower((string) $file->getClientExtension());
        if (!in_array($ext, ['csv', 'xlsx'], true)) {
            return redirect()->back()->with('error', 'Please upload a .csv or .xlsx file.');
        }

        $res = $this->plotModel->importCsv($projectId, $file->getTempName(), $ext);
        if (is_string($res)) {
            return redirect()->back()->with('error', $res);
        }
        ['dupes' => $dupes, 'errors' => $errors] = $res;

        if ($res['added'] === 0) {
            $why = $dupes > 0 ? "all {$dupes} row(s) already exist in this project" : 'no valid rows found';
            return redirect()->back()->with('error', "Nothing imported — {$why}."
                . (!empty($errors) ? ' ' . implode(' ', array_slice($errors, 0, 5)) : ''));
        }

        $area = $this->plotModel->syncProjectTotals($projectId);

        $msg = $res['added'] . ' plot(s) imported.';
        if ($dupes > 0) {
            $msg .= " {$dupes} skipped (already existed).";
        }
        if (!empty($errors)) {
            $msg .= ' ' . count($errors) . ' row(s) rejected: ' . implode(' ', array_slice($errors, 0, 5))
                  . (count($errors) > 5 ? ' …' : '');
        }
        $msg .= ' Project area is now ' . number_format($area, 2) . ' ' . ($project['project_size_unit'] ?? 'units') . '.';

        return redirect()->to('/projectplots/inventory?project_id=' . $projectId)->with('success', $msg);
    }

    /** Export the current inventory (respecting filters) as CSV. */
    public function export()
    {
        $projectId = $this->resolveProjectId($this->request->getGet('project_id'));
        if ($projectId <= 0) {
            return redirect()->to('/projectplots')->with('error', 'No plot project to export.');
        }

        $plots = $this->plotModel->listForAdmin([
            'project_id' => $projectId,
            'status'     => (string) ($this->request->getGet('status') ?? ''),
            'block'      => (string) ($this->request->getGet('block')  ?? ''),
            'khasra'     => (string) ($this->request->getGet('khasra') ?? ''),
            'size'       => (string) ($this->request->getGet('size')   ?? ''),
            'q'          => (string) ($this->request->getGet('q')      ?? ''),
        ]);

        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['plot_no', 'block', 'khasra_no', 'size_value', 'facing', 'is_corner', 'status', 'sale_id', 'holder', 'holder_ref', 'held_until']);
        foreach ($plots as $p) {
            fputcsv($out, [
                $p['plot_no'], $p['block'], $p['khasra_no'] ?? '', $p['size_value'], $p['facing'], $p['is_corner'],
                $p['status'], $p['sale_id'], $p['holder_name'], $p['holder_ref'], $p['held_until'],
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="plots-' . $projectId . '-' . date('Ymd-His') . '.csv"')
            ->setBody($csv);
    }
}
