<?php

namespace App\Services\Admin;

use App\Models\KycVerification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class KycService
{
    public function getAllVerifications(array $filters = []): LengthAwarePaginator
    {
        $query = KycVerification::with(['user', 'verifier'])->latest();

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getVerificationById(int $id): KycVerification
    {
        return KycVerification::with(['user', 'verifier'])->findOrFail($id);
    }

    public function approveVerification(KycVerification $verification, User $admin): bool
    {
        $verification->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        // Update user's KYC level and status
        $user = $verification->user;
        $profile = $user->profile;
        
        if ($profile) {
            $profile->update([
                'kyc_status' => 'verified',
                'kyc_level' => min($profile->kyc_level + 1, 3),
            ]);
        }

        return true;
    }

    public function rejectVerification(KycVerification $verification, User $admin, string $reason): bool
    {
        $verification->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        return true;
    }
}

