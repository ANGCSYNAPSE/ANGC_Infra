<?php namespace App\Controllers;

use App\Models\ProjectModel;
use App\Services\ProjectAccessService;

/**
 * Admin / company-user screen for granting project access.
 *
 * A "company user" here is a GSIPL employee holding the `project-access` role
 * permission. That module is deliberately separate from `project-manage`:
 * admitting members to a project is a different job from editing its unit
 * price, khasra details or rank ladder, and the person who does one should not
 * automatically be able to do the other.
 */
class ProjectAccessController extends BaseController
{
    protected ProjectModel $projects;
    protected ProjectAccessService $access;

    public function __construct()
    {
        $this->projects = new ProjectModel();
        $this->access   = new ProjectAccessService();
    }

    /** Every project with its mode and how many members hold access. */
    public function index()
    {
        $projects = $this->projects->orderBy('id', 'ASC')->findAll();
        $counts   = $this->access->grantCounts();

        return view('projects/access_index', [
            'title'    => 'Project Access',
            'projects' => $projects,
            'counts'   => $counts,
        ]);
    }

    /** One project: its mode, who has access, and who can be added. */
    public function manage(int $projectId = 0)
    {
        $project = $this->projects->find($projectId);
        if (!$project) {
            return redirect()->to('projects/access')->with('error', 'Project not found.');
        }

        $search = trim((string) $this->request->getGet('q'));

        return view('projects/access_manage', [
            'title'      => 'Access — ' . $project['project_name'],
            'project'    => $project,
            'members'    => $this->access->membersFor($projectId),
            'candidates' => $this->access->candidatesFor($projectId, $search),
            'search'     => $search,
            // Member lists, so a saved group can be admitted in one action
            // instead of being re-picked by hand every time.
            'userLists'  => (new \App\Services\UserListService())->all(),
        ]);
    }

    /**
     * Type-ahead search for members not yet granted.
     *
     * The page previously searched by submitting a GET form, which reloaded and
     * threw away every box already ticked — so a multi-select that spanned two
     * searches was impossible and the admin ended up granting one at a time.
     * This returns JSON so the selection survives typing.
     *
     * Route (GET, AJAX): projects/access/search/(:num)?q=
     */
    public function search(int $projectId = 0)
    {
        if (!$this->projects->find($projectId)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => 'Project not found.']);
        }

        $q = trim((string) $this->request->getGet('q'));

        // Below two characters the list is everyone, which is noise rather than
        // a search result. The page already shows a default page of members.
        $rows = $this->access->candidatesFor($projectId, $q, $q === '' ? 25 : 50);

        return $this->response->setJSON([
            'success' => true,
            'query'   => $q,
            'count'   => count($rows),
            'members' => array_map(static fn($r) => [
                'id'     => (int) $r['id'],
                'name'   => $r['member'] ?: 'Member #' . $r['id'],
                'detail' => $r['email'] ?: ($r['mobile'] ?: $r['ref_code']),
            ], $rows),
        ]);
    }

    /** Switch between open-to-all and restricted. */
    public function setMode()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $projectId = (int) $this->request->getPost('project_id');
        $mode      = (string) $this->request->getPost('access_mode');

        try {
            $ok = $this->access->setMode($projectId, $mode, (int) session()->get('user_id'));
        } catch (\RuntimeException | \InvalidArgumentException $e) {
            // Includes the one-way rule: an open project cannot be made private.
            return redirect()->back()->with('error', $e->getMessage());
        }
        if (!$ok) {
            return redirect()->back()->with('error', 'Could not change the access mode.');
        }

        $msg = $mode === ProjectAccessService::MODE_ALL
            ? 'This project is now open to every member, and that cannot be undone. '
              . 'To stop new purchases later, set its status to Disabled.'
            : 'This project is restricted. Only the members you list can see or buy it.';

        return redirect()->back()->with('success', $msg);
    }

    /** Grant one or many members. */
    public function grant()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $projectId = (int) $this->request->getPost('project_id');
        $note      = trim((string) $this->request->getPost('note'));
        $userIds   = (array) ($this->request->getPost('user_ids') ?? []);

        if ($projectId <= 0 || !$this->projects->find($projectId)) {
            return redirect()->back()->with('error', 'Project not found.');
        }
        if (empty($userIds)) {
            return redirect()->back()->with('error', 'Select at least one member to grant access to.');
        }

        $n = $this->access->grantMany($projectId, $userIds, (int) session()->get('user_id'), $note);

        return redirect()->back()->with('success',
            $n . ' member' . ($n === 1 ? '' : 's') . ' granted access to this project.');
    }

    /**
     * Admit everyone on a member list.
     *
     * This writes ordinary per-member grant rows — the same rows a hand-picked
     * grant produces. The list is a saved selection applied at a moment, not a
     * live link: editing it afterwards does not change anyone's access, and
     * nobody has to reason about which list a permission "came from" to
     * understand why a member can see a project.
     */
    public function grantFromList()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $projectId = (int) $this->request->getPost('project_id');
        $listId    = (int) $this->request->getPost('list_id');

        if ($projectId <= 0 || !$this->projects->find($projectId)) {
            return redirect()->back()->with('error', 'Project not found.');
        }

        $listSvc = new \App\Services\UserListService();
        $list    = $listSvc->find($listId);
        if (!$list) {
            return redirect()->back()->with('error', 'Choose a member list.');
        }

        $ids = $listSvc->memberIds($listId);
        if (empty($ids)) {
            return redirect()->back()->with('error',
                '“' . esc($list['name']) . '” has no members yet.');
        }

        $n = $this->access->grantMany(
            $projectId, $ids, (int) session()->get('user_id'),
            'via list: ' . $list['name']
        );

        // Report both numbers: "granted 3 of 12" is the useful message when
        // most of the list already had access, and a bare "3" would look wrong.
        return redirect()->back()->with('success',
            $n . ' of ' . count($ids) . ' member' . (count($ids) === 1 ? '' : 's')
            . ' on “' . esc($list['name']) . '” granted access'
            . ($n < count($ids) ? ' (the rest already had it).' : '.'));
    }

    /**
     * Remove access. Blocks NEW purchases only — anything the member already
     * bought (history, dues, Pay Now, registry, income) is untouched, and must
     * stay that way: with penalties accruing daily, a member who still owes
     * money has to be able to settle it.
     */
    public function revoke()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $projectId = (int) $this->request->getPost('project_id');
        $userId    = (int) $this->request->getPost('user_id');

        if (!$this->access->revoke($projectId, $userId, (int) session()->get('user_id'))) {
            return redirect()->back()->with('error', 'That member does not currently have access.');
        }

        return redirect()->back()->with('success',
            'Access removed. Anything this member already purchased is unaffected, '
            . 'and they can still pay off any outstanding balance.');
    }
}
