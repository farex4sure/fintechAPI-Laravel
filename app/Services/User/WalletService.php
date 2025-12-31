<?php

namespace App\Services\User;

use App\Models\User;
use App\Models\Wallet;

class WalletService
{
    public function getBalance(User $user): float
    {
        $wallet = $user->wallet;
        
        if (!$wallet) {
            return 0.0;
        }

        return $wallet->getBalance();
    }

    public function updateBalance(Wallet $wallet, float $amount): bool
    {
        $wallet->balance = $amount;
        return $wallet->save();
    }

    public function canProcessTransaction(User $user, float $amount, float $fee = 0): bool
    {
        $wallet = $user->wallet;
        
        if (!$wallet) {
            return false;
        }

        $totalAmount = $amount + $fee;
        return $wallet->canDebit($totalAmount);
    }
}

