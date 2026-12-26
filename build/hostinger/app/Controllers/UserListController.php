<?php namespace App\Controllers;

use App\Services\UserListService;

/**
 * Member lists — named, reusable sets of members.
 *
 * A list grants nothing on its own. Applying one to project access writes
 * ordinary per-member rows, so each grant stays auditable and editing the list
 * afterwards does not silently change anyone's permissions.
 */
class UserListController extends BaseController
{
    protected UserListService $lists;

    public function __construct()
    {
        $this->lists = new UserListService();
    }

    public function index()
    {
        return view('userlists/index', [
            'title' => 'Member Lists',
            'lists' => $this->lists->all(true),
        ]);
    }

    public function manage(int $listId = 0)
    {
        $list = $this->lists->find($listId);
        if (!$list) {
            return redirect()->to('userlists')->with('error', 'List not found.');
        }

        return view('userlists/manage', [
            'title'      => $list['name'],
            'list'       => $list,
            'members'    => $this->lists->members($listId),
            'candidates' => $this->lists->candidates($listId, ''),
        ]);
    }

    /** Type-ahead for the add-members picker. Same contract as project access. */
    public function search(int $listId = 0)
    {
        if (!$this->lists->find($listId)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => 'List not found.']);
        }

        $q    = trim((string) $this->request->getGet('q'));
        $rows = $this->lists->candidates($listId, $q, $q === '' ? 25 : 50);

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

    public function store()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $res = $this->lists->create(
            (string) $this->request->getPost('name'),
            trim((string) $this->request->getPost('description')),
            (int) session()->get('user_id')
        );

        if (!$res['ok']) {
            return redirect()->back()->with('error', $res['error']);
        }
        return redirect()->to('userlists/' . $res['id'])
            ->with('success', 'List created. Add members to it below.');
    }

    public function update(int $listId = 0)
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->lists->find($listId)) {
            return redirect()->to('userlists')->with('error', 'List not found.');
        }

        $res = $this->lists->rename(
            $listId,
            (string) $this->request->getPost('name'),
            trim((string) $this->request->getPost('description'))
        );

        return $res['ok']
            ? redirect()->back()->with('success', 'List updated.')
            : redirect()->back()->with('error', $res['error']);
    }

    public function addMembers()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $listId  = (int) $this->request->getPost('list_id');
        $userIds = (array) ($this->request->getPost('user_ids') ?? []);
        $note    = trim((string) $this->request->getPost('note'));

        if (!$this->lists->find($listId)) {
            return redirect()->to('userlists')->with('error', 'List not found.');
        }
        if (empty($userIds)) {
            return redirect()->back()->with('error', 'Select at least one member to add.');
        }

        $n = $this->lists->addMembers($listId, $userIds, (int) session()->get('user_id'), $note);

        return redirect()->back()->with('success',
            $n . ' member' . ($n === 1 ? '' : 's') . ' added to this list.');
    }

    public function removeMember()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $listId = (int) $this->request->getPost('list_id');
        $userId = (int) $this->request->getPost('user_id');

        if (!$this->lists->removeMember($listId, $userId)) {
            return redirect()->back()->with('error', 'That member is not on this list.');
        }

        // Say plainly what this did NOT do — removing someone from a list is
        // routinely mistaken for withdrawing whatever the list was used for.
        return redirect()->back()->with('success',
            'Removed from the list. Anything this list was previously used for — '
            . 'project access, for instance — is unchanged.');
    }

    public function destroy(int $listId = 0)
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->lists->find($listId)) {
            return redirect()->to('userlists')->with('error', 'List not found.');
        }

        $this->lists->delete($listId);

        return redirect()->to('userlists')->with('success',
            'List deleted. Project access already granted through it is unaffected.');
    }

    public function archive(int $listId = 0)
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        $archive = (string) $this->request->getPost('archive') === '1';
        $this->lists->setArchived($listId, $archive);

        return redirect()->back()->with('success',
            $archive ? 'List archived — it stays available for reference but is hidden from pickers.'
                     : 'List restored.');
    }
}
