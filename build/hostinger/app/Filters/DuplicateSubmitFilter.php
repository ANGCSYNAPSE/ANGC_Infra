<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Double-click / double-submit guard for every state-changing request.
 *
 * The same person sending the same POST (same path, same fields, same files) again
 * within WINDOW_SECONDS is a double click, not a second intention: the first one is
 * processed, the repeat is refused. That stops two withdrawal requests, two payment
 * records, two approvals (and so two commissions), two projects, etc.
 *
 * Why the server and not only the page: a double click can send both requests before
 * the page reacts, the CSRF check does not catch it (cookie-mode CSRF accepts both,
 * since both carry the same token), and the mobile app has no page at all.
 *
 * Atomic: the check is one INSERT ... ON DUPLICATE KEY UPDATE on a primary key, so
 * two requests arriving at the same instant cannot both pass.
 */
class DuplicateSubmitFilter implements FilterInterface
{
    public const WINDOW_SECONDS = 8;

    /** Requests that repeat legitimately with identical bodies (polling, lookups, live validation). */
    private const SKIP = '#(records|feed|unread|markread|mark-read|validate|preview|readsheet|pendingpay|getdetails|search|lookup|unreadcount|stream|ping|heartbeat|plotgrid|getplots|getproject|plotmap|applydisc|gateway-callback|webhook|login|logout|lock/verify|otp|captcha|abandon|device-token|refresh)#i';

    public function before(RequestInterface $request, $arguments = null)
    {
        $method = strtoupper($request->getMethod());
        if (! in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return null;
        }
        $path = trim($request->getUri()->getPath(), '/');
        if (preg_match(self::SKIP, $path)) {
            return null;
        }

        $who = (string) (session()->get('user_id') ?? '');
        if ($who === '') {
            $auth = $request->getHeaderLine('Authorization');
            $who  = $auth !== '' ? 'bearer:' . hash('sha256', $auth) : 'ip:' . $request->getIPAddress();
        }

        $key = self::fingerprint($who, $method, $path, (array) $request->getPost(), (string) $request->getBody(), self::fileSummary($request));

        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('request_dedup')) {
                return null;   // not migrated yet: never block
            }
            if (random_int(1, 25) === 1) {
                $db->query('DELETE FROM request_dedup WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 300)]);
            }
            $now   = date('Y-m-d H:i:s');
            $stale = date('Y-m-d H:i:s', time() - self::WINDOW_SECONDS);
            // 1 row affected = first time, 2 = an old entry refreshed (allowed), 0 = repeat inside the window (refused)
            $db->query(
                'INSERT INTO request_dedup (k, created_at) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE created_at = IF(created_at < ?, VALUES(created_at), created_at)',
                [$key, $now, $stale]
            );
            if ($db->affectedRows() !== 0) {
                return null;
            }
        } catch (\Throwable $e) {
            log_message('error', 'DuplicateSubmitFilter: ' . $e->getMessage());
            return null;   // the guard must never take the site down
        }

        log_message('info', 'Duplicate submit refused: ' . $method . ' /' . $path . ' by ' . $who);

        return self::refusal($request);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    /** Same person + same request = same key. The CSRF token is left out (it rotates between clicks). */
    public static function fingerprint(string $who, string $method, string $path, array $post, string $rawBody, string $files = ''): string
    {
        $tokenName = (string) (config('Security')->tokenName ?? 'csrf_test_name');
        unset($post[$tokenName], $post['csrf_token_name'], $post['csrf_hash']);
        self::ksortDeep($post);
        $body = $post !== [] ? json_encode($post) : $rawBody;

        return hash('sha256', $who . '|' . $method . '|' . strtolower($path) . '|' . $body . '|' . $files);
    }

    private static function ksortDeep(array &$a): void
    {
        ksort($a);
        foreach ($a as &$v) {
            if (is_array($v)) {
                self::ksortDeep($v);
            }
        }
    }

    private static function fileSummary(RequestInterface $request): string
    {
        $out = [];
        try {
            foreach ($request->getFiles() as $field => $f) {
                foreach (is_array($f) ? $f : [$f] as $one) {
                    if (is_object($one) && method_exists($one, 'getClientName')) {
                        $out[] = $field . ':' . $one->getClientName() . ':' . $one->getSize();
                    }
                }
            }
        } catch (\Throwable $e) {
            // no files
        }
        sort($out);

        return implode(',', $out);
    }

    private static function refusal(RequestInterface $request)
    {
        $msg = 'Your first click is already being processed, so the repeat was ignored. Please wait a moment and check the result.';
        $response = service('response');
        $isAjax = $request->isAJAX()
            || str_contains(strtolower($request->getHeaderLine('Accept')), 'json')
            || str_starts_with(trim($request->getUri()->getPath(), '/'), 'api/');

        if ($isAjax) {
            $sec = service('security');
            return $response->setStatusCode(409)->setJSON([
                'success'         => false,
                'status'          => false,
                'duplicate'       => true,
                'message'         => $msg,
                // keep the page's CSRF token usable for its next action
                'csrf_token_name' => $sec->getTokenName(),
                'csrf_hash'       => $sec->getHash(),
                'csrf'            => ['csrf_token_name' => $sec->getTokenName(), 'csrf_hash' => $sec->getHash()],
            ]);
        }

        // a page that only shows success / error flashes still tells the person what happened
        return redirect()->back()->with('error', $msg)->with('info', $msg);
    }
}
