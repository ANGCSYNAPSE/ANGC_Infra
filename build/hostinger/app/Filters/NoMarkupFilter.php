<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Names, addresses, notes and the like are later shown to staff inside tables. A member or visitor may not
 * send HTML in them, so a typed tag can never run in a staff member's browser. The admin is exempt (notices
 * and templates), and so are password, signature and token fields.
 */
class NoMarkupFilter implements FilterInterface
{
    public const MESSAGE = 'Please remove HTML tags (text such as <b> or <script>) from your entry.';

    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest || in_array(strtoupper($request->getMethod()), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return null;
        }
        $path = trim($request->getUri()->getPath(), '/');
        $app  = str_contains($path, 'api/v1/');   // the mobile app: no web session
        if (! $app && (int) session()->get('role_id') === 1) {
            return null;
        }
        $json = str_contains(strtolower($request->getHeaderLine('Content-Type')), 'application/json')
            ? json_decode((string) $request->getBody(), true) : null;
        if (! self::hasMarkup((array) $request->getPost()) && ! (is_array($json) && self::hasMarkup($json))) {
            return null;
        }

        log_message('warning', 'Refused HTML in a form sent to ' . $path . ' by user ' . ($app ? 'app' : (int) session()->get('user_id')));
        if ($app || $request->isAJAX()) {
            return service('response')->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'success' => false,
                'message' => self::MESSAGE,
                'errors'  => ['_general' => self::MESSAGE],
                'csrf'    => ['csrf_token_name' => csrf_token(), 'csrf_hash' => csrf_hash()],
            ]);
        }

        return redirect()->back()->with('error', self::MESSAGE);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    /** Does any value (at any depth) hold something a browser would read as the start of a tag? */
    public static function hasMarkup(array $data): bool
    {
        foreach ($data as $key => $value) {
            if (preg_match('/pass(word)?|signature|token|csrf/i', (string) $key)) {
                continue;
            }
            if (is_array($value) ? self::hasMarkup($value) : (is_string($value) && preg_match('#<[a-zA-Z!/?]|["\'`]\s*/?\s*on[a-z]{4,}\s*=#i', $value) === 1)) {
                return true;
            }
        }

        return false;
    }
}
