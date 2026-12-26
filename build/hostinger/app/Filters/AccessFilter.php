<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Refuses a web request whose controller action the caller may not run. Rules: Config\Access. */
class AccessFilter implements FilterInterface
{
    private const BY_ROLE = [1 => 'admin', 4 => 'company', 5 => 'accounts_a', 6 => 'accounts_b',
        7 => 'verifier', 8 => 'withdrawal', 9 => 'withdrawal', 10 => 'registry'];

    /** Older staff accounts are marked by users.verified only; trusted only on a staff account. */
    private const BY_STAFF_CODE = [4 => 'admin', 7 => 'company', 9 => 'verifier', 13 => 'withdrawal',
        14 => 'withdrawal', 15 => 'registry'];

    public function before(RequestInterface $request, $arguments = null)
    {
        $router     = service('router');
        $controller = $router->controllerName();
        if (! is_string($controller)) {
            return null;   // closure route
        }
        $name = ltrim($controller, '\\');
        if (! str_starts_with($name, 'App\\Controllers\\')) {
            return null;
        }
        $name = preg_replace('/Controller$/', '', substr($name, strlen('App\\Controllers\\')));
        $rule = self::ruleFor(config('Access')->rules, $name, (string) $router->methodName());
        if ($rule === null) {
            return null;
        }
        $params = array_values($router->params());
        $me     = [
            'loggedIn' => (bool) session()->get('isLoggedIn'),
            'id'       => (int) session()->get('user_id'),
            'role_id'  => (int) session()->get('role_id'),
            'kind'     => (string) session()->get('user_kind'),
            'verified' => (int) session()->get('verified'),
        ];
        $owns = fn (string $check): bool => $this->owns($check, $me['id'], (string) ($params[0] ?? ''), $request);
        if (self::allows($rule, $me, $owns)) {
            $plain = array_map('strtolower', config('Access')->sameOriginOnly);
            if (! in_array(strtolower($name . '::' . $router->methodName()), $plain, true)
                || self::sameOrigin($request->getHeaderLine('Sec-Fetch-Site'), $request->getHeaderLine('Referer'),
                    (string) parse_url(config('App')->baseURL, PHP_URL_HOST), (string) $request->getHeaderLine('Host'))) {
                return null;
            }
            log_message('warning', "Access refused: {$name}::{$router->methodName()} was opened from another site");

            return redirect()->to(site_url('dashboard'))->with('error', 'Please use the button on this site to do that.');
        }

        $json    = $request->isAJAX() || str_starts_with(trim($request->getUri()->getPath(), '/'), 'api/')
            || str_contains($request->getHeaderLine('Accept'), 'application/json');
        $message = $me['loggedIn'] ? 'You are not allowed to do this.' : 'Please log in to access this page.';
        if ($me['loggedIn']) {
            log_message('warning', "Access refused: user {$me['id']} (role {$me['role_id']}) on {$name}::{$router->methodName()}");
        }
        if ($json) {
            return service('response')->setStatusCode($me['loggedIn'] ? 403 : 401)
                ->setJSON(['status' => 'error', 'success' => false, 'message' => $message]);
        }

        return redirect()->to(site_url($me['loggedIn'] ? 'dashboard' : 'login'))->with('error', $message);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    /** The rule for an action: its own, else the controller's default, else null (not governed). */
    public static function ruleFor(array $rules, string $controller, string $method): ?string
    {
        $rules = array_change_key_case($rules);

        return $rules[strtolower($controller . '::' . $method)] ?? $rules[strtolower($controller)] ?? null;
    }

    /** @param array{loggedIn:bool,role_id:int,kind:string,verified:int} $me */
    public static function allows(string $rule, array $me, callable $owns): bool
    {
        $tokens = array_filter(explode(',', $rule));
        if (in_array('public', $tokens, true)) {
            return true;
        }
        if (! $me['loggedIn']) {
            return false;
        }
        $mine = array_filter([
            self::BY_ROLE[$me['role_id']] ?? null,
            $me['kind'] === 'staff' ? (self::BY_STAFF_CODE[$me['verified']] ?? null) : null,
        ]);
        if (in_array('admin', $mine, true) || in_array('member', $tokens, true)) {
            return true;
        }
        if (in_array('staff', $tokens, true) && ($mine !== [] || $me['kind'] === 'staff')) {
            return true;
        }
        if (array_intersect($tokens, $mine) !== []) {
            return true;
        }
        foreach ($tokens as $token) {
            if (str_starts_with($token, 'owner:') && $owns(substr($token, 6))) {
                return true;
            }
        }

        return false;
    }

    /** Did a page of this site (or the user's own typing) start this request? */
    public static function sameOrigin(string $fetchSite, string $referer, string ...$hosts): bool
    {
        if ($fetchSite !== '') {
            return $fetchSite === 'same-origin' || $fetchSite === 'none';   // every current browser sends this over https
        }
        $from = strtolower((string) parse_url($referer, PHP_URL_HOST));
        $port = parse_url($referer, PHP_URL_PORT);
        foreach ($hosts as $host) {
            $host = strtolower($host);
            if ($from !== '' && ($host === $from || ($port !== null && $host === $from . ':' . $port))) {
                return true;
            }
        }

        return false;
    }

    /** Is the signed-in account a staff account? */
    public static function isStaffSession(): bool
    {
        return (string) session()->get('user_kind') === 'staff' || isset(self::BY_ROLE[(int) session()->get('role_id')]);
    }

    /** Does the record named by the request belong to this member? Anything unclear is "no". */
    private function owns(string $check, int $me, string $param, RequestInterface $request): bool
    {
        if ($me <= 0) {
            return false;
        }
        $db = db_connect();
        switch ($check) {
            case 'user':
                return (int) $param === $me;
            case 'downline':
                return (int) $param === $me || $this->inMyTeam((int) $param, $me);
            case 'addon':
                return $db->table('addon_users')->where(['id' => (int) $param, 'main_user_id' => $me])->countAllResults() > 0;
            case 'addonpost':
                return (int) $request->getPost('main_user_id') === $me;
            case 'withdrawal':
                return $db->table('withdrawals')->where(['id' => (int) $param, 'user_id' => $me])->countAllResults() > 0;
            case 'payment':
                return $param !== '' && $db->table('payments')
                    ->where([ctype_digit($param) ? 'id' : 'sale_id' => $param, 'id_user' => $me])->countAllResults() > 0;
            case 'partialpay':
                // the team screen offers this to a member who has partial payment themselves
                $row = $db->table('users')->select('is_partial_pay_allowed')->where('id', $me)->get()->getRowArray();

                return (int) ($row['is_partial_pay_allowed'] ?? 0) === 1
                    && $this->inMyTeam((int) $request->getPost('user_id'), $me);
        }

        return false;
    }

    private function inMyTeam(int $userId, int $me): bool
    {
        $users = new \App\Models\UserModel();
        $mine  = $users->select('ref_code')->find($me);

        return $userId > 0 && $users->isDownlineOf($userId, (string) ($mine['ref_code'] ?? ''));
    }
}
