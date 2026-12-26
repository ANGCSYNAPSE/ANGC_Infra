<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Login copies a few of the member's fields into the session (verified status, rank,
 * Broker / Investor, role). Admins and the payment flow change those in the database
 * afterwards — approving a payment, a rank upgrade, a role change — so pages that read
 * the session kept showing the old state until the person logged out and in again.
 * Only the dashboard and the rank page refreshed them. This refreshes them on every
 * signed-in request, in one primary-key query.
 */
class SessionSyncFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = (int) ($session->get('user_id') ?? 0);
        if (! $session->get('isLoggedIn') || $userId <= 0) {
            return;
        }

        try {
            $u = \Config\Database::connect()->table('users u')
                ->select('u.verified, u.rank_id, u.broker_investor, u.user_kind, u.profile_upd, u.role_id, u.ref_code, u.sponsor_id, u.is_sub_broker, u.can_promote_sub_broker, u.password, r.name AS role_name')
                ->join('roles r', 'r.id = u.role_id', 'left')
                ->where('u.id', $userId)
                ->get()->getRowArray();
        } catch (\Throwable $e) {
            return;   // a refresh must never break a page
        }
        // A deleted user or role is handled where it matters (the dashboard ends that session).
        if (! $u || $u['role_name'] === null) {
            return;
        }

        // The password this session was signed in with. Changed since (by a reset or by staff): sign in again.
        $mark = $userId . ':' . hash('sha256', (string) $u['password']);
        $seen = (string) $session->get('password_mark');
        if (str_starts_with($seen, $userId . ':') && ! hash_equals($seen, $mark)) {
            $session->remove(array_keys((array) $session->get()));
            $session->regenerate(true);
            $message = 'Your password was changed. Please sign in again.';
            if ($request instanceof IncomingRequest && $request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON(['status' => 'error', 'success' => false, 'message' => $message]);
            }

            return redirect()->to(site_url('login'))->with('error', $message);
        }

        $session->set([
            'password_mark'   => $mark,
            'verified'        => $u['verified'],
            'rank_id'         => $u['rank_id'],
            'broker_investor' => $u['broker_investor'],
            'user_kind'       => $u['user_kind'] ?? 'member',
            'profile_upd'     => $u['profile_upd'],
            'role_id'         => $u['role_id'],
            'role_name'       => $u['role_name'],
            'isAdmin'         => $u['role_name'] === 'Admin',
            'ref'             => $u['ref_code'],
            'sponsor'         => $u['sponsor_id'],
            'is_sub_broker'          => (int) ($u['is_sub_broker'] ?? 0),
            'can_promote_sub_broker' => (int) ($u['can_promote_sub_broker'] ?? 0),
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
