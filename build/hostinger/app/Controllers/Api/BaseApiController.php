<?php // app/Controllers/Api/BaseApiController.php

namespace App\Controllers\Api;

use App\Libraries\ApiAuth;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Base for every mobile-API controller.
 *
 * Provides one consistent JSON envelope and convenient access to the
 * Bearer-authenticated user. Deliberately does NOT extend the web
 * BaseController (no session/referral helpers) — the API is stateless.
 *
 * Envelope shape:
 *   { "status": "success|error", "message": string, "data": mixed, "errors": object|null }
 */
abstract class BaseApiController extends Controller
{
    protected $helpers = ['text'];

    /** Decoded JSON body cache. */
    protected ?array $json = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /** The Bearer-authenticated user (null on public endpoints). */
    protected function currentUser(): ?array
    {
        return ApiAuth::user();
    }

    protected function currentUserId(): ?int
    {
        return ApiAuth::id();
    }

    /**
     * Read an input field from JSON body or form-encoded body, in that order.
     */
    protected function input(string $key, $default = null)
    {
        if ($this->json === null) {
            $this->json = (array) (json_decode((string) $this->request->getBody(), true) ?? []);
        }
        if (array_key_exists($key, $this->json)) {
            return $this->json[$key];
        }
        $val = $this->request->getPost($key);
        return $val ?? $default;
    }

    /** Success envelope. */
    protected function ok($data = null, string $message = 'OK', int $status = 200): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
            'errors'  => null,
        ]);
    }

    /** Error envelope. */
    protected function fail(string $message = 'Request failed.', int $status = 400, $errors = null, string $code = 'error'): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ]);
    }

    /** 422 validation-failure helper. */
    protected function validationError($errors, string $message = 'Validation failed.'): ResponseInterface
    {
        return $this->fail($message, 422, $errors, 'validation_error');
    }

    /**
     * Friendly message for a MySQL 1062 unique-constraint violation on an
     * identity column (email / mobile / PAN / Aadhaar), or null if the throwable
     * isn't a duplicate-key error. Backstop for the concurrent-submit race.
     */
    protected function duplicateFieldMessage(\Throwable $e): ?string
    {
        $m = $e->getMessage();
        if (stripos($m, 'Duplicate entry') === false && stripos($m, '1062') === false) {
            return null;
        }
        $lm = strtolower($m);
        if (strpos($lm, 'email')   !== false) return 'That email is already registered.';
        if (strpos($lm, 'mobile')  !== false) return 'That mobile number is already registered.';
        if (strpos($lm, 'pancard') !== false || strpos($lm, 'pan') !== false) return 'That PAN is already registered.';
        if (strpos($lm, 'aadhar')  !== false) return 'That Aadhaar number is already registered.';
        return 'One of the values you entered is already registered.';
    }
}
