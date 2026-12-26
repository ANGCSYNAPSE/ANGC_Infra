<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * LockController
 *
 * Handles the lock-screen password verification endpoint.
 *
 * Routes (add to app/Config/Routes.php):
 *   $routes->post('lock/verify', 'LockController::verify');
 */
class LockScreenController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * POST /lock/verify
     *
     * Expects: { password: '...' }  (+ CSRF field)
     * Returns: JSON { success, message, csrf_name, csrf_token }
     */
    public function verify(): \CodeIgniter\HTTP\ResponseInterface
    {
        // Must be AJAX + POST
        if (! $this->request->isAJAX()) {
            return $this->jsonError('Invalid request.', 400);
        }

        // Must have an active session
        $userId = session()->get('user_id');
        if (! $userId) {
            return $this->jsonError('Session expired. Please log in again.', 401);
        }

        // Validate input
        $password = $this->request->getPost('password');
        if (empty($password)) {
            return $this->jsonError('Please enter your password.');
        }

        // Fetch user
        $user = $this->userModel->find($userId);
        if (! $user) {
            return $this->jsonError('User not found. Please log in again.', 401);
        }

        // Verify password (supports both object and array results)
        $storedHash = is_array($user) ? $user['password'] : $user->password;

        // the same guessing limit as sign-in
        $throttle = new \App\Services\LoginThrottle();
        $account  = 'unlock:' . $userId;
        $wait     = $throttle->waitSeconds($account, $this->request->getIPAddress());
        if ($wait > 0) {
            return $this->jsonError(\App\Services\LoginThrottle::message($wait));
        }

        if (! password_verify($password, $storedHash)) {
            $throttle->failed($account, $this->request->getIPAddress());
            // Log failed attempt (optional — helps with brute-force monitoring)
            log_message('warning', 'Lock screen: failed unlock attempt for user_id=' . $userId);

            return $this->jsonError('Incorrect password. Please try again.');
        }

        $throttle->succeeded($account, $this->request->getIPAddress());

        // Success — return fresh CSRF token so JS can keep making requests
        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Unlocked successfully.',
            'csrf_name'  => csrf_token(),
            'csrf_token' => csrf_hash(),
        ]);
    }

    /* ── Helper ───────────────────────────────────────────────── */
    private function jsonError(string $message, int $status = 200): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'success'    => false,
            'message'    => $message,
            'csrf_name'  => csrf_token(),
            'csrf_token' => csrf_hash(),
        ]);
    }
}