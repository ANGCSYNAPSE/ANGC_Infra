<?php

namespace Tests\Unit;

use App\Controllers\WithdrawalController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Member-side "Withdrawal History": one all-status ledger with the invoice
 * (always) and the payout receipt (completed only), each downloadable — and
 * each reachable only by its owner.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * The four status lists each show one status; members asked for a single page
 * with every withdrawal and its documents. It reuses the existing invoice
 * (generateInvoicePdf) and receipt (downloadPdf) endpoints — which previously
 * had NO owner check, so a member could pull another member's payout document
 * by guessing an id. The history page surfaces those links, so the guard is
 * part of the same change.
 *
 * Behaviour proven against the staging database over HTTP (member sees only
 * their own two rows with correct net totals; staff see all with a User
 * column; a member is redirected away from another member's invoice/receipt).
 */
final class WithdrawalHistoryTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    public function testTheRouteAndSidebarEntryExist(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertStringContainsString("'history', 'WithdrawalController::history'", $routes);

        $menu = file_get_contents(APPPATH . 'Views/layouts/sidemenu.php');
        $this->assertStringContainsString('/withdrawals/history">Withdrawal History', $menu);
    }

    public function testHistoryIsScopedToTheMemberButWholeForStaff(): void
    {
        $src = self::method(WithdrawalController::class, 'history');

        // Members see only their own rows; staff (isStaffViewer) see all.
        $this->assertStringContainsString('if (!$this->isStaffViewer()) {', $src);
        $this->assertStringContainsString("\$builder->where('withdrawals.user_id', (int) session()->get('user_id'));", $src);
        // All four statuses — no status filter.
        $this->assertStringNotContainsString("->where('withdrawals.status'", $src);
        $this->assertStringContainsString("return view('withdrawals/history'", $src);
    }

    public function testHistoryComputesTdsFromTheSharedEngine(): void
    {
        $src = self::method(WithdrawalController::class, 'history');

        $this->assertStringContainsString('new \\App\\Services\\CommissionTaxService()', $src);
        $this->assertStringContainsString("\$w['net_after_tds'] = \$tax['net_payable'];", $src);
    }

    /** The invoice and receipt endpoints now refuse someone else's withdrawal. */
    public function testThePdfEndpointsAreGuardedByOwnership(): void
    {
        $guard = self::method(WithdrawalController::class, 'assertCanAccessWithdrawal');
        $this->assertStringContainsString('if ($this->isStaffViewer()) {', $guard);
        $this->assertStringContainsString("(int) (\$withdrawal['user_id'] ?? 0) === (int) session()->get('user_id')", $guard);

        foreach (['downloadPdf', 'generateInvoicePdf'] as $m) {
            $src = self::method(WithdrawalController::class, $m);
            $this->assertStringContainsString('if (!$this->assertCanAccessWithdrawal($withdrawal)) {', $src, "$m must check ownership");
            $this->assertStringContainsString('That withdrawal is not yours.', $src);
        }
    }

    public function testTheViewShowsInvoiceAlwaysAndReceiptOnlyWhenCompleted(): void
    {
        $view = file_get_contents(APPPATH . 'Views/withdrawals/history.php');

        // Invoice link is unconditional; receipt sits inside a completed guard.
        $this->assertStringContainsString("withdrawals/generateInvoicePdf/' . esc(\$x['id'])", $view);
        $receiptPos = strpos($view, "withdrawals/downloadPdf/' . esc(\$x['id'])");
        $this->assertNotFalse($receiptPos);
        $guardPos = strpos($view, "if (\$status === 'completed'): ?>");
        $this->assertNotFalse($guardPos);
        $this->assertLessThan($receiptPos, $guardPos, 'the receipt link must be inside the completed-only guard');

        // All four status badges are styled, and the User column is staff-only.
        foreach (['pending', 'processing', 'completed', 'rejected'] as $s) {
            $this->assertStringContainsString(".st-badge.$s", $view);
        }
        $this->assertStringContainsString('<?php if ($isStaff): ?><th>User</th>', $view);
        // "Total Received" uses the amount actually released.
        $this->assertStringContainsString("\$totalReceived += (float) \$x['amount_released'];", $view);
    }
}
