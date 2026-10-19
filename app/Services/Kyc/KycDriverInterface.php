<?php

namespace App\Services\Kyc;

/**
 * Contract every KYC provider driver must satisfy. The app talks only to this
 * interface, so switching from the staging MockKycDriver to a real provider
 * (Surepass / Cashfree / Signzy / …) is a driver swap + env change, no app
 * changes.
 *
 * Every method returns a normalised array:
 *   [
 *     'success' => bool,
 *     'message' => string,     // human-readable outcome
 *     'ref'     => ?string,    // provider reference / txn id
 *     'raw'     => array,      // provider raw response (audited)
 *     …check-specific fields (name, dob, address, holder_name, …)
 *   ]
 */
interface KycDriverInterface
{
    /** Verify a PAN. Returns the name registered against it in `name`. */
    public function verifyPan(string $pan, string $expectedName): array;

    /** Start Aadhaar OTP eKYC — sends OTP to the Aadhaar-linked mobile. `ref` is the txn to pass to verifyAadhaarOtp(). */
    public function initiateAadhaarOtp(string $aadhaar): array;

    /** Complete Aadhaar OTP eKYC. On success returns name/dob/gender/address/pincode/city/state. */
    public function verifyAadhaarOtp(string $ref, string $otp): array;

    /** Penny-drop bank verification. Returns the account `holder_name`. */
    public function verifyBankAccount(string $accountNo, string $ifsc, string $expectedName): array;

    /** GST verification (company entities). Returns `legal_name` and `address`. */
    public function verifyGst(string $gstin, string $expectedName): array;

    /** Short driver name for the audit trail (e.g. 'mock', 'surepass'). */
    public function name(): string;
}
