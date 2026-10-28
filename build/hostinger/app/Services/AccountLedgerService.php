<?php // app/Services/AccountLedgerService.php

namespace App\Services;

/**
 * Builds a user's double-entry earnings ledger (Income = debit, Withdrawal =
 * credit) as plain arrays. Extracted so both the web profile page and the
 * mobile API can render the identical ledger from one source of truth.
 *
 * (The web ProfileController keeps its own private copy for now; new consumers
 * should use this service.)
 */
class AccountLedgerService
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * @return array{debit:array,credit:array,debit_total:float,credit_total:float,balance:float}
     */
    public function build(int $userId): array
    {
        // ── DEBIT: income earned (exclude 'duplicate') ───────────────────────
        $incomes = $this->db->table('incomes')
            ->where('id_user', $userId)
            ->where('status !=', 'duplicate')
            ->orderBy('created_at', 'ASC')->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // Resolve source-user names + sale_ids referenced in income_details JSON.
        $srcUserIds = [];
        $payIds     = [];
        foreach ($incomes as $inc) {
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    if (!empty($d['source_user_id'])) $srcUserIds[] = (int) $d['source_user_id'];
                    if (!empty($d['payment_id']))     $payIds[]     = (int) $d['payment_id'];
                }
            }
        }
        $srcUsers = [];
        if ($srcUserIds) {
            foreach ($this->db->table('users')->select('id, first_name, last_name')
                        ->whereIn('id', array_unique($srcUserIds))->get()->getResultArray() as $u) {
                $srcUsers[(int) $u['id']] = trim($u['first_name'] . ' ' . $u['last_name']);
            }
        }
        $saleMap = [];
        if ($payIds) {
            foreach ($this->db->table('payments')->select('id, sale_id')
                        ->whereIn('id', array_unique($payIds))->get()->getResultArray() as $p) {
                $saleMap[(int) $p['id']] = $p['sale_id'];
            }
        }

        $typeLabels = [
            'direct'   => 'Direct Income',
            'passup'   => 'Pass-up Income',
            'lifetime' => 'Lifetime Income',
            'reward'   => 'Reward Income',
        ];

        $debit = [];
        $debitTotal = 0.0;
        foreach ($incomes as $inc) {
            $type = $typeLabels[$inc['income_type']] ?? (ucfirst((string) $inc['income_type']) . ' Income');
            $src = null; $sale = null;
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    $sid = isset($d['source_user_id']) ? (int) $d['source_user_id'] : 0;
                    $pid = isset($d['payment_id'])     ? (int) $d['payment_id']     : 0;
                    $src  = $sid ? ($srcUsers[$sid] ?? null) : null;
                    $sale = $pid ? ($saleMap[$pid]  ?? null) : null;
                }
            }
            $particulars = 'To ' . $type . ($src ? ' — from ' . $src : '');
            $amt = (float) $inc['income_amount'];
            $debitTotal += $amt;
            $debit[] = [
                'date'        => $inc['created_at'],
                'date_human'  => $this->fmtDate($inc['created_at']),
                'particulars' => $particulars,
                'reference'   => $sale ?: ('INC-' . str_pad((string) $inc['id'], 5, '0', STR_PAD_LEFT)),
                'amount'      => $amt,
                'status'      => $inc['status'],
            ];
        }

        // ── CREDIT: withdrawals (exclude 'rejected') ─────────────────────────
        $withdrawals = $this->db->table('withdrawals')
            ->select('id, amount_requested, amount_released, adjusted_against_creditnote, payment_method, status, transaction_id, bankname, bankaccount, requested_at, serviced_at')
            ->where('user_id', $userId)
            ->where('status !=', 'rejected')
            ->orderBy('requested_at', 'ASC')->orderBy('id', 'ASC')
            ->get()->getResultArray();

        $credit = [];
        $creditTotal = 0.0;
        foreach ($withdrawals as $w) {
            // A completed payout settled partly against a credit note is only
            // partly represented by amount_released — the CN-adjusted portion
            // must be added back in, or the ledger under-counts what actually
            // left the member's balance. See ProfileController::buildLedger()
            // for the fuller explanation (this mirrors that fix).
            // A withdrawal always consumes exactly amount_requested of income
            // (the request must match income records exactly, and all of them
            // are marked withdrawn on completion). released + CN equals that
            // on a clean row, but some completed rows carry a 0 or negative
            // amount_released — crediting requested keeps the ledger tied to
            // the income that actually left.
            $amt = (float) $w['amount_requested'];
            $bank = trim((string) ($w['bankname'] ?? ''));
            $dest = $bank
                ? $bank . (!empty($w['bankaccount']) ? ' A/C ****' . substr((string) $w['bankaccount'], -4) : '')
                : (string) ($w['payment_method'] ?? '');
            $particulars = 'By Withdrawal' . ($dest !== '' ? ' — ' . $dest : '');
            // Make a CN-adjusted withdrawal traceable directly from the
            // ledger row instead of reading as one opaque number.
            $cnAdj = (float) ($w['adjusted_against_creditnote'] ?? 0);
            if ($cnAdj > 0) {
                $particulars .= ' (₹' . number_format($cnAdj, 2) . ' via Credit Note'
                    . ($w['status'] === 'completed'
                        ? ' + ₹' . number_format((float) $w['amount_released'], 2) . ' transferred'
                        : ', ₹' . number_format(max(0, (float) $w['amount_requested'] - $cnAdj), 2) . ' transfer pending')
                    . ')';
            }
            $creditTotal += $amt;
            $credit[] = [
                'date'         => $w['requested_at'],
                'date_human'   => $this->fmtDate($w['requested_at']),
                'particulars'  => $particulars,
                'reference'    => $w['transaction_id'] ?: ('WDR-' . str_pad((string) $w['id'], 5, '0', STR_PAD_LEFT)),
                'amount'       => $amt,
                'status'       => $w['status'],
            ];
        }

        // ── CREDIT: income spent on the member's own dues ("Pay with Income",
        //    approved). It leaves the balance exactly like a withdrawal but
        //    never produces a withdrawals row, so it was invisible here and
        //    the closing balance was overstated by every approved adjustment.
        foreach ((new \App\Models\IncomeAdjustmentModel())->approvedForUser($userId) as $ia) {
            $amt  = (float) $ia['amount'];
            $when = $ia['processed_at'] ?: $ia['requested_at'];
            $creditTotal += $amt;
            $credit[] = [
                'date'        => $when,
                'date_human'  => $this->fmtDate($when),
                'particulars' => 'By Income Adjustment — applied to pending payment of ' . $ia['sale_id'],
                'reference'   => $ia['sale_id'] ?: ('IADJ-' . str_pad((string) $ia['id'], 5, '0', STR_PAD_LEFT)),
                'amount'      => $amt,
                'status'      => 'approved',
            ];
        }

        // ── CREDIT: commission clawed back by a refund. The row stays on the
        //    debit side (it was earned), so the reversal must be credited or
        //    the balance keeps it. Only the unspent part: anything already
        //    withdrawn/used before the clawback is credited above already.
        foreach ($this->db->table('incomes')
                    ->select('id, income_amount, amount_withdrawn, updated_at')
                    ->where('id_user', $userId)->where('status', 'returned')
                    ->get()->getResultArray() as $rt) {
            $amt = round((float) $rt['income_amount'] - (float) ($rt['amount_withdrawn'] ?? 0), 2);
            if ($amt <= 0.004) continue;
            $creditTotal += $amt;
            $credit[] = [
                'date'        => $rt['updated_at'],
                'date_human'  => $this->fmtDate($rt['updated_at']),
                'particulars' => 'By Commission Reversal — recovered on a refund',
                'reference'   => 'INC-' . str_pad((string) $rt['id'], 5, '0', STR_PAD_LEFT),
                'amount'      => $amt,
                'status'      => 'reversed',
            ];
        }
        usort($credit, static fn($a, $b) => strcmp((string) $a['date'], (string) $b['date']));

        return [
            'debit'        => $debit,
            'credit'       => $credit,
            'debit_total'  => $debitTotal,
            'credit_total' => $creditTotal,
            'balance'      => round($debitTotal - $creditTotal, 2) + 0.0,   // + 0.0 turns -0.0 into 0.0
        ];
    }

    private function fmtDate($iso): string
    {
        if (!$iso) return '—';
        $t = strtotime($iso);
        return $t ? date('d M Y, h:i a', $t) : (string) $iso;
    }
}
