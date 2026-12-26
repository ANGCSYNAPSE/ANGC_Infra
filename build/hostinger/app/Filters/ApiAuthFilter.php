<?php // app/Filters/ApiAuthFilter.php

namespace App\Filters;

use App\Libraries\ApiAuth;
use App\Services\ApiTokenService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Bearer-token guard for the isolated mobile API (api/v1/*).
 *
 * Reads `Authorization: Bearer <token>`, resolves it via ApiTokenService, and
 * stashes the user in ApiAuth for downstream controllers. This filter has no
 * relationship to the web AuthFilter (session) — the two auth schemes run on
 * different route groups and never interfere.
 */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Let CORS preflight through; the 'cors' filter answers OPTIONS.
        if (strtolower($request->getMethod()) === 'options') {
            return;
        }

        $header = $request->getHeaderLine('Authorization');
        if (!preg_match('/^Bearer\s+(\S+)/i', $header, $m)) {
            return $this->unauthorized('Authorization header with a Bearer token is required.');
        }

        $result = (new ApiTokenService())->resolveAccessToken(trim($m[1]));
        if ($result === null) {
            return $this->unauthorized('Your session has expired. Please sign in again.', 'token_expired');
        }

        ApiAuth::setUser($result['user'], $result['token_id']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }

    private function unauthorized(string $message, string $code = 'unauthenticated')
    {
        return service('response')->setStatusCode(401)->setJSON([
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
            'data'    => null,
        ]);
    }
}
