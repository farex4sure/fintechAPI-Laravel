<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class WalletService
{
    public function getAllWallets(array $filters = []): LengthAwarePaginator
    {
        $query = Wallet::with('user')->latest();

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['currency'])) {
            $query->where('currency', $filters['currency']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getWalletById(int $id): Wallet
    {
        return Wallet::with('user')->findOrFail($id);
    }

    public function getUserWallet(User $user): ?Wallet
    {
        return $user->wallet;
    }

    public function updateWalletBalance(Wallet $wallet, float $newBalance): bool
    {
        $wallet->balance = $newBalance;
        return $wallet->save();
    }

    public function updateWalletStatus(Wallet $wallet, string $status): bool
    {
        $wallet->status = $status;
        return $wallet->save();
    }
}

