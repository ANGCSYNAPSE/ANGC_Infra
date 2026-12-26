<?php // app/Controllers/BaseController.php - CodeIgniter's default, ensure session helper is loaded

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 * class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    /** The request's JSON body, or null when there is none or it is not valid JSON. */
    protected function jsonBody(bool $assoc = false)
    {
        $data = json_decode((string) $this->request->getBody(), $assoc);

        return json_last_error() === JSON_ERROR_NONE ? $data : null;
    }

    protected $helpers = ['form', 'url', 'session', 'referral', 'upload', 'team', 'pdf']; // Ensure 'session' helper is here

    /**
     * Be sure to declare properties for any property that needs to be
     * assigned by the request, .e.g. $this->session=$service->session;
     */
    protected $session;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = \Config\Services::session();
    }

    /**
     * If a thrown DB exception is a UNIQUE-constraint violation (MySQL 1062) on
     * one of the identity columns (email / mobile / PAN / Aadhaar, in either the
     * `users` or `addon_users` table), return a friendly message; otherwise null.
     *
     * App-level is_unique validation normally catches duplicates first — this is
     * the backstop for the rare concurrent-submit race (two requests both pass
     * validation, then the DB rejects the second) so the user sees a clear
     * message instead of a 500.
     */
    protected function duplicateFieldMessage(\Throwable $e): ?string
    {
        $m = $e->getMessage();
        if (stripos($m, 'Duplicate entry') === false && stripos($m, '1062') === false) {
            return null;
        }
        $lm = strtolower($m);
        if (strpos($lm, 'email')   !== false) return 'That email is already used by another user.';
        if (strpos($lm, 'mobile')  !== false) return 'That mobile number is already used by another user.';
        if (strpos($lm, 'pancard') !== false || strpos($lm, 'pan') !== false) return 'That PAN is already used by another user.';
        if (strpos($lm, 'aadhar')  !== false) return 'That Aadhaar number is already used by another user.';
        return 'One of the values you entered is already in use by another user.';
    }

    /**
     * The same duplicate-key failure, keyed by the FORM FIELD it belongs to.
     *
     * duplicateFieldMessage() answers "what went wrong" as one sentence, which
     * suits a flash banner. A form that stays on screen can do better: it can
     * mark the offending input and say it there, so the person fixes one field
     * instead of re-reading the whole page to work out which.
     *
     * Falls back to a general message under '_general' when the column cannot
     * be identified, so callers always have something to show.
     *
     * @return array<string,string> field name => message
     */
    protected function duplicateFieldErrors(\Throwable $e, string $fallback): array
    {
        $m = $e->getMessage();
        if (stripos($m, 'Duplicate entry') === false && stripos($m, '1062') === false) {
            return ['_general' => $fallback];
        }

        $lm = strtolower($m);
        // Order matters: 'pancard' contains 'pan', and an email address column
        // name can contain neither, so the specific tests come first.
        if (strpos($lm, 'email')   !== false) return ['email'  => 'That email is already registered. Please use a different one, or log in instead.'];
        if (strpos($lm, 'mobile')  !== false) return ['mobile' => 'That mobile number is already registered. Please use a different one.'];
        if (strpos($lm, 'pancard') !== false || strpos($lm, 'pan') !== false) return ['pancard' => 'That PAN is already registered.'];
        if (strpos($lm, 'aadhar')  !== false) return ['aadhar' => 'That Aadhaar number is already registered.'];

        return ['_general' => $fallback];
    }
}