<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;
use App\Models\ActivityLogModel;
use App\Models\SettingModel;

/**
 * Broker-delegated Rank Upgrades (broker-facing).
 *
 * When an admin grants users.can_upgrade_rank, that user (a broker) may upgrade
 * the rank of members in THEIR OWN DOWNLINE — brokers and investors alike.
 * Two hard rules, both re-enforced server-side in upgrade():
 *   1. The target must be in the grantee's downline (UserModel::isDownlineOf).
 *   2. The new rank is capped at ONE RANK BELOW the grantee's own rank, i.e.
 *      the target rank_value must be strictly LESS than the grantee's, and
 *      strictly GREATER than the target member's current rank (upgrade only).
 *
 * Ranks are ordered by rank_value (percentage), never rank_id — 'starter' has
 * the highest id (21) but the lowest value (3.00).
 */
class BrokerRankController extends BaseController
{
    protected $userModel;
    protected $rankModel;
    protected $rankUpgradeModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->userModel        = new UserModel();
        $this->rankModel        = new RankModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->activityLogModel = new ActivityLogModel();
        helper(['url']);
    }

    /** Verified states that may hold this capability (mirror viewuser). */
    private const VERIFIED_STATES = ['3', '4', '6', '7', '8', '9', '10', '11'];

    /** rank_id => ['rank_id','rank_name','rank_value'], ordered by value ASC. */
    private array $ranks = [];

    /** Memoised ladder project (0 = not resolved yet, null = none found). */
    private ?int $ladderProject = null;
    private bool $ladderResolved = false;

    /**
     * Which project's rank ladder this broker operates on.
     *
     * `ranks` holds ONE LADDER PER PROJECT and the ladders are near-identical —
     * both projects run User 5% … Crown 18%. Because a member's rank_id is a
     * single global value, loading every project's ranks into one map made the
     * "Upgrade To" dropdown show ~41 options with duplicate names and identical
     * percentages, and let a broker assign another project's rank_id to their
     * member. The value-based checks in upgrade() cannot catch that: the two
     * rows compare equal on rank_value.
     *
     * Scope to the ladder the broker's own rank belongs to, falling back to the
     * first project so a broker with an unset rank still gets a coherent list.
     */
    private function ladderProjectId(): ?int
    {
        if ($this->ladderResolved) {
            return $this->ladderProject;
        }
        $this->ladderResolved = true;

        $uid    = (int) session()->get('user_id');
        $rankId = $uid > 0 ? (int) ($this->userModel->find($uid)['rank_id'] ?? 0) : 0;

        if ($rankId > 0) {
            $row = $this->rankModel->find($rankId);
            if ($row && (int) $row->project_id > 0) {
                return $this->ladderProject = (int) $row->project_id;
            }
        }

        $first = (new \App\Models\ProjectModel())->orderBy('id', 'ASC')->first();
        $pid   = (int) ($first['id'] ?? 0);

        return $this->ladderProject = ($pid > 0 ? $pid : null);
    }

    private function loadRanks(): array
    {
        if (empty($this->ranks)) {
            $builder   = $this->rankModel->orderBy('rank_value', 'ASC');
            $projectId = $this->ladderProjectId();
            if ($projectId !== null) {
                $builder->where('project_id', $projectId);
            }

            foreach ($builder->findAll() as $r) {
                $this->ranks[(int) $r->rank_id] = [
                    'rank_id'    => (int) $r->rank_id,
                    'rank_name'  => $r->rank_name,
                    'rank_value' => (float) $r->rank_value,
                    'project_id' => (int) $r->project_id,
                ];
            }
        }
        return $this->ranks;
    }

    /** Returns the grantee user row if authorised (capability + verified), else null. */
    private function authorisedUser(): ?array
    {
        $uid = (int) session()->get('user_id');
        if ($uid <= 0) {
            return null;
        }
        $user = $this->userModel->find($uid);
        if (!$user) {
            return null;
        }
        if ((int) ($user['can_upgrade_rank'] ?? 0) !== 1
            || !in_array((string) ($user['verified'] ?? '0'), self::VERIFIED_STATES, true)) {
            return null;
        }
        return $user;
    }

    private function companyUserId(): int
    {
        return (int) ((new SettingModel())->getSetting('company_account_user_id') ?? '1');
    }

    /** Downline members list, each with current rank + the ranks this broker may set. */
    public function index()
    {
        $broker = $this->authorisedUser();
        if (!$broker) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to upgrade ranks.');
        }

        $ranks         = $this->loadRanks();
        $brokerRankVal = $ranks[(int) $broker['rank_id']]['rank_value'] ?? null;

        // Ranks this broker may assign at all = strictly below their own rank.
        $allowedRanks = [];
        if ($brokerRankVal !== null) {
            foreach ($ranks as $r) {
                if ($r['rank_value'] < $brokerRankVal) {
                    $allowedRanks[] = $r;
                }
            }
            usort($allowedRanks, static fn($a, $b) => $a['rank_value'] <=> $b['rank_value']);
        }

        // Downline members (exclude self + the company/master account).
        $teamIds = array_values(array_diff(
            $this->userModel->getTeamMembers((int) $broker['id']),
            [(int) $broker['id'], $this->companyUserId()]
        ));

        $members = [];
        if (!empty($teamIds)) {
            $rows = $this->userModel
                ->select('id, first_name, last_name, ref_code, broker_investor, rank_id')
                ->whereIn('id', $teamIds)
                ->orderBy('id', 'ASC')
                ->findAll();

            foreach ($rows as $m) {
                $mval = $ranks[(int) $m['rank_id']]['rank_value'] ?? null;
                // Targets for THIS member: allowed ranks strictly above their current.
                $targets = array_values(array_filter(
                    $allowedRanks,
                    static fn($r) => $mval !== null && $r['rank_value'] > $mval
                ));
                $members[] = [
                    'id'        => (int) $m['id'],
                    'name'      => trim($m['first_name'] . ' ' . $m['last_name']),
                    'ref_code'  => $m['ref_code'],
                    'type'      => $m['broker_investor'] ?: '—',
                    'rank_name' => $ranks[(int) $m['rank_id']]['rank_name'] ?? '—',
                    'targets'   => $targets,
                ];
            }
        }

        // Name the ladder in play — with several projects live, "Consultant 6%"
        // is ambiguous unless the member can see which project it belongs to.
        $ladderName = null;
        if (($pid = $this->ladderProjectId()) !== null) {
            $ladderName = (new \App\Models\ProjectModel())->find($pid)['project_name'] ?? null;
        }

        return view('brokerrank/index', [
            'title'       => 'Rank Upgrades',
            'brokerRank'  => $ranks[(int) $broker['rank_id']] ?? null,
            'members'     => $members,
            'ladderName'  => $ladderName,
        ]);
    }

    /** Perform an upgrade after re-checking every rule server-side. */
    public function upgrade()
    {
        $broker = $this->authorisedUser();
        if (!$broker) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to upgrade ranks.');
        }

        $targetId  = (int) $this->request->getPost('user_id');
        $newRankId = (int) $this->request->getPost('rank_id');
        if ($targetId <= 0 || $newRankId <= 0) {
            return redirect()->back()->with('error', 'Please choose a member and a rank.');
        }

        // Never the grantee themselves nor the company/master account.
        if ($targetId === (int) $broker['id'] || $targetId === $this->companyUserId()) {
            return redirect()->back()->with('error', 'This member cannot be upgraded.');
        }

        // Rule 1: target must be in the grantee's downline (re-checked server-side).
        if (!$this->userModel->isDownlineOf($targetId, (string) $broker['ref_code'])) {
            return redirect()->back()->with('error', 'You can only upgrade members in your own downline.');
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return redirect()->back()->with('error', 'Member not found.');
        }

        $ranks     = $this->loadRanks();
        $brokerVal = $ranks[(int) $broker['rank_id']]['rank_value'] ?? null;
        $targetVal = $ranks[(int) $target['rank_id']]['rank_value'] ?? null;
        $newRank   = $ranks[$newRankId] ?? null;

        if ($brokerVal === null) {
            return redirect()->back()->with('error', 'Your own rank is not set, so you cannot upgrade others yet.');
        }
        if (!$newRank) {
            return redirect()->back()->with('error', 'Invalid target rank.');
        }
        // Rule 2a (cap): at most one rank below the grantee → strictly below their value.
        if ($newRank['rank_value'] >= $brokerVal) {
            return redirect()->back()->with('error', 'You can only upgrade a member up to one rank below your own.');
        }
        // Rule 2b (upgrade only): the new rank must be above the member's current rank.
        if ($targetVal !== null && $newRank['rank_value'] <= $targetVal) {
            return redirect()->back()->with('error', 'The selected rank is not higher than the member\'s current rank.');
        }

        $this->applyUpgrade($targetId, (int) $target['rank_id'], $newRankId, (int) $broker['id']);

        $this->activityLogModel->logActivity(
            'Broker #' . (int) $broker['id'] . ' upgraded downline user #' . $targetId
                . ' to rank ' . $newRankId . ' (' . $newRank['rank_name'] . ')',
            'profile',
            $targetId
        );

        return redirect()->to('/brokerrank')->with(
            'success',
            trim($target['first_name'] . ' ' . $target['last_name'])
                . ' upgraded to ' . $newRank['rank_name'] . ' successfully.'
        );
    }

    /**
     * Applies the upgrade with the SAME side effects as an admin manual upgrade:
     * a rank_upgrades row per intermediate rank (rewards preserved), then the
     * user's rank_id is moved. upgrade_mode stays 'Manual' (the enum only allows
     * Auto/Manual); upgraded_by = the broker's id + the comment mark it as
     * broker-delegated for the audit trail.
     */
    private function applyUpgrade(int $userId, int $previousRankId, int $newRankId, int $upgradedBy): void
    {
        $all     = $this->rankModel->orderBy('rank_value', 'ASC')->findAll();
        $prevVal = null;
        $newVal  = null;
        foreach ($all as $r) {
            if ((int) $r->rank_id === $previousRankId) { $prevVal = (float) $r->rank_value; }
            if ((int) $r->rank_id === $newRankId)      { $newVal  = (float) $r->rank_value; }
        }

        if ($prevVal !== null && $newVal !== null && $prevVal < $newVal) {
            foreach ($all as $r) {
                if ((float) $r->rank_value > $prevVal && (float) $r->rank_value <= $newVal) {
                    $this->rankUpgradeModel->save([
                        'user_id'          => $userId,
                        'previous_rank_id' => $previousRankId,
                        'new_rank_id'      => (int) $r->rank_id,
                        'rewards'          => $r->rewards,
                        'reward_pic'       => $r->reward_pic,
                        'upgraded_by'      => $upgradedBy,
                        'comments'         => 'Broker-delegated rank upgrade (by user #' . $upgradedBy . ')',
                        'upgrade_mode'     => 'Manual',
                    ]);
                }
            }
        }

        if ($this->userModel->updateRank($userId, $newRankId)) {
            (new \App\Services\RankNotifier())->upgraded($userId, $newRankId, $upgradedBy);
        }
    }
}
