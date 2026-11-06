<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\IncomeModel;
use App\Models\PaymentModel;
use App\Models\RankModel;
use App\Models\SettingModel;
use App\Models\UserModel;

/**
 * Pays the commission a verified payment SHOULD have earned but did not.
 *
 * Why it exists: until the fix of 2026-10-13, only Bank Transfer, UPI, CouponCode and
 * Payment Gateway paid commission. A payment verified as Cheque / NEFT / RTGS / IMPS
 * (the manual channels on Pay Now) was approved but its sponsor and upline earned nothing.
 * This repairs ONE such payment, using the same rules as the live approval:
 *   - direct income to the sponsor at THEIR rank % for the sale's project,
 *   - pass-up to the upline (rank differentials) and the Company remainder,
 *     via PaymentModel::calculatePassUpBonus().
 *
 *   php spark commission:backfill --payment 123            PREVIEW only (writes nothing)
 *   php spark commission:backfill --payment 123 --apply    really write it
 *
 * Safe by design:
 *   - PREVIEW is the default; nothing is written without --apply.
 *   - A payment that already has ANY income row is refused, so running it twice cannot pay twice.
 *   - Only Approved / Part payments with a commission-earning method are accepted.
 *   - Everything happens in one transaction: it all lands or none of it does.
 *
 * Note: the sponsor's rank is read as of NOW (the rank at the time of the original approval is
 * not recorded). If they were upgraded since, the percentage may be higher than it would have been.
 */
class CommissionBackfill extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'commission:backfill';
    protected $description = 'Pays the missing commission on one verified payment (preview by default).';
    protected $usage       = 'commission:backfill --payment <id> [--apply]';
    protected $options     = [
        '--payment' => 'The payments.id to repair.',
        '--apply'   => 'Write the commission. Without it this is a preview and writes nothing.',
    ];

    public function run(array $params)
    {
        // CI4 parses "--payment 123" but not "--payment=123"; accept both (see PenaltyAccrue).
        $paymentId = (int) (CLI::getOption('payment') ?: 0);
        foreach (($_SERVER['argv'] ?? []) as $arg) {
            if ($paymentId === 0 && str_starts_with((string) $arg, '--payment=')) {
                $paymentId = (int) substr((string) $arg, 10);
            }
        }
        $apply = CLI::getOption('apply') !== null || in_array('--apply', $_SERVER['argv'] ?? [], true);

        if ($paymentId <= 0) {
            CLI::error('Give the payment id:  php spark commission:backfill --payment 123');
            return;
        }

        $db      = db_connect();
        $payment = $db->table('payments')->where('id', $paymentId)->get()->getRow();
        if (! $payment) {
            CLI::error("Payment #{$paymentId} not found.");
            return;
        }
        if (! in_array($payment->status, ['Approved', 'Part'], true)) {
            CLI::error("Payment #{$paymentId} is '{$payment->status}'. Only Approved / Part payments can be repaired.");
            return;
        }
        if (! in_array((string) $payment->payment_method, PaymentModel::COMMISSION_METHODS, true)) {
            CLI::error("Payment method '{$payment->payment_method}' earns no commission by design. Nothing to repair.");
            return;
        }
        if ((float) $payment->amount_paid <= 0) {
            CLI::error('This payment has no amount paid.');
            return;
        }
        $existing = (int) $db->table('incomes')->where('payment_id', $paymentId)->countAllResults();
        if ($existing > 0) {
            CLI::error("Payment #{$paymentId} already has {$existing} income row(s). Refusing to pay it twice.");
            return;
        }

        $users   = new UserModel();
        $buyer   = $users->find((int) $payment->id_user);
        $sponsor = $buyer ? $users->where('ref_code', $payment->sponsor_id)->first() : null;
        $companyUserId = (int) ((new SettingModel())->getSetting('company_account_user_id') ?? '1');
        helper('team');
        $isCompanySponsor = $sponsor === null || (int) $sponsor['id'] === $companyUserId || is_plain_investor($sponsor);

        CLI::write(($apply ? 'APPLY' : 'PREVIEW (nothing is written)') . " — payment #{$paymentId}", 'yellow');
        CLI::write(sprintf('  sale %s, project %d, method %s, amount paid ₹%s, status %s',
            $payment->sale_id, $payment->project_id, $payment->payment_method, number_format((float) $payment->amount_paid, 2), $payment->status));
        CLI::write('  buyer:   ' . ($buyer ? trim($buyer['first_name'] . ' ' . $buyer['last_name']) . " (#{$buyer['id']})" : 'NOT FOUND'));
        CLI::write('  sponsor: ' . ($sponsor ? trim($sponsor['first_name'] . ' ' . $sponsor['last_name']) . " (#{$sponsor['id']})" . ($isCompanySponsor ? '  [company account: earns nothing directly]' : '') : 'none (company share)'));

        $rankPct = 0.0;
        if ($sponsor && ! $isCompanySponsor) {
            $row = (new RankModel())->rowForProject((int) $sponsor['rank_id'], (int) $payment->project_id);
            if (! $row) {
                CLI::error('The sponsor has no rank level in this project, so no percentage can be worked out. Stopping.');
                return;
            }
            $rankPct = (float) $row->rank_value;
            CLI::write(sprintf('  sponsor rank in this project: %s at %s%%  (rank as of now)', $row->rank_name ?? '?', rtrim(rtrim(number_format($rankPct, 2), '0'), '.')));
        }
        $direct = round((float) $payment->amount_paid * ($rankPct / 100), 2);

        $db->transStart();
        try {
            if ($sponsor && ! $isCompanySponsor) {
                $incomes = new IncomeModel();
                $saved   = $incomes->save([
                    'id_user'            => $sponsor['id'],
                    'project_id'         => $payment->project_id,
                    'payment_id'         => $paymentId,
                    'income_type'        => 'direct',
                    'commission_percent' => $rankPct,
                    'rank_id'            => (int) ($sponsor['rank_id'] ?? 0) ?: null,
                    'income_details'     => json_encode([
                        'payment_id'        => $paymentId,
                        'source_user_id'    => $payment->id_user,
                        'rank_differential' => $rankPct . '%',
                        'backfilled'        => date('Y-m-d H:i:s'),
                    ]),
                    'income_amount'      => $direct,
                    'status'             => 'available',
                ]);
                if (! $saved) {
                    throw new \RuntimeException('Could not save the direct income: ' . json_encode($incomes->errors()));
                }
                $incomeId = (int) $incomes->getInsertID();
                $users->update((int) $sponsor['id'], ['total_income' => (float) $sponsor['total_income'] + $direct]);
                (new \App\Services\RefundService())->applyToLiens((int) $sponsor['id'], $incomeId, $direct, 'direct');
            }

            if (! (new PaymentModel())->calculatePassUpBonus($paymentId)) {
                throw new \RuntimeException('Pass-up calculation failed (see writable/logs).');
            }

            CLI::write('  rows this would create:', 'green');
            foreach ($db->table('incomes')->where('payment_id', $paymentId)->orderBy('id')->get()->getResult() as $r) {
                $who = (int) $r->id_user === 0 ? 'Company' : trim(($users->find((int) $r->id_user)['first_name'] ?? '?') . ' ' . ($users->find((int) $r->id_user)['last_name'] ?? ''));
                CLI::write(sprintf('    %-9s %-24s %6s%%   ₹%s', $r->income_type, $who, rtrim(rtrim(number_format((float) $r->commission_percent, 2), '0'), '.'), number_format((float) $r->income_amount, 2)));
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            CLI::error('Failed, nothing was written: ' . $e->getMessage());
            return;
        }

        if ($apply) {
            $db->transComplete();
            if (! $db->transStatus()) {
                CLI::error('The database refused the write; nothing was saved.');
                return;
            }
            try {
                (new \App\Models\ActivityLogModel())->logActivity("Commission backfilled for payment #{$paymentId} (sale {$payment->sale_id})", 'commission', $paymentId, 0);
            } catch (\Throwable $e) { /* the audit line is best-effort */ }
            CLI::write('DONE — commission written.', 'green');
        } else {
            $db->transRollback();
            CLI::write('Preview only — nothing was saved. Add --apply to write these rows.', 'yellow');
        }
    }
}
