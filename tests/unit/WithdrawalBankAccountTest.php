<?php

namespace Tests\Unit;

use App\Controllers\WithdrawalController;
use App\Models\UserBankModel;
use App\Models\WithdrawalModel;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * A withdrawal is paid into the account the member chose when they asked.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * A request recorded no account. Every payout-side screen looked up "the
 * member's default account" at the moment the admin processed it — so a
 * default changed between request and payout sent the money to the wrong
 * account, and the member could not choose an account per request at all.
 * The modal also refused to say WHY a request was blocked until after the
 * submit, and gave no way to the page that fixes it.
 */
final class WithdrawalBankAccountTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    private static function modal(): string
    {
        $view = file_get_contents(APPPATH . 'Views/layouts/user_dashboard.php');

        return substr($view, strpos($view, 'id="withdrawalModal"'));
    }

    // ── The request records the account ───────────────────────────────────

    public function testTheRequestRecordsTheChosenAccount(): void
    {
        $this->assertStringContainsString("getPost('bank_id')", self::method(WithdrawalController::class, 'newWithdrawalRequest'));
        $src = self::method(\App\Services\WithdrawalService::class, 'request');

        $this->assertStringContainsString("'bank_id'     => (int) \$bank['id_bank']", $src);
        // Snapshot text too, so an account edited or deleted later does not
        // change what an old request says.
        $this->assertStringContainsString("'bankname'    => (string) \$bank['bankname']", $src);
        $this->assertStringContainsString("'bankaccount' => (string) \$bank['accountnumber']", $src);
    }

    /** Only the member's own VERIFIED accounts are acceptable. */
    public function testAnAccountThatIsNotTheMembersVerifiedOneIsRefused(): void
    {
        $src = self::method(\App\Services\WithdrawalService::class, 'request');

        $this->assertStringContainsString('verifiedAccountsFor((int) $userId)', $src);
        $this->assertStringContainsString('is not a verified account on your profile', $src);
    }

    public function testBankIdIsWritable(): void
    {
        $fields = (new ReflectionClass(WithdrawalModel::class))->getDefaultProperties()['allowedFields'];

        $this->assertContains('bank_id', $fields);
    }

    // ── Payout honours the recorded account ───────────────────────────────

    public static function payoutSites(): array
    {
        return [['getDetails'], ['completeWithdrawal'], ['generateInvoicePdf']];
    }

    /** @dataProvider payoutSites */
    public function testEveryPayoutScreenReadsTheRecordedAccount(string $method): void
    {
        $src = self::method(WithdrawalController::class, $method);

        $this->assertStringContainsString(
            'accountForWithdrawal($withdrawal)',
            $src,
            "{$method} must pay into the account on the request, not today's default"
        );
        $this->assertStringNotContainsString(
            "->where('default', '0')\n                                     ->first()",
            $src,
            "{$method} still looks up the current default"
        );
    }

    public function testTheProcessingListJoinsOnTheRecordedAccount(): void
    {
        $src = self::method(WithdrawalController::class, 'approvedWithdrawal');

        $this->assertStringContainsString('COALESCE(withdrawals.bank_id,', $src);
    }

    public function testTheResolverFallsBackOnlyForRequestsWithoutARecordedAccount(): void
    {
        $src = self::method(UserBankModel::class, 'accountForWithdrawal');

        $this->assertStringContainsString("\$bankId = (int) (\$withdrawal['bank_id'] ?? 0)", $src);
        $this->assertStringContainsString("if (\$bankId > 0)", $src);
        // A deleted account still shows what the member asked for.
        $this->assertStringContainsString("'deleted'       => true", $src);
        // Legacy requests fall back to the default, never to a disabled account.
        $this->assertMatchesRegularExpression("/->where\('default', '0'\)\s*->where\('is_disabled', 0\)\s*->first\(\)/", $src);
    }

    // ── The modal ─────────────────────────────────────────────────────────

    /**
     * Every account is listed — the member sees what is on file and chooses.
     * Only verified ones can be selected; the default is preselected when it
     * is verified, otherwise the first verified account is.
     */
    public function testTheModalListsEveryAccountAndPreselectsAPayableDefault(): void
    {
        $modal = self::modal();

        $this->assertStringContainsString('name="bank_id"', $modal);
        $this->assertStringContainsString('>Default<', $modal);
        $this->assertStringContainsString('✓ Verified', $modal);
        $this->assertStringContainsString('Under v', $modal, 'unverified accounts are shown, marked as awaiting verification');
        $this->assertStringContainsString("\$isVerified ? 'required' : 'disabled'", $modal, 'only a verified account can be chosen');
        // Preselect: the default if verified, else the first verified.
        $this->assertStringContainsString("if ((string) (\$b['default'] ?? '') === '0') { \$wdPreselect = (int) \$b['id_bank']; break; }", $modal);
        $this->assertStringContainsString("if (\$wdPreselect === 0 && \$wdVerified) { \$wdPreselect = (int) \$wdVerified[0]['id_bank']; }", $modal);
        // Shown whenever the member has ANY account, not only verified ones.
        $head = substr($modal, 0, strpos($modal, '>Pay into<'));
        $this->assertStringContainsString('<?php if ($wdHasAny): ?>', $head);
    }

    /** Account numbers are masked on screen. */
    public function testAccountNumbersAreMasked(): void
    {
        $this->assertStringContainsString("substr(\$acc, -4)", self::modal());
    }

    /**
     * The gate is shown BEFORE submit, with the way to fix it — not as a
     * refusal after the member has already filled the form in.
     */
    public function testTheBankGateIsShownUpFrontWithAButtonToTheBankPage(): void
    {
        $modal = self::modal();

        $this->assertStringContainsString('A verified bank account is needed for payout.', $modal);
        // Every button goes to Bank Accounts, where the member adds the account and sees its verification status.
        $this->assertGreaterThanOrEqual(3, substr_count($modal, "site_url('userbank') ?>"), 'the fix is one click away everywhere the gate appears');
        // Wording follows the actual state.
        $this->assertStringContainsString("!\$wdHasAny ? 'Add a bank account' : 'View verification status'", $modal);
    }

    /** The server's refusal also carries the button, for the no-JS / stale-page case. */
    public function testTheServerRefusalCarriesTheButtonToo(): void
    {
        $view = file_get_contents(APPPATH . 'Views/layouts/user_dashboard.php');

        $this->assertStringContainsString("session()->getFlashdata('error') === \\App\\Services\\KycService::GATE_BANK_MESSAGE", $view);
        $this->assertStringContainsString('View bank verification status', $view);
    }

    public function testSubmitIsReplacedByTheBankButtonWhenThereIsNoVerifiedAccount(): void
    {
        $modal = self::modal();
        $footer = substr($modal, strpos($modal, 'class="modal-footer'));

        $this->assertStringContainsString('<?php if ($wdBankOk): ?>', $footer);
        $this->assertStringContainsString("!\$wdHasAny ? 'Add bank account' : 'View verification status'", $footer);
    }

    /** The amount must update even when Submit is replaced by the bank link. */
    public function testTheCalculatedAmountDoesNotDependOnTheSubmitButton(): void
    {
        $view = file_get_contents(APPPATH . 'Views/layouts/user_dashboard.php');
        $fn   = substr($view, strpos($view, 'function calculateTotal()'), 900);

        $this->assertStringContainsString('if (amtInput) {', $fn);
        $this->assertStringContainsString('if (submitBtn) submitBtn.disabled', $fn);
        $this->assertStringNotContainsString('if (amtInput && submitBtn)', $fn, 'with no Submit button the total silently stayed at 0.00');
    }

    /** The profile page has the deep-link target the modal sends members to. */
    public function testTheProfilePageHasTheOnlineKycAnchor(): void
    {
        $profile = file_get_contents(APPPATH . 'Views/profile/index.php');

        $this->assertStringContainsString('id="online-kyc"', $profile);
        $this->assertStringContainsString("if (name === 'online-kyc')", $profile, 'the hash must open the card, not just the page');
    }

    public function testTheMigrationExistsAndIsIdempotent(): void
    {
        $sql = file_get_contents(APPPATH . 'Database/add_withdrawals_bank_id.sql');

        $this->assertStringContainsString('ADD COLUMN `bank_id`', $sql);
        $this->assertStringContainsString('information_schema.columns', $sql);
    }
}
