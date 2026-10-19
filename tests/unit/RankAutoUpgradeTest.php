<?php

namespace Tests\Unit;

use App\Commands\AutoUpgradeRankCommand;
use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Rank promotion happens when the volume crosses the line — not at 00:01.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * The real rank engine is the `rank:auto-upgrade` command: per-project
 * ladders, upgrade-only, reward income, activity log. The ONLY thing that ran
 * it was the nightly `daily:tasks` cron. The line in the approval flow that
 * would have run it in real time was commented out, with a note deferring to
 * that cron. So a member who crossed a threshold stayed at their old rank
 * until the next night — and on any server where the cron was not installed
 * (staging had three members sitting below their earned rank), forever.
 *
 * The fix runs the same engine, scoped to the buyer and their upline, from
 * both places a verified payment lands. One engine, one set of rules.
 */
final class RankAutoUpgradeTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testFinalApprovalEvaluatesRanksImmediately(): void
    {
        $src = self::method(PaymentController::class, 'markVerifiedPayment');

        // An UNCOMMENTED call — a `//` in front of it is exactly the bug.
        $this->assertMatchesRegularExpression('/^\s*\$this->evaluateRanksUpChain\(/m', $src);
        $this->assertDoesNotMatchRegularExpression(
            '/^\s*\/\/\s*\$this->rankService->checkAndUpgradeUserRank/m',
            $src,
            'The commented-out call was the bug; it must not come back in that form either.'
        );
    }

    /**
     * An instalment raises the sponsors' team volume as much as a first
     * payment does. This path refreshed only the buyer's totals and never
     * checked ranks at all.
     */
    public function testInstalmentApprovalRefreshesTheUplineAndEvaluatesRanks(): void
    {
        $src = self::method(PaymentController::class, 'iaMintCommission');

        $this->assertMatchesRegularExpression('/^\s*\$this->refreshTeamTotalsUpChain\(/m', $src);
        $this->assertMatchesRegularExpression('/^\s*\$this->evaluateRanksUpChain\(/m', $src);
    }

    /** Totals are the engine's input; they must be refreshed BEFORE it runs. */
    public function testTotalsAreRefreshedBeforeRanksAreEvaluated(): void
    {
        foreach (['markVerifiedPayment', 'iaMintCommission'] as $m) {
            $src = self::method(PaymentController::class, $m);
            $this->assertLessThan(
                strpos($src, '$this->evaluateRanksUpChain('),
                strpos($src, '$this->refreshTeamTotalsUpChain('),
                "{$m}: team totals must be rebuilt before the rank engine reads them"
            );
        }
    }

    /** The real-time path must run the cron's engine, not a second copy of the rules. */
    public function testTheRealTimePathDelegatesToTheSameEngine(): void
    {
        $src = self::method(PaymentController::class, 'evaluateRanksUpChain');

        $this->assertStringContainsString("command('rank:auto-upgrade --users ", $src);
        $this->assertStringContainsString('catch (\Throwable', $src, 'a promotion failure must never fail the approval');
    }

    public function testTheEngineCanBeScopedToGivenMembers(): void
    {
        $src = self::method(AutoUpgradeRankCommand::class, 'run');

        $this->assertStringContainsString("CLI::getOption('users')", $src);
        $this->assertStringContainsString("str_starts_with((string) \$k, 'users=')", $src, 'both --users X and --users=X');
        $this->assertStringContainsString("whereIn('id', \$onlyUsers)", $src);
    }

    /** A promotion tells the member, once, about the rank they reached. */
    public function testAPromotionNotifiesTheMemberOnce(): void
    {
        $src = self::method(AutoUpgradeRankCommand::class, 'run');

        $this->assertStringContainsString("'kind'       => 'rank_upgraded'", $src);
        $this->assertStringContainsString("'rank-upgraded-' . (int) \$userId . '-' . (int) \$rk->rank_id", $src, 'deduped per member + rank');
        $this->assertStringContainsString('$lastPromotion', $src, 'one notice for the final rung, not one per rung');
        $this->assertStringContainsString("if (\$lastPromotion !== null && !\$dryRun)", $src, 'never notify from a dry run');
    }

    /** The upline walk must terminate on a sponsor cycle. */
    public function testTheUplineWalkIsBounded(): void
    {
        $src = self::method(PaymentController::class, 'uplineChainIds');

        $this->assertStringContainsString('$depth < 60', $src);
        $this->assertStringContainsString('isset($seen[$id])', $src);
    }
}
