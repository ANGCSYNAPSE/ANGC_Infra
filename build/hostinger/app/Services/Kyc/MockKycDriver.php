<?php

namespace App\Services\Kyc;

/**
 * MockKycDriver — a deterministic, no-network KYC driver for staging/testing.
 * Lets the whole KYC flow be exercised (happy path AND failure paths) without a
 * live provider or per-call cost. Swap for a real driver in production.
 *
 * TEST TRIGGERS (so QA can force each branch):
 *   PAN      : ends in 'Z'  -> INVALID (fail). ends in 'X' -> valid but NAME MISMATCH.
 *              otherwise valid, returns the expected name (match passes).
 *   Aadhaar  : '000000000000' -> initiate fails. Valid OTP is '123456'; any other OTP fails.
 *   Bank     : account '0000000000' -> fail. account starting '1111' -> valid but NAME MISMATCH.
 *              otherwise valid, returns the expected name.
 *   GST      : starts '00' -> fail. otherwise valid.
 *
 * The valid Aadhaar OTP and these rules are intentional and documented so the
 * mock is predictable; the real driver ignores all of this.
 */
class MockKycDriver implements KycDriverInterface
{
    public function name(): string
    {
        return 'mock';
    }

    public function verifyPan(string $pan, string $expectedName): array
    {
        $pan = strtoupper(trim($pan));
        if (substr($pan, -1) === 'Z') {
            return $this->fail('PAN could not be verified (invalid or not found).', ['pan' => $pan]);
        }
        $name = (substr($pan, -1) === 'X') ? 'DIFFERENT REGISTERED NAME' : $expectedName;
        return [
            'success' => true,
            'message' => 'PAN verified.',
            'ref'     => 'MOCKPAN-' . substr(md5($pan), 0, 10),
            'name'    => $name,
            'raw'     => ['pan' => $pan, 'registered_name' => $name, 'provider' => 'mock'],
        ];
    }

    public function initiateAadhaarOtp(string $aadhaar): array
    {
        $aadhaar = preg_replace('/\D/', '', $aadhaar);
        if ($aadhaar === '000000000000' || strlen($aadhaar) !== 12) {
            return $this->fail('Could not send OTP — Aadhaar invalid or not linked to a mobile.', ['aadhaar' => $aadhaar]);
        }
        return [
            'success' => true,
            'message' => 'OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)',
            'ref'     => 'MOCKAADHAAR-' . substr(md5($aadhaar . microtime(false)), 0, 12),
            'raw'     => ['aadhaar_last4' => substr($aadhaar, -4), 'provider' => 'mock'],
        ];
    }

    public function verifyAadhaarOtp(string $ref, string $otp): array
    {
        if (trim($otp) !== '123456') {
            return $this->fail('Incorrect OTP. Please try again. (Mock OTP is 123456)', ['ref' => $ref]);
        }
        // A plausible eKYC payload the app will auto-fill + lock.
        return [
            'success' => true,
            'message' => 'Aadhaar verified.',
            'ref'     => $ref,
            'name'    => 'VERIFIED AADHAAR NAME',
            'dob'     => '1990-01-01',
            'gender'  => 'M',
            'address' => 'S/O Test, 12 Demo Street, Test Colony',
            'city'    => 'Gurgaon',
            'state'   => 'HR',
            'pincode' => '122001',
            'raw'     => ['ref' => $ref, 'provider' => 'mock', 'care_of' => 'S/O Test'],
        ];
    }

    public function verifyBankAccount(string $accountNo, string $ifsc, string $expectedName): array
    {
        $accountNo = trim($accountNo);
        if ($accountNo === '0000000000') {
            return $this->fail('Bank account could not be verified (penny-drop failed).', ['account' => $accountNo]);
        }
        $holder = (strpos($accountNo, '1111') === 0) ? 'DIFFERENT ACCOUNT HOLDER' : $expectedName;
        return [
            'success'     => true,
            'message'     => 'Bank account verified.',
            'ref'         => 'MOCKBANK-' . substr(md5($accountNo . $ifsc), 0, 10),
            'holder_name' => $holder,
            'raw'         => ['account_last4' => substr($accountNo, -4), 'ifsc' => $ifsc, 'holder' => $holder, 'provider' => 'mock'],
        ];
    }

    public function verifyGst(string $gstin, string $expectedName): array
    {
        $gstin = strtoupper(trim($gstin));
        if (strpos($gstin, '00') === 0 || strlen($gstin) !== 15) {
            return $this->fail('GSTIN could not be verified.', ['gstin' => $gstin]);
        }
        return [
            'success'    => true,
            'message'    => 'GSTIN verified.',
            'ref'        => 'MOCKGST-' . substr(md5($gstin), 0, 10),
            'legal_name' => $expectedName ?: 'VERIFIED COMPANY PVT LTD',
            'address'    => '12 Demo Street, Test Colony, Gurgaon, HR 122001',
            'raw'        => ['gstin' => $gstin, 'provider' => 'mock'],
        ];
    }

    private function fail(string $message, array $raw = []): array
    {
        return ['success' => false, 'message' => $message, 'ref' => null, 'raw' => $raw + ['provider' => 'mock', 'status' => 'failed']];
    }
}
