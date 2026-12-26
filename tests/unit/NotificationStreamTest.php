<?php

namespace Tests\Unit;

use App\Controllers\NotificationController;
use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The live stream pushes only what is NEW, and every payment transition
 * feeds it.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * notifications/stream ends every 25 seconds and the browser reconnects,
 * sending the last `id:` it saw as the Last-Event-ID header. The server
 * never read that header — only an ?after_id= query parameter the page never
 * sent — so each connection started at id > 0 and replayed the user's oldest
 * 25 notifications as live events: on every page load, and again every 25
 * seconds. Once staff receive a notification per payment event, that is a
 * toast storm.
 */
final class NotificationStreamTest extends CIUnitTestCase
{
    private static function methodSource(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice(
            $lines,
            $r->getStartLine() - 1,
            $r->getEndLine() - $r->getStartLine() + 1
        ));
    }

    public function testTheStreamHonoursTheBrowsersReconnectCursor(): void
    {
        $source = self::methodSource(NotificationController::class, 'stream');

        $this->assertStringContainsString(
            "getHeaderLine('Last-Event-ID')",
            $source,
            'EventSource sends Last-Event-ID on reconnect. Ignoring it replays history '
            . 'as live events every 25 seconds.'
        );
    }

    public function testAFreshConnectionStartsFromNowNotFromTheBeginning(): void
    {
        $source = self::methodSource(NotificationController::class, 'stream');

        $this->assertStringContainsString(
            'latestIdForUser(',
            $source,
            'With no cursor at all, the stream must start at the user\'s newest id — '
            . 'otherwise every page load pushes their oldest 25 notifications as new.'
        );
    }

    /**
     * Every transition a payment can make must tell someone. The list is the
     * contract; a new transition added without a notifier call is the bug
     * this whole feature existed to fix, returning quietly.
     */
    public static function transitionProvider(): array
    {
        return [
            // createPayment() is the AJAX adapter; the flow is in createPaymentSubmit().
            'manual purchase recorded'      => ['createPaymentSubmit',   'submitted('],
            'gateway callback confirmed'    => ['gatewayCallback',       'submitted('],
            'gateway webhook confirmed'     => ['gatewayWebhook',        'submitted('],
            'gateway reconciled by admin'   => ['gatewayReconcile',      'submitted('],
            'gateway revived by cron'       => ['cronAbandonStale',      'submitted('],
            'Stage A details verified'      => ['markDetailsVerified',   'detailsVerified('],
            'Stage B final approval'        => ['markVerifiedPayment',   'verified('],
            'rejected'                      => ['markBogussPayment',     'rejected('],
            'amount corrected'              => ['correctReceivedAmount', 'amountCorrected('],
            'top-up via gateway'            => ['topupCallback',         'topupReceived('],
            'top-up via bank/UPI'           => ['topupManual',           'topupReceived('],
            'receipt re-uploaded'           => ['processReupload',       'reuploaded('],
        ];
    }

    /**
     * @dataProvider transitionProvider
     */
    public function testEveryPaymentTransitionNotifies(string $method, string $call): void
    {
        $source = self::methodSource(PaymentController::class, $method);

        // Gateway paths record through GatewaySettlement, which raises the event for whichever of them wins.
        if (str_contains($source, '->settle(')) {
            $source = self::methodSource(\App\Services\GatewaySettlement::class, 'announce');
        }
        // Instalments paid outside the app (web and mobile) are recorded by one service.
        if (str_contains($source, 'ManualTopupService')) {
            $source = self::methodSource(\App\Services\ManualTopupService::class, 'record');
        }

        $this->assertStringContainsString(
            'PaymentNotifier',
            $source,
            "{$method} moves a payment but tells nobody."
        );
        $this->assertStringContainsString(
            $call,
            $source,
            "{$method} should raise the '{$call}' event."
        );
    }

    /**
     * The one wording that was wrong: rejecting a payment used to confirm
     * "Payment marked Verified" to the person who had just rejected it.
     */
    public function testRejectingAPaymentDoesNotSayItWasVerified(): void
    {
        $source = self::methodSource(PaymentController::class, 'markBogussPayment');

        $this->assertStringNotContainsString(
            "'Payment marked Verified.'",
            $source,
            'The success flash on a REJECTION claimed the opposite outcome.'
        );
    }
}
