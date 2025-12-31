<?php

namespace App\Services\Admin;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionService
{
    public function getAllTransactions(array $filters = []): LengthAwarePaginator
    {
        $query = Transaction::with(['wallet.user'])->latest();

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->whereHas('wallet', function ($q) use ($filters) {
                $q->where('user_id', $filters['user_id']);
            });
        }

        if (isset($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getTransactionById(string $id): Transaction
    {
        return Transaction::with(['wallet.user', 'relatedTransaction'])->findOrFail($id);
    }

    public function getUserTransactions(User $user, array $filters = []): LengthAwarePaginator
    {
        $wallet = $user->wallet;
        
        if (!$wallet) {
            return new LengthAwarePaginator([], 0, 15);
        }

        $query = $wallet->transactions()->with('relatedTransaction')->latest();

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }
}

