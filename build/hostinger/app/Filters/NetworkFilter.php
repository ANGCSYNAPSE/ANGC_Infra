<?php

namespace App\Filters;

use App\Libraries\ApiAuth;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Refuses the network pages (team, income, withdrawals, rank) to plain investors —
 * investors who are not sub-brokers cannot recruit, so they have none of these.
 * Runs after 'auth' (web) or 'apiauth' (mobile API), and reads the member from the
 * database so a promotion or an admin change applies at once.
 */
class NetworkFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $isApi  = ApiAuth::check();
        $userId = $isApi ? (int) ApiAuth::id() : (int) session()->get('user_id');
        if ($userId <= 0) {
            return;   // not signed in: the auth filter answers that
        }

        $user = \Config\Database::connect()->table('users')
            ->select('broker_investor, is_sub_broker')->where('id', $userId)->get()->getRowArray();
        helper('team');
        if (! $user || ! is_plain_investor($user)) {
            return;
        }

        $msg = 'This section is for brokers and sub-brokers only.';
        if ($isApi || $request->isAJAX()) {
            return service('response')->setStatusCode(403)->setJSON([
                'status' => 'error', 'code' => 'not_available', 'message' => $msg, 'data' => null,
            ]);
        }
        return redirect()->to('/dashboard')->with('error', $msg);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
