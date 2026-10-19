<?php

namespace Tests\Unit;

use App\Controllers\BaseController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Team / Income / Withdrawal sections are hidden until a member has a downline.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * A member with nobody below them has no team volume, no network income and
 * nothing to withdraw. Those sidebar entries (My Team, Income, Withdrawals) and
 * the dashboard cards (Total Income, Withdrawn, Members, My Volume, Income
 * Portfolio, Wallet & Withdrawals) only appear once they have added their first
 * member. A single gate — member_has_downline() — drives both surfaces, so they
 * can never disagree.
 *
 * Verified against the staging database: a member with directs (e.g. user 6)
 * sees every section; a member with none (e.g. user 31) sees none of them while
 * the rest of their menu (Bank Accounts, Property, Payments) is untouched.
 */
final class NetworkSectionGateTest extends CIUnitTestCase
{
    public function testTheHelperIsAutoloadedAndDefinedByDownlineExistence(): void
    {
        $helpers = (new ReflectionClass(BaseController::class))->getDefaultProperties()['helpers'];
        $this->assertContains('team', $helpers, 'the gate helper must load on every page');

        $src = file_get_contents(APPPATH . 'Helpers/team_helper.php');
        $this->assertStringContainsString('function member_has_downline(', $src);
        // Brokers always see the network sections; investors only once they
        // have a downline — member_shows_network() encodes that.
        $this->assertStringContainsString('function member_shows_network(', $src);
        $this->assertStringContainsString("session()->get('broker_investor')) === 'broker'", $src);
        // "someone below him" = a user whose sponsor_id is this member's ref_code.
        $this->assertStringContainsString("->where('sponsor_id', \$ref)", $src);
        $this->assertStringContainsString('countAllResults() > 0', $src);
    }

    public function testTheSidebarGatesTheThreeNetworkSections(): void
    {
        $menu = file_get_contents(APPPATH . 'Views/layouts/sidemenu.php');

        $open = strpos($menu, 'if (member_shows_network()):');
        $this->assertNotFalse($open, 'the member sidebar must gate on the downline');

        // The gate must open before My Team and close after the Withdrawals block.
        $myTeam      = strpos($menu, '<span>My Team</span>', $open);
        $withdrawals = strpos($menu, 'withdrawals/history', $open);
        $endif       = strpos($menu, 'endif; // member_has_downline', $open);
        $this->assertNotFalse($endif);
        $this->assertLessThan($myTeam, $open, 'gate opens before My Team');
        $this->assertLessThan($endif, $withdrawals, 'Withdrawals is inside the gate');
    }

    public function testTheDashboardGatesEveryNetworkCardButNotSelfPurchase(): void
    {
        $tpl = file_get_contents(APPPATH . 'Views/layouts/user_dashboard.php');

        $this->assertSame(
            substr_count($tpl, 'if ($hasDownline):'),
            substr_count($tpl, 'endif; // $hasDownline'),
            'every $hasDownline gate must be closed'
        );
        $this->assertStringContainsString('$hasDownline = member_shows_network();', $tpl);

        $inGate = static function (string $needle) use ($tpl): bool {
            $pos = strpos($tpl, $needle);
            if ($pos === false) {
                return false;
            }
            $lastIf  = strrpos(substr($tpl, 0, $pos), 'if ($hasDownline):');
            $lastEnd = strrpos(substr($tpl, 0, $pos), 'endif; // $hasDownline');
            return $lastIf !== false && ($lastEnd === false || $lastIf > $lastEnd);
        };

        foreach ([
            '<!-- Total Income -->',
            '<!-- Withdrawn -->',
            '<!-- Verified Members -->',
            '<!-- My Volume -->',
            '<!-- Income Portfolio -->',
            '<!-- Wallet & Withdrawals -->',
        ] as $card) {
            $this->assertTrue($inGate($card), "$card must be hidden until there is a downline");
        }

        // Self purchase is personal, not network — it must stay visible.
        $this->assertFalse($inGate('<!-- Purchased Units'), 'the self-purchase card must not be gated');
    }
}
