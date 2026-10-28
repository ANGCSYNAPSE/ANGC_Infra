<?php

namespace Tests\Unit;

use App\Filters\DuplicateSubmitFilter;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Double click / double submit. What a person can do, and what must happen:
 *
 *   double-click "Request withdrawal"      -> one withdrawal, not two
 *   double-click "Pay Now"                  -> one payment record / one Razorpay order
 *   double-click "Verify payment" (admin)   -> one approval, so commission is paid once
 *   double-click "Save project"             -> one project
 *
 * The server refuses the repeat by its fingerprint (same person, same path, same fields,
 * same files) inside an 8 second window. These tests pin the fingerprint rules and the
 * wiring; the page-side guard (assets/js/angc-once.js) only reduces how often it happens.
 */
final class DuplicateSubmitTest extends CIUnitTestCase
{
    private function key(array $post, string $who = '7', string $path = 'withdrawals/newWithdrawalRequest', string $files = ''): string
    {
        return DuplicateSubmitFilter::fingerprint($who, 'POST', $path, $post, '', $files);
    }

    public function testTheRepeatOfTheSameRequestHasTheSameFingerprint(): void
    {
        $a = ['withdrawalAmount' => '5000', 'withdrawalReason' => 'rent'];
        $this->assertSame($this->key($a), $this->key($a));
    }

    /** The CSRF token can rotate between the two clicks; it must not make the repeat look new. */
    public function testTheCsrfTokenIsIgnored(): void
    {
        $tokenName = config('Security')->tokenName;
        $a = ['withdrawalAmount' => '5000', $tokenName => 'aaa'];
        $b = ['withdrawalAmount' => '5000', $tokenName => 'bbb'];
        $this->assertSame($this->key($a), $this->key($b));
    }

    public function testFieldOrderDoesNotMatter(): void
    {
        $this->assertSame(
            $this->key(['a' => '1', 'b' => ['y' => 2, 'x' => 1]]),
            $this->key(['b' => ['x' => 1, 'y' => 2], 'a' => '1'])
        );
    }

    /** A different amount is a different request and must go through. */
    public function testADifferentValueIsADifferentRequest(): void
    {
        $this->assertNotSame($this->key(['withdrawalAmount' => '5000']), $this->key(['withdrawalAmount' => '5001']));
    }

    /** Two people sending the same thing at the same time are not a double click. */
    public function testDifferentPeopleNeverCollide(): void
    {
        $a = ['withdrawalAmount' => '5000'];
        $this->assertNotSame($this->key($a, '7'), $this->key($a, '8'));
    }

    public function testDifferentPathsNeverCollide(): void
    {
        $this->assertNotSame($this->key([], '7', 'withdrawals/processRequest/10'), $this->key([], '7', 'withdrawals/processRequest/11'));
    }

    public function testADifferentUploadIsADifferentRequest(): void
    {
        $this->assertNotSame($this->key([], '7', 'p', 'receipt:a.jpg:1000'), $this->key([], '7', 'p', 'receipt:b.jpg:1000'));
    }

    /** JSON bodies (the mobile app) are fingerprinted too. */
    public function testRawJsonBodiesAreFingerprinted(): void
    {
        $k1 = DuplicateSubmitFilter::fingerprint('bearer:x', 'POST', 'api/v1/withdrawals/request', [], '{"amount":5000}');
        $k2 = DuplicateSubmitFilter::fingerprint('bearer:x', 'POST', 'api/v1/withdrawals/request', [], '{"amount":6000}');
        $this->assertNotSame($k1, $k2);
    }

    // ── what is NOT guarded: requests that repeat on purpose ──

    public static function repeatingEndpointProvider(): array
    {
        return [
            ['users/records'], ['notifications/feed'], ['notifications/unreadCount'], ['notifications/markRead'],
            ['payments/roi/validate'], ['payments/applydisc'], ['properties/plotgrid/2'], ['payments/gateway-callback'],
            ['login'], ['admin/login'], ['lock/verify'],
        ];
    }

    /** @dataProvider repeatingEndpointProvider */
    public function testPollingAndValidationAreNotBlocked(string $path): void
    {
        $skip = (new ReflectionClass(DuplicateSubmitFilter::class))->getConstant('SKIP');
        $this->assertSame(1, preg_match($skip, $path), $path . ' repeats legitimately and must not be refused.');
    }

    public static function moneyEndpointProvider(): array
    {
        return [
            ['withdrawals/newWithdrawalRequest'], ['withdrawals/processRequest/12'], ['withdrawals/completeWithdrawal/12'],
            ['payments/initiate-gateway'], ['payments/createpayment'], ['payments/topup-manual'],
            ['users/verifyUser'], ['projects/store'], ['projects/store/2'], ['credit-notes/create'],
            ['api/v1/withdrawals/request'], ['api/v1/payments/gateway/purchase/order'],
            ['userbank/store'], ['userbank/addaccount'], ['checkout/start'], ['profile/addon/store'],
        ];
    }

    /** @dataProvider moneyEndpointProvider */
    public function testMoneyAndCreateActionsAreGuarded(string $path): void
    {
        $skip = (new ReflectionClass(DuplicateSubmitFilter::class))->getConstant('SKIP');
        $this->assertSame(0, preg_match($skip, $path), $path . ' must be protected against a double click.');
    }

    // ── wiring ──

    public function testTheFilterRunsOnEveryRequest(): void
    {
        $filters = config('Filters');
        $this->assertSame(DuplicateSubmitFilter::class, $filters->aliases['once'] ?? null);
        $this->assertContains('once', $filters->globals['before']);
    }

    /** Two requests at the same instant must not both pass: the check is a single atomic upsert. */
    public function testTheCheckIsAtomic(): void
    {
        $src = file_get_contents((new ReflectionClass(DuplicateSubmitFilter::class))->getFileName());
        $this->assertStringContainsString('ON DUPLICATE KEY UPDATE', $src);
        $this->assertStringContainsString('affectedRows() !== 0', $src);
    }

    /** A refused AJAX call still hands back a CSRF token, so the page's next action works. */
    public function testTheRefusalKeepsTheCsrfTokenUsable(): void
    {
        $src = file_get_contents((new ReflectionClass(DuplicateSubmitFilter::class))->getFileName());
        $this->assertStringContainsString("'csrf_hash'", $src);
        $this->assertStringContainsString('setStatusCode(409)', $src);
    }

    /** The page-side guard is loaded on every signed-in page. */
    public function testThePageGuardIsLoaded(): void
    {
        $theme = file_get_contents(APPPATH . 'Views/layouts/_theme.php');
        $this->assertStringContainsString('assets/js/angc-once.js', $theme);
        $this->assertFileExists(FCPATH . 'assets/js/angc-once.js');
    }
}
