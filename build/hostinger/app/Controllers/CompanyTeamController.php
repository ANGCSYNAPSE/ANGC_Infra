<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\SettingModel;
use App\Models\RoleModel;
use App\Models\RankModel;

/**
 * Company Teams (Phase 5). A company broker (entity_type='Company', the OWNER)
 * manages team members (AGENTS) who onboard customers under the company. Agents
 * never earn — customers they source are sponsored by the company, so all
 * commission accrues to the company; we only record WHO sourced each customer
 * (users.sourced_by_member) for the company's internal reporting.
 *
 * Gated by the `company_broker_enabled` setting. Owner self-service.
 */
class CompanyTeamController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = \Config\Services::session();
    }

    private function featureOn(): bool
    {
        return ((new SettingModel())->getSetting('company_broker_enabled') ?? 'false') === 'true';
    }

    private function currentUser(): ?array
    {
        $id = (int) session()->get('user_id');
        return $id ? $this->userModel->find($id) : null;
    }

    /** A company OWNER is a Company entity that is not itself an agent. */
    private function isOwner(?array $u): bool
    {
        return $u && ($u['entity_type'] ?? 'Individual') === 'Company' && empty($u['parent_company_id']);
    }

    /**
     * Per-agent performance from the sales they sourced (payments.sourced_by):
     *   sales      — verified sales (distinct sale_id) sourced by the agent
     *   value      — total verified amount paid on those sales
     *   commission — DIRECT commission the COMPANY earned from those sales
     *                (incomes for the owner on the agent's sourced payments)
     */
    private function agentStats(int $agentId, int $ownerId): array
    {
        $db = \Config\Database::connect();
        $verified = ['Approved', 'Part'];

        $pay = $db->table('payments')
            ->select('COUNT(DISTINCT sale_id) AS sales, COALESCE(SUM(amount_paid),0) AS value')
            ->where('sourced_by', $agentId)
            ->whereIn('status', $verified)
            ->get()->getRowArray();

        $comm = $db->table('incomes i')
            ->select('COALESCE(SUM(i.income_amount),0) AS commission')
            ->join('payments p', 'p.id = i.payment_id')
            ->where('p.sourced_by', $agentId)
            ->where('i.id_user', $ownerId)
            ->whereNotIn('i.status', ['duplicate', 'returned'])
            ->get()->getRowArray();

        return [
            'sales'      => (int) ($pay['sales'] ?? 0),
            'value'      => (float) ($pay['value'] ?? 0),
            'commission' => (float) ($comm['commission'] ?? 0),
        ];
    }

    // =====================================================================
    //  OWNER — My Team
    // =====================================================================

    public function myTeam()
    {
        $u = $this->currentUser();
        if (!$u) return redirect()->to('/login');
        if (!$this->featureOn()) return redirect()->to('/dashboard')->with('error', 'Company teams are not currently enabled.');
        if (!$this->isOwner($u)) return redirect()->to('/dashboard')->with('error', 'Only a company account can manage a team.');

        $members = $this->userModel->where('parent_company_id', $u['id'])->orderBy('id', 'DESC')->findAll();

        // Per-member sourced-customer counts + sales/commission performance.
        $counts = [];
        $stats  = [];
        foreach ($members as $m) {
            $counts[$m['id']] = $this->userModel->where('sourced_by_member', $m['id'])->countAllResults();
            $stats[$m['id']]  = $this->agentStats((int) $m['id'], (int) $u['id']);
        }

        return view('company/team', [
            'title'    => 'My Team',
            'owner'    => $u,
            'members'  => $members,
            'counts'   => $counts,
            'stats'    => $stats,
            'ownerRef' => $u['ref_code'],
        ]);
    }

    /** Add a team member (agent) under this company. */
    public function addMember()
    {
        $u = $this->currentUser();
        if (!$this->featureOn() || !$this->isOwner($u)) {
            return redirect()->to('/dashboard')->with('error', 'You are not authorised to manage a team.');
        }

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'mobile'     => 'required|min_length[10]|is_unique[users.mobile]',
            'password'   => 'required|min_length[8]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $role = (new RoleModel())->where('name', 'User')->first();
        $rank = (new RankModel())->where('rank_name', 'User')->first();

        // Unique 16-digit ref_code (agents have one but it never sponsors anyone).
        do {
            $ref = '';
            for ($i = 0; $i < 16; $i++) { $ref .= random_int(0, 9); }
        } while ($this->userModel->where('ref_code', $ref)->countAllResults() > 0);

        try {
            $this->userModel->insert([
                'first_name'        => trim((string) $this->request->getPost('first_name')),
                'last_name'         => trim((string) $this->request->getPost('last_name')),
                'email'             => trim((string) $this->request->getPost('email')),
                'mobile'            => trim((string) $this->request->getPost('mobile')),
                'password'          => (string) $this->request->getPost('password'), // hashed by UserModel hook
                'ref_code'          => $ref,
                'sponsor_id'        => $u['ref_code'],   // administratively under the company
                'role_id'           => $role['id'] ?? 2,
                'rank_id'           => $rank->rank_id ?? null,
                'status'            => 'active',
                'verified'          => 2,                 // an operator account; not a KYC member
                'email_conf'        => 1,                 // owner-created — skip the email-confirmation loop
                'entity_type'       => 'Individual',
                'broker_investor'   => 'NA',
                'parent_company_id' => $u['id'],          // MARKS this user as a team agent
                'whatsapp_allow'    => '1',
            ]);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'company team add failed: ' . $e->getMessage()); }
            return redirect()->back()->withInput()->with('error', $dup ?? 'Could not add the team member. Please try again.');
        }

        return redirect()->to('company-team')->with('success', 'Team member added. Share their referral link so their signups are credited to your company.');
    }

    /** Activate / deactivate a member (only within the caller's own team). */
    public function toggleMember()
    {
        $u = $this->currentUser();
        if (!$this->featureOn() || !$this->isOwner($u)) {
            return redirect()->to('/dashboard')->with('error', 'Not authorised.');
        }
        $mid = (int) $this->request->getPost('id');
        $m   = $this->userModel->find($mid);
        if (!$m || (int) ($m['parent_company_id'] ?? 0) !== (int) $u['id']) {
            return redirect()->back()->with('error', 'That team member is not part of your team.');
        }
        $new = (($m['status'] ?? '') === 'active') ? 'inactive' : 'active';
        $this->userModel->update($mid, ['status' => $new]);
        return redirect()->to('company-team')->with('success', 'Team member ' . ($new === 'active' ? 'activated' : 'deactivated') . '.');
    }

    // =====================================================================
    //  AGENT — My Referrals (their tagged link + sourced customers)
    // =====================================================================

    public function myReferrals()
    {
        $u = $this->currentUser();
        if (!$u) return redirect()->to('/login');
        if (empty($u['parent_company_id'])) {
            return redirect()->to('/dashboard'); // not an agent
        }
        $company   = $this->userModel->find((int) $u['parent_company_id']);
        $customers = $this->userModel->select('id, first_name, last_name, email, mobile, created_at')
            ->where('sourced_by_member', $u['id'])->orderBy('id', 'DESC')->findAll();
        $stats     = $this->agentStats((int) $u['id'], (int) $u['parent_company_id']);

        return view('company/agent', [
            'title'     => 'My Referrals',
            'agent'     => $u,
            'company'   => $company,
            'customers' => $customers,
            'stats'     => $stats,
        ]);
    }
}
