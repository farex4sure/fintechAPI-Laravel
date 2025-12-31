<?php

namespace App\Services\User;

use App\Models\KycVerification;
use App\Models\Profile;
use App\Models\User;

class KycService
{
    public function getVerificationStatus(User $user): array
    {
        $profile = $user->profile;
        
        return [
            'kyc_status' => $profile?->kyc_status ?? 'pending',
            'kyc_level' => $profile?->kyc_level ?? 1,
            'verifications' => $user->kycVerifications()->latest()->get(),
        ];
    }

    public function submitVerification(User $user, string $documentType, string $documentNumber, ?string $documentPath = null): KycVerification
    {
        $verification = KycVerification::create([
            'user_id' => $user->id,
            'document_type' => $documentType,
            'document_number' => $documentNumber,
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        return $verification;
    }

    public function updateKycLevel(User $user, int $level, string $status = 'verified'): bool
    {
        $profile = $user->profile;
        
        if (!$profile) {
            $profile = Profile::create([
                'user_id' => $user->id,
                'kyc_status' => $status,
                'kyc_level' => $level,
            ]);
        } else {
            $profile->update([
                'kyc_status' => $status,
                'kyc_level' => $level,
            ]);
        }

        return true;
    }
}

