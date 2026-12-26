<?php

namespace App\Services;

use App\Models\PaymentModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * An instalment paid outside the app (Cheque / NEFT / RTGS / IMPS / UPI / Bank Transfer), recorded with its
 * receipt for accounts to verify. The website's "Pay Now" and the mobile app both come through here.
 */
class ManualTopupService
{
    public const METHODS = ['Cheque', 'NEFT', 'RTGS', 'IMPS', 'UPI', 'Bank Transfer'];

    private PaymentModel $payments;

    public function __construct(?PaymentModel $payments = null)
    {
        $this->payments = $payments ?? new PaymentModel();
    }

    /**
     * @param int   $userId the buyer who owns the sale
     * @param array $in     sale_id, amount, payment_method, transaction_id, request_token
     *
     * @return array{ok:bool, result:string, message:string, payment_id?:int, row?:array}
     *               result is 'recorded', 'duplicate' or 'refused'
     */
    public function record(int $userId, array $in, ?UploadedFile $file): array
    {
        $saleId = trim((string) ($in['sale_id'] ?? ''));
        $amount = (int) round((float) ($in['amount'] ?? 0));
        $method = trim((string) ($in['payment_method'] ?? ''));
        $txnId  = trim((string) ($in['transaction_id'] ?? ''));
        $token  = trim((string) ($in['request_token'] ?? ''));

        if (! in_array($method, self::METHODS, true)) {
            return $this->refused('Invalid payment method');
        }
        // Checked before the receipt upload, so a resubmit leaves no orphaned file.
        if ($token !== '' && $this->payments->findByRequestToken($token)) {
            return $this->duplicate();
        }

        $pending = $this->payments->getUserPendingPurchaseBySale($userId, $saleId);
        if (! $pending) {
            return $this->refused('No matching pending purchase');
        }
        $amount = self::validateAmount($pending, $amount);
        if (is_string($amount)) {
            return $this->refused($amount);
        }
        if ($txnId === '') {
            return $this->refused('Transaction ID is required');
        }
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->refused('Please upload a valid receipt');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->refused('Receipt must be under 5 MB');
        }
        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'pdf'], true)) {
            return $this->refused('Receipt must be JPG, PNG, GIF, or PDF');
        }

        helper('upload');
        $stored = store_private_upload($file, 'topup_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $ext);
        $user   = (new UserModel())->find($userId);

        $row = [
            'id_user'         => $userId,
            'project_id'      => $pending['project_id'],
            'sale_id'         => $saleId,
            'broker_investor' => $user['broker_investor'] ?? 'Investor',
            'sold_units'      => 0,
            'payment_date'    => date('Y-m-d H:i:s'),
            'amount_billed'   => $amount,
            'tds_percentage'  => 0.00,
            'tds_amount'      => 0.00,
            'amount_paid'     => $amount,
            'balance'         => max(0, $pending['balance'] - $amount),
            'payment_method'  => $method,
            'plan'            => $pending['plan'],        // carried from the original purchase
            'payment_pic'     => $stored,
            'transaction_id'  => $txnId,
            'sponsor_id'      => $user['sponsor_id'] ?? '',
            'status'          => 'New',                   // accounts verify it
            'is_coupon'       => 0,
            'notes'           => 'Top-up payment for ' . $saleId . ' via ' . $method . ' (plan=' . $pending['plan'] . ')',
            'request_token'   => $token !== '' ? $token : null,   // NULL, so the UNIQUE index ignores it
        ];

        // Two submits at the same moment collide on the UNIQUE token; the loser's receipt is removed.
        try {
            $ok = $this->payments->insert($row);
            $duplicate = $ok === false && $token !== '' && (bool) $this->payments->findByRequestToken($token);
        } catch (\Throwable $e) {
            if (! PaymentModel::isDuplicateKeyError($e)) {
                throw $e;
            }
            $ok        = false;
            $duplicate = true;
        }
        if ($ok === false) {
            $path = private_upload_path($stored);
            if ($path !== null && is_file($path)) {
                @unlink($path);
            }

            return $duplicate ? $this->duplicate() : $this->refused('Could not record this payment. Please try again.');
        }

        $id = (int) $this->payments->getInsertID();
        (new PaymentNotifier())->topupReceived($row + ['id' => $id]);

        return ['ok' => true, 'result' => 'recorded', 'message' => 'Submission received. Accounts will verify shortly.',
            'payment_id' => $id, 'row' => $row];
    }

    /**
     * Part and Full Payment sales take any amount from ₹100 up to the balance, leaving at least ₹105 or nothing;
     * scheduled plans take their instalment. Returns the amount to record, or the reason it is refused.
     *
     * @return int|string
     */
    public static function validateAmount(array $pending, int $amount)
    {
        $balance = (float) $pending['balance'];
        // Amounts are whole rupees but a balance can carry paise (e.g. ₹3,294.86).
        // The full balance is therefore payable as the next whole rupee (₹3,295);
        // comparing against the raw paise value rejected it and left the sale
        // impossible to settle. The stored balance is clamped at 0 afterwards.
        $payable = (int) ceil(round($balance, 2));
        if ($amount <= 0) return 'Amount must be greater than zero.';
        if ($amount > $payable) return 'Amount cannot exceed the pending balance of ' . self::inr($payable) . '.';

        // Before the registered agreement for sale, only what is left of the 10% (RERA section 13).
        if (! empty($pending['agreement_required'])) {
            $room = (float) ($pending['agreement_room'] ?? 0);

            return $amount <= $room + 0.01 ? $amount : SaleAgreementService::message($room);
        }

        $plan = $pending['plan'];

        if ($plan === 'part' || $plan === 'full') {
            // Part Pay and Full Payment: any amount within [100, balance],
            // but a partial payment must not create an unpayable tiny balance.
            //
            // Full Payment MUST be listed here. The fallback at the bottom of
            // this method treats an unrecognised plan as a single scheduled
            // instalment equal to the whole balance, so a Full Payment member
            // would be told to clear the entire remainder in one go — the exact
            // opposite of paying it off across several tranches.
            //
            // The ₹91,000 floor applies only to the FIRST payment, at purchase
            // time; once a sale is open the member may settle the rest in any
            // instalments they like, within the 7-day window.
            // The next payment screen accepts payments from ₹100.  Without
            // this guard, entering (for example) ₹8,79,999 against an
            // ₹8,80,000 balance leaves ₹1: a balance the member can never
            // settle.  Keep ₹105 as a small safety buffer for whole-rupee
            // rounding and make the full remaining balance always valid.
            $balanceInt = $payable;

            // Repair path for a historic balance that was created before the
            // small-remainder guard existed. It can only be cleared in full;
            // it must not remain stuck simply because it is below the normal
            // ₹100 top-up floor.
            if ($balanceInt > 0 && $balanceInt < 100 && $amount === $balanceInt) {
                return $amount;
            }

            if ($amount < 100) return 'Minimum top-up is ' . self::inr(100) . '.';

            $remaining  = $balanceInt - $amount;
            if ($remaining > 0 && $remaining < 105) {
                $maxPartial = $balanceInt - 105;
                $message = 'This payment would leave ' . self::inr($remaining)
                    . ' outstanding. Partial payments must leave at least '
                    . self::inr(105) . '.';

                if ($maxPartial >= 100) {
                    $message .= ' Please pay the full balance of ' . self::inr($balanceInt)
                        . ', or enter ' . self::inr($maxPartial) . ' or less.';
                } else {
                    $message .= ' Please pay the full balance of ' . self::inr($balanceInt) . '.';
                }

                return $message;
            }
            return $amount;
        }

        if ($plan === 'delayed') {
            // Bespoke admin-granted schedule: must equal the NEXT scheduled
            // instalment. Paying the exact remaining balance is also allowed so
            // the final instalment (which absorbs rounding) always clears.
            $next      = $pending['next_instalment'] ?? null;
            $scheduled = $next ? (int) round((float) $next['amount']) : (int) round($balance);
            $balInt    = (int) round($balance);
            if (abs($amount - $scheduled) <= 1) return $scheduled;
            if (abs($amount - $balInt) <= 1)    return $balInt;
            return 'Amount must equal the next scheduled instalment of ' . self::inr($scheduled) . '.';
        }

        // 90-Day / EMI: the instalment the schedule shows as next (what is left of it, if part has arrived); the
        // last one is the whole balance.
        $next = $pending['next_instalment'] ?? null;
        if ($next) {
            $left      = count(array_filter($pending['schedule'] ?? [], static fn ($s) => ($s['status'] ?? '') === 'due'));
            $scheduled = $left === 1 ? $payable : (int) round((float) $next['amount']);
            if (abs($amount - $scheduled) > 1) {
                return 'Amount must equal the scheduled instalment of ' . self::inr($scheduled) . '.';
            }

            return $scheduled;
        }
        // no schedule given: split the balance over the instalments not yet paid
        $rows = $pending['rows'] ?? [];
        $topupCount = max(0, count($rows) - 1);
        if ($plan === '90day') {
            $remaining = max(1, 2 - $topupCount);
        } elseif ($plan === 'emi') {
            $remaining = max(1, 12 - $topupCount);
        } else {
            $remaining = 1;
        }
        $scheduled = (int) round($balance / $remaining);

        // Allow ±1 tolerance for paise-rounding
        if (abs($amount - $scheduled) > 1) {
            return 'Amount must equal the scheduled instalment of ' . self::inr($scheduled) . '.';
        }
        return $scheduled;
    }

    private static function inr(float $amount): string
    {
        $n         = (string) (int) round(abs($amount));
        $sign      = $amount < 0 ? '-' : '';
        $lastThree = substr($n, -3);
        $rest      = substr($n, 0, -3);

        if ($rest === '') {
            return $sign . '₹' . $lastThree;
        }

        // Everything above the final three digits groups in twos.
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);

        return $sign . '₹' . $rest . ',' . $lastThree;
    }

    private function refused(string $message): array
    {
        return ['ok' => false, 'result' => 'refused', 'message' => $message];
    }

    private function duplicate(): array
    {
        return ['ok' => true, 'result' => 'duplicate',
            'message' => 'This instalment has already been submitted. Accounts will verify it shortly — you have not paid twice.'];
    }
}
