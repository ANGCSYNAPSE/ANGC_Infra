<?php // app/Controllers/Api/TeamController.php

namespace App\Controllers\Api;

use App\Models\UserModel;

/**
 * Mobile API — team / network for the authenticated user: direct team, unpaid
 * direct members, full downline report, and the hierarchical tree. Reuses
 * UserModel's existing downline methods.
 */
class TeamController extends BaseApiController
{
    protected UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    // ── GET api/v1/team/direct ───────────────────────────────────────────────
    public function direct()
    {
        $user = $this->users->find((int) $this->currentUser()['id']);
        $rows = $this->users->getUsersWithsponsor($user['ref_code']);

        $out = [];
        foreach ($rows as $m) {
            $out[] = [
                'id'             => (int) $m['id'],
                'ref_code'       => $m['ref_code'] ?? null,
                'name'           => trim(($m['first_name'] ?? '') . ' ' . ($m['last_name'] ?? '')),
                'email'          => $m['email'] ?? null,
                'mobile'         => $m['mobile'] ?? null,
                'status'         => $m['status'] ?? null,
                'join_date'      => $m['created_at'] ?? null,
                'purchase_value' => (float) ($m['total_purchase_value'] ?? 0),
                'rank_name'      => $m['rankname'] ?? null,
                'rank_value'     => $m['rankvalue'] ?? null,
                'role'           => $m['role_name'] ?? null,
                'is_paid'        => (float) ($m['total_purchase_value'] ?? 0) > 0,
            ];
        }
        return $this->ok(['count' => count($out), 'direct_team' => $out], 'OK');
    }

    // ── GET api/v1/team/unpaid ───────────────────────────────────────────────
    public function unpaid()
    {
        $user = $this->users->find((int) $this->currentUser()['id']);
        $rows = $this->users->getUnPaidUsersWithsponsor($user['ref_code']);

        $out = [];
        foreach ($rows as $m) {
            $out[] = [
                'id'        => (int) $m['id'],
                'ref_code'  => $m['ref_code'] ?? null,
                'name'      => trim(($m['first_name'] ?? '') . ' ' . ($m['last_name'] ?? '')),
                'email'     => $m['email'] ?? null,
                'mobile'    => $m['mobile'] ?? null,
                'join_date' => $m['created_at'] ?? null,
            ];
        }
        return $this->ok(['count' => count($out), 'unpaid_members' => $out], 'OK');
    }

    // ── GET api/v1/team/downline ─────────────────────────────────────────────
    // Flat performance report for the whole downline.
    public function downline()
    {
        $userId = (int) $this->currentUser()['id'];
        $rows = $this->users->getUserDownlineReport($userId);

        $out = [];
        foreach ($rows as $r) {
            if ((int) ($r['user_id'] ?? 0) === $userId) continue; // skip self row
            $out[] = [
                'id'              => (int) ($r['user_id'] ?? 0),
                'ref_code'        => $r['user_refcode'] ?? null,
                'name'            => trim(($r['user_fname'] ?? '') . ' ' . ($r['user_sname'] ?? '')),
                'mobile'          => $r['user_mobile'] ?? null,
                'rank_name'       => $r['rank_name'] ?? null,
                'rank_value'      => $r['rank_value'] ?? null,
                'purchase_value'  => (float) ($r['purchase_value'] ?? 0),
                'team_size'       => (int) ($r['team_size'] ?? 0),
                'team_volume'     => (float) ($r['team_volume'] ?? 0),
                'sponsor'         => trim(($r['sponsor_fname'] ?? '') . ' ' . ($r['sponsor_lname'] ?? '')),
                'status'          => $r['status'] ?? null,
                'join_date'       => $r['join_date'] ?? null,
            ];
        }
        return $this->ok(['count' => count($out), 'downline' => $out], 'OK');
    }

    // ── GET api/v1/team/tree ─────────────────────────────────────────────────
    // Hierarchical downline tree rooted at the authenticated user.
    public function tree()
    {
        $user = $this->users->find((int) $this->currentUser()['id']);
        $rootRef = $user['ref_code'] ?? null;
        if (!$rootRef) {
            return $this->ok(['tree' => null], 'OK');
        }

        // Single query, then build the tree in memory (mirrors web NetworkController).
        $all = $this->users
            ->select('id, ref_code, sponsor_id, first_name, last_name, email, mobile, city, state, status, picture, broker_investor, total_purchase_value, total_team_purchase, total_team_size, total_income, created_at')
            ->where('status', 'active')->findAll();

        $byRef = [];
        foreach ($all as $u) {
            $u['name'] = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
            $u['children'] = [];
            $byRef[$u['ref_code']] = $u;
        }
        // Link children to parents by sponsor_id => ref_code.
        foreach ($byRef as $ref => $node) {
            $sp = $node['sponsor_id'] ?? null;
            if ($sp !== null && isset($byRef[$sp])) {
                $byRef[$sp]['children'][] =& $byRef[$ref];
            }
        }
        unset($node);

        $tree = isset($byRef[$rootRef]) ? $this->shapeNode($byRef[$rootRef]) : null;
        return $this->ok(['tree' => $tree], 'OK');
    }

    /** Recursively project a tree node into a clean client shape. */
    private function shapeNode(array $n): array
    {
        $children = [];
        foreach ($n['children'] as $c) {
            $children[] = $this->shapeNode($c);
        }
        return [
            'id'                  => (int) $n['id'],
            'ref_code'            => $n['ref_code'] ?? null,
            'name'                => $n['name'] ?? null,
            'status'              => $n['status'] ?? null,
            'broker_investor'     => $n['broker_investor'] ?? null,
            'purchase_value'      => (float) ($n['total_purchase_value'] ?? 0),
            'team_purchase'       => (float) ($n['total_team_purchase'] ?? 0),
            'team_size'           => (int) ($n['total_team_size'] ?? 0),
            'picture'             => !empty($n['picture'])
                                        ? (preg_match('#^https?://#i', $n['picture']) ? $n['picture'] : base_url($n['picture']))
                                        : null,
            'children'            => $children,
        ];
    }
}
