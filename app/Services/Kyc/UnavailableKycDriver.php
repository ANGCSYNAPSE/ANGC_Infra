<?php

namespace App\Services\Kyc;

/** Used in production while no real KYC provider is coded: every check is refused. */
class UnavailableKycDriver implements KycDriverInterface
{
    private function refuse(): array
    {
        return ['success' => false, 'message' => 'Online verification is not available yet. Please contact support.', 'ref' => null, 'raw' => []];
    }

    public function verifyPan(string $pan, string $expectedName): array
    {
        return $this->refuse();
    }

    public function initiateAadhaarOtp(string $aadhaar): array
    {
        return $this->refuse();
    }

    public function verifyAadhaarOtp(string $ref, string $otp): array
    {
        return $this->refuse();
    }

    public function verifyBankAccount(string $accountNo, string $ifsc, string $expectedName): array
    {
        return $this->refuse();
    }

    public function verifyGst(string $gstin, string $expectedName): array
    {
        return $this->refuse();
    }

    public function name(): string
    {
        return 'unavailable';
    }
}
