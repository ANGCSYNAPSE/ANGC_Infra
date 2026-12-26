<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

final class ProfilePurchaseLedgerTest extends CIUnitTestCase
{
    private function payment(int $id, string $status, float $amount): array
    {
        return [
            'id' => $id, 'date_human' => '05 Oct 2026', 'project_name' => '<Example Project>',
            'sale_id' => 'GSIPL-A00039', 'sold_units' => 2, 'plan' => 'part',
            'transaction_id' => 'REF-' . $id, 'payment_method' => 'UPI',
            'status' => $status, 'status_label' => $status, 'amount_paid' => $amount,
        ];
    }

    public function testPurchasesRenderWithoutAnyIncomeOrWithdrawals(): void
    {
        $html = view('profile/_ledger_tab', ['ledger' => [
            'purchases' => [$this->payment(42, 'Approved', 500)],
        ]], ['saveData' => false]);
        $this->assertStringContainsString('Payments &amp; Instalments', $html);
        $this->assertStringContainsString('GSIPL-A00039', $html);
        $this->assertStringContainsString('PAY-42', $html);
        $this->assertStringContainsString('UPI', $html);
        $this->assertStringContainsString('&lt;Example Project&gt;', $html);
        $this->assertStringNotContainsString('<Example Project>', $html);
        $this->assertStringNotContainsString('No purchase payments yet.', $html);
    }

    public function testInstalmentsRemainDistinctAndDoNotChangeTheIncomeBalance(): void
    {
        $html = view('profile/_ledger_tab', ['ledger' => [
            'debit_total' => 1000, 'credit_total' => 200, 'balance' => 800,
            'purchases' => [
                $this->payment(42, 'Approved', 500),
                $this->payment(43, 'Part', 100),
                $this->payment(44, 'AVerified', 70),
                $this->payment(45, 'Rejected', 300),
            ],
        ]], ['saveData' => false]);
        $this->assertStringContainsString('PAY-42', $html);
        $this->assertStringContainsString('PAY-43', $html);
        $this->assertMatchesRegularExpression('/Total verified purchase payments.{0,300}?₹600\.00/s', $html);
        $this->assertMatchesRegularExpression('/Awaiting verification.{0,300}?₹70\.00/s', $html);
        $this->assertMatchesRegularExpression('/Closing Balance.{0,400}?₹800\.00/s', $html);
    }

    public function testEmptyLedgerShowsAPurchaseEmptyState(): void
    {
        $html = view('profile/_ledger_tab', ['ledger' => []], ['saveData' => false]);
        $this->assertStringContainsString('No purchase payments yet.', $html);
        $this->assertStringContainsString('No income entries yet.', $html);
    }
}