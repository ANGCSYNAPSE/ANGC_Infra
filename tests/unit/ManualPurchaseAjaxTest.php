<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * A manual purchase must not cost the member their page when it is refused.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * The purchase page is a wizard — project, quantity, plan, transaction id,
 * attached receipt. Every refusal from the submit answered with a redirect back
 * to `properties/purchase`, so all of that was discarded and the member landed
 * on step one with a banner at the top. The receipt was unrecoverable even in
 * principle: withInput() cannot carry a file.
 *
 * The trigger was a transaction id one character under the server's 12, a rule
 * the page never checked. So the guard has two halves:
 *
 *   1. the page enforces the SAME length rule, so the round-trip never happens
 *   2. when the server refuses anyway, the answer to an AJAX submit is JSON —
 *      never a redirect — so the page can stay put and toast the reason
 */
final class ManualPurchaseAjaxTest extends CIUnitTestCase
{
    private static function viewSource(): string
    {
        return file_get_contents(APPPATH . 'Views/properties/purchase.php');
    }

    private static function controllerSource(): string
    {
        return file_get_contents(APPPATH . 'Controllers/PaymentController.php');
    }

    // ── 1. The page checks what the server checks ────────────────────────

    /**
     * The server rule and the page rule have to be the same number. If the
     * server ever tightens to 14 and the page still says 12, the round-trip
     * (and the reset page) comes straight back.
     */
    public function testThePageEnforcesTheSameTransactionIdLengthAsTheServer(): void
    {
        $server = self::controllerSource();

        $this->assertMatchesRegularExpression(
            "/'transid'\s*=>\s*'required\|min_length\[12\]\|max_length\[30\]'/",
            $server,
            'The server rule moved; the page constants below must move with it.'
        );

        $view = self::viewSource();

        $this->assertMatchesRegularExpression(
            '/const TRANSID_MIN = 12;/',
            $view,
            'The page must reject a short transaction id BEFORE submitting, or the '
            . 'member loses the whole purchase to a rule they were never shown.'
        );
        $this->assertMatchesRegularExpression('/const TRANSID_MAX = 30;/', $view);
    }

    /** Both manual modes, and the credit-note path, must run that check. */
    public function testEveryManualPathValidatesTheTransactionIdBeforeSubmitting(): void
    {
        $view = self::viewSource();

        $this->assertStringContainsString(
            'transidError(transidEl.value)',
            $view,
            'submitManualPayment must check the id length, not just that it is non-empty.'
        );
        $this->assertStringContainsString(
            'transidError(code)',
            $view,
            'The credit-note path sends the code in the transid field, so it is bound by '
            . 'the same rule and must be checked too.'
        );
    }

    /** The fields tell the member the rule up front. */
    public function testTheTransactionIdFieldsDeclareTheirLength(): void
    {
        $view = self::viewSource();

        foreach (['inp_transid_bank', 'inp_transid_upi'] as $id) {
            // The <label for="…"> mentions the id first, so anchor on the
            // input's own id attribute rather than the first match.
            $pos = strpos($view, 'id="' . $id . '"');
            $this->assertNotFalse($pos, "{$id} input should exist");

            $tag = substr($view, $pos, 400);
            $this->assertStringContainsString('minlength="12"', $tag, "{$id} must state the minimum");
            $this->assertStringContainsString('maxlength="30"', $tag, "{$id} must state the maximum");
        }
    }

    // ── 2. A refusal is JSON, so the page survives it ────────────────────

    public function testTheSubmitIsAjaxSoAFailureCannotResetThePage(): void
    {
        $view = self::viewSource();

        $this->assertStringNotContainsString(
            'form.submit();',
            $view,
            'A full-page form POST answers every refusal with a redirect, which discards '
            . 'the units, plan, transaction id and receipt the member just entered.'
        );

        $this->assertStringContainsString(
            'postManualPayment(',
            $view,
            'Both manual paths should submit through the shared AJAX helper.'
        );
    }

    public function testAFailedSubmitShowsAToastAndReleasesTheFormForAnotherTry(): void
    {
        $view = self::viewSource();

        $start = strpos($view, 'async function postManualPayment');
        $this->assertNotFalse($start, 'The AJAX submit helper should exist.');
        $body = substr($view, $start, 2000);

        $this->assertStringContainsString('showToast(', $body, 'The reason must reach the member.');
        $this->assertMatchesRegularExpression(
            "/dataset\.submitted\s*=\s*''/",
            $body,
            'The double-click guard must be released on failure, or the member cannot '
            . 'correct the problem and submit again without reloading.'
        );
        $this->assertStringContainsString(
            'window.location.href',
            $body,
            'Only a success should navigate.'
        );
    }

    /**
     * The controller answers AJAX with JSON and everything else with the
     * redirects it always used, so a client without JS still works.
     */
    public function testTheControllerAdaptsItsAnswerToTheCaller(): void
    {
        $ref = new ReflectionClass(PaymentController::class);

        $this->assertTrue($ref->hasMethod('createPayment'), 'The routed entry point must remain.');
        $this->assertTrue(
            $ref->hasMethod('createPaymentSubmit'),
            'The submit flow should be kept intact behind the adapter, not duplicated.'
        );
        $this->assertTrue(
            $ref->getMethod('createPayment')->isPublic(),
            'createPayment is routed, so it must stay public.'
        );

        $start = strpos(self::controllerSource(), 'public function createPayment()');
        $body  = substr(self::controllerSource(), $start, 2600);

        $this->assertStringContainsString(
            'isAJAX()',
            $body,
            'A plain form POST must keep getting redirects.'
        );
        $this->assertStringContainsString(
            'setJSON(',
            $body,
            'An AJAX submit must get JSON so the page can stay where it is.'
        );
        $this->assertStringContainsString(
            "remove('error')",
            $body,
            'A flashed error read here must be cleared, or it reappears on the next page '
            . 'the member opens.'
        );
    }

    /**
     * Both header spellings CodeIgniter can use for a redirect are read, so the
     * destination is never silently replaced by the fallback.
     */
    public function testTheRedirectTargetIsRecoveredFromEitherHeader(): void
    {
        $start = strpos(self::controllerSource(), 'public function createPayment()');
        $body  = substr(self::controllerSource(), $start, 2600);

        $this->assertStringContainsString("getHeaderLine('Location')", $body);
        $this->assertStringContainsString("getHeaderLine('Refresh')", $body);
    }

    /** The premise the adapter rests on: `to()` sets the header immediately. */
    public function testARedirectResponseCarriesItsTargetBeforeItIsSent(): void
    {
        $r = new RedirectResponse(config('App'));
        $r->to('payments/acknowledge');

        $this->assertSame(
            site_url('payments/acknowledge'),
            $r->getHeaderLine('Location'),
            'If this ever stops being true, the adapter would send every successful '
            . 'purchase to the fallback URL instead of where the flow meant to go.'
        );
    }
}
