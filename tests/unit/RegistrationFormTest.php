<?php

namespace Tests\Unit;

use App\Controllers\AuthController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * A rejected registration must not cost the applicant the referral.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * The sponsor code reaches the form as `?ref=` on the GET and is held in a
 * hidden field. The form POSTs to /registerref, which has no query string — so
 * when a validation failure re-rendered the page, the controller had no
 * $sponsor to pass and the hidden field rendered EMPTY.
 *
 * The result was a form that had been filled in correctly being told
 * "Sponsor Code is required", every typed field blanked, and no way to submit
 * under that referral again short of finding the original link. The sponsor's
 * commission was lost with it.
 *
 * Two independent halves, so both are pinned:
 *   1. the submit is AJAX, so an error never re-renders the page at all
 *   2. if it does re-render (no JS), the sponsor and the typed values come back
 */
final class RegistrationFormTest extends CIUnitTestCase
{
    private static function viewSource(): string
    {
        return file_get_contents(APPPATH . 'Views/auth/register.php');
    }

    private static function controllerSource(): string
    {
        return file_get_contents(APPPATH . 'Controllers/AuthController.php');
    }

    /** The source of one method, from the file on disk. */
    private static function methodSource(string $method): string
    {
        $r     = (new ReflectionClass(AuthController::class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice(
            $lines,
            $r->getStartLine() - 1,
            $r->getEndLine() - $r->getStartLine() + 1
        ));
    }

    // ── The referral survives a rejection ────────────────────────────────

    public function testTheSponsorCodeIsCarriedBackFromThePostOnARerender(): void
    {
        $source = self::methodSource('registerref');

        $this->assertMatchesRegularExpression(
            "/getPost\('sponsor'\)/",
            $source,
            'On a re-render the sponsor code can only come from the POST — the URL that '
            . 'carried ?ref= is not the URL being posted to. Without this the hidden field '
            . 'renders empty and the applicant is told their sponsor code is missing.'
        );
    }

    public function testTheTeamAgentTagAlsoSurvives(): void
    {
        $this->assertMatchesRegularExpression(
            "/getPost\('source_member'\)/",
            self::methodSource('registerref'),
            'The ?t= agent tag is dropped the same way the sponsor code was.'
        );
    }

    /**
     * setFlashdata + a same-request view() shows the message now AND again on
     * whatever page the applicant opens next. The re-render path must not do it.
     */
    public function testTheRerenderPathDoesNotFlashItsOwnErrors(): void
    {
        $source = self::methodSource('registerref');

        // Isolate the validation-failure branch.
        $pos = strpos($source, '$errors = $this->validator->getErrors();');
        $this->assertNotFalse($pos, 'The validation-failure branch should exist.');
        $branch = substr($source, $pos, 1800);

        $this->assertStringNotContainsString(
            "setFlashdata('error', \\Config\\Services::validation()->getErrors())",
            $branch,
            'Flashing errors on a path that renders instead of redirecting replays them '
            . 'on the next page the applicant visits.'
        );
    }

    // ── Errors come back per field, so they can be shown per field ───────

    public function testValidationFailuresAnswerAjaxWithFieldKeyedErrors(): void
    {
        $source = self::methodSource('registerref');

        $this->assertStringContainsString('isAJAX()', $source, 'The form submits over AJAX.');
        $this->assertMatchesRegularExpression(
            "/'errors'\s*=>\s*\\\$errors/",
            $source,
            'Errors must go back keyed by field so "that email is already taken" can be '
            . 'shown against the email box rather than as a banner.'
        );
    }

    public function testAConcurrentDuplicateIsReportedAgainstItsFieldToo(): void
    {
        $this->assertStringContainsString(
            'duplicateFieldErrors(',
            self::methodSource('registerref'),
            'The duplicate-key race (two signups with one email landing together) should '
            . 'name the field, not just fail generically.'
        );
    }

    /** The helper maps the DB error onto the form field. */
    public function testDuplicateErrorsAreMappedToTheRightField(): void
    {
        $ref    = new ReflectionClass(AuthController::class);
        $method = $ref->getMethod('duplicateFieldErrors');
        $method->setAccessible(true);
        $c = $ref->newInstanceWithoutConstructor();

        $email = $method->invokeArgs($c, [
            new \RuntimeException("Duplicate entry 'a@b.com' for key 'users.email'"),
            'fallback',
        ]);
        $this->assertArrayHasKey('email', $email);
        $this->assertStringContainsStringIgnoringCase('email', $email['email']);

        $mobile = $method->invokeArgs($c, [
            new \RuntimeException("Duplicate entry '9999999999' for key 'users.mobile'"),
            'fallback',
        ]);
        $this->assertArrayHasKey('mobile', $mobile);

        // Anything that is not a duplicate-key error falls back rather than
        // blaming a field at random.
        $other = $method->invokeArgs($c, [new \RuntimeException('connection lost'), 'fallback']);
        $this->assertSame(['_general' => 'fallback'], $other);
    }

    // ── The page keeps what was typed ────────────────────────────────────

    public function testTheSubmitIsAjaxSoTheFormIsNeverRebuiltOnAnError(): void
    {
        $view = self::viewSource();

        $this->assertStringContainsString(
            'submitRegistration(',
            $view,
            'The form should submit through the AJAX helper.'
        );
        $this->assertStringContainsString(
            'applyServerErrors(',
            $view,
            'Server errors must be placed on their fields rather than reloading the page.'
        );
    }

    public function testTypedValuesComeBackOnTheNoJavascriptPath(): void
    {
        $view = self::viewSource();

        // old() reads flashdata that only a redirect+withInput() populates, so
        // on a same-request re-render it is empty. The POST is the fallback.
        foreach (['first_name', 'last_name', 'email', 'mobile'] as $field) {
            $this->assertMatchesRegularExpression(
                "/old\('{$field}',\s*service\('request'\)->getPost\('{$field}'\)/",
                $view,
                "{$field} would render blank after a re-render without a POST fallback."
            );
        }
    }

    public function testTheFormHasAToastThatDoesNotDependOnAnAbsentLibrary(): void
    {
        $view = self::viewSource();

        $this->assertStringContainsString('function showToast(', $view);

        // This page loads no SweetAlert, so a Swal-only toast would silently
        // degrade to a blocking alert() box.
        $start = strpos($view, 'function showToast(');
        $body  = substr($view, $start, 2200);
        $this->assertStringNotContainsString(
            'Swal.fire',
            $body,
            'register.php does not load SweetAlert; the toast must stand on its own.'
        );
        $this->assertStringContainsString('rg-toast', $body, 'The self-contained toast should be used.');
    }

    /** Server text is inserted as text, never as markup. */
    public function testToastContentIsNotInjectedAsHtml(): void
    {
        $start = strpos(self::viewSource(), 'function showToast(');
        $body  = substr(self::viewSource(), $start, 2200);

        $this->assertStringContainsString('textContent', $body);
        $this->assertStringNotContainsString('innerHTML', $body, 'A toast must not build HTML from server text.');
    }

    // ── The retry actually works ─────────────────────────────────────────

    public function testTheRotatedCsrfTokenIsReturnedAndRecoverable(): void
    {
        $source = self::methodSource('registerref');

        $this->assertStringContainsString(
            'csrf_hash()',
            $source,
            'CodeIgniter rotates the token on every accepted POST. Without the new hash '
            . 'in the reply, the SECOND attempt fails on CSRF instead of on anything the '
            . 'applicant did.'
        );

        $this->assertTrue(
            method_exists(AuthController::class, 'registerCsrf'),
            'A reply that never arrives still spends the token; the form needs a way back.'
        );

        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertMatchesRegularExpression(
            "/\\\$routes->get\('\/register-csrf', 'AuthController::registerCsrf'\)/",
            $routes,
            'The recovery endpoint must be routed, and must be a GET so reading the token '
            . 'does not rotate it.'
        );
    }
}
