<?php

namespace Tests\Unit;

use App\Controllers\KycController;
use App\Services\KycService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * A bank account that passes verification is actually marked verified.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * userbank's primary key is `id_bank`. The update that marks an account
 * verified said `where('id', $bankId)`, which threw "Unknown column 'id'" —
 * after the success had been written to kyc_verifications and before the
 * member's bank_verified flag was set. The caller swallowed the exception.
 * So the log said "verified", the member saw no error, and the account stayed
 * unverified — which is why one member's identical account showed verified
 * and another's did not. The admin's "verify this bank" action had the same
 * mistake and could never find the account at all.
 */
final class BankVerificationTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testASuccessfulVerificationMarksTheRowByItsRealKey(): void
    {
        $src = self::method(KycService::class, 'bankVerify');

        $this->assertStringContainsString("->where('id_bank', \$bankId)->where('id_user', \$userId)->update(", $src);
        $this->assertStringNotContainsString(
            "table('userbank')->where('id', \$bankId)",
            $src,
            "userbank has no `id` column; this threw and left every verified account unmarked"
        );
    }

    public function testTheAdminVerifyActionLooksTheAccountUpByItsRealKey(): void
    {
        $src = self::method(KycController::class, 'adminBank');

        $this->assertStringContainsString("->where('id_bank', \$bankId)", $src);
        $this->assertStringNotContainsString("->where('id', \$bankId)", $src);
    }

    /** No table the app writes has a userbank lookup on a column that does not exist. */
    public function testNoUserbankLookupUsesTheWrongKey(): void
    {
        $offenders = [];
        foreach (glob(APPPATH . '{Controllers,Services,Models}/*.php', GLOB_BRACE) as $file) {
            if (preg_match('/-old|-\d{8}/', basename($file))) {
                continue;
            }
            $src = file_get_contents($file);
            if (preg_match("/table\('userbank'\)->where\('id',/", $src)) {
                $offenders[] = basename($file);
            }
        }

        $this->assertSame([], $offenders, 'userbank lookups must use id_bank');
    }

    // ── The flag follows the accounts ────────────────────────────────────

    /**
     * users.bank_verified used to be a one-way latch: set on success, never
     * cleared. Delete the verified account and the profile kept saying
     * "bank verified" while the withdrawal form (rightly) said there was no
     * verified account — both telling the truth as they saw it.
     */
    public function testDeletingAnAccountRecomputesTheMembersFlag(): void
    {
        $src = self::method(\App\Controllers\UserBankController::class, 'disable');

        $this->assertStringContainsString('recomputeBankFlag(', $src);
    }

    /** A changed account number is a different account: verify it afresh. */
    public function testEditingTheNumberOrIfscClearsTheOldVerification(): void
    {
        $src = self::method(\App\Controllers\UserBankController::class, 'update');

        $this->assertStringContainsString('$detailsChanged', $src);
        $this->assertStringContainsString('->invalidateBank(', $src);
        $this->assertStringContainsString('sent for verification', $src, 'the new details wait to be verified again');
    }

    public function testTheFlagIsDerivedFromVerifiedRows(): void
    {
        $src = self::method(KycService::class, 'recomputeBankFlag');

        $this->assertStringContainsString("->where('is_verified', 1)", $src);
        $this->assertStringContainsString("'bank_verified', \$has ? 1 : 0", $src, 'must be able to clear it, not only set it');
    }
}
