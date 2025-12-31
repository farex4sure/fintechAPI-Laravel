<?php

namespace App\Services\User;

use App\Models\Fee;
use App\Models\Transaction;
use App\Models\TransactionLimit;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    public function processTransfer(User $sender, User $receiver, float $amount, ?string $description = null): array
    {
        return DB::transaction(function () use ($sender, $receiver, $amount, $description) {
            // Check limits
            if (!$this->checkLimits($sender, 'transfer', $amount)) {
                throw new \Exception('Transaction limit exceeded');
            }

            // Calculate fee
            $fee = Fee::calculate('transfer', $amount);
            $totalAmount = $amount + $fee;

            // Get wallets
            $senderWallet = $sender->wallet;
            $receiverWallet = $receiver->wallet;

            if (!$senderWallet || !$receiverWallet) {
                throw new \Exception('Wallet not found');
            }

            // Check if sender has sufficient balance
            if (!$senderWallet->canDebit($totalAmount)) {
                throw new \Exception('Insufficient balance');
            }

            // Generate reference
            $reference = 'TXN-' . strtoupper(Str::random(12));

            // Debit sender
            $senderWallet->debit($totalAmount);

            // Credit receiver
            $receiverWallet->credit($amount);

            // Create sender transaction
            $senderTransaction = Transaction::create([
                'wallet_id' => $senderWallet->id,
                'type' => 'transfer',
                'amount' => -$amount,
                'fee' => $fee,
                'status' => 'completed',
                'reference' => $reference,
                'description' => $description ?? "Transfer to {$receiver->name}",
                'metadata' => [
                    'recipient_id' => $receiver->id,
                    'recipient_name' => $receiver->name,
                ],
            ]);

            // Create receiver transaction
            $receiverTransaction = Transaction::create([
                'wallet_id' => $receiverWallet->id,
                'type' => 'transfer',
                'amount' => $amount,
                'fee' => 0,
                'status' => 'completed',
                'reference' => $reference . '-R',
                'description' => $description ?? "Transfer from {$sender->name}",
                'metadata' => [
                    'sender_id' => $sender->id,
                    'sender_name' => $sender->name,
                ],
                'related_transaction_id' => $senderTransaction->id,
            ]);

            // Link transactions
            $senderTransaction->update(['related_transaction_id' => $receiverTransaction->id]);

            // Update limits
            $this->incrementLimitUsage($sender, 'transfer', $amount + $fee);

            return [
                'transaction' => $senderTransaction,
                'related_transaction' => $receiverTransaction,
            ];
        });
    }

    public function processDeposit(User $user, float $amount, ?string $description = null, ?array $metadata = null): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $description, $metadata) {
            // Check limits
            if (!$this->checkLimits($user, 'deposit', $amount)) {
                throw new \Exception('Transaction limit exceeded');
            }

            // Calculate fee
            $fee = Fee::calculate('deposit', $amount);
            $netAmount = $amount - $fee;

            // Get wallet
            $wallet = $user->wallet;
            if (!$wallet) {
                throw new \Exception('Wallet not found');
            }

            // Credit wallet
            $wallet->credit($netAmount);

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'amount' => $netAmount,
                'fee' => $fee,
                'status' => 'completed',
                'reference' => 'DEP-' . strtoupper(Str::random(12)),
                'description' => $description ?? 'Deposit',
                'metadata' => $metadata,
            ]);

            // Update limits
            $this->incrementLimitUsage($user, 'deposit', $amount);

            return $transaction;
        });
    }

    public function processWithdrawal(User $user, float $amount, ?string $description = null, ?array $metadata = null): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $description, $metadata) {
            // Check limits
            if (!$this->checkLimits($user, 'withdrawal', $amount)) {
                throw new \Exception('Transaction limit exceeded');
            }

            // Calculate fee
            $fee = Fee::calculate('withdrawal', $amount);
            $totalAmount = $amount + $fee;

            // Get wallet
            $wallet = $user->wallet;
            if (!$wallet) {
                throw new \Exception('Wallet not found');
            }

            // Check if user has sufficient balance
            if (!$wallet->canDebit($totalAmount)) {
                throw new \Exception('Insufficient balance');
            }

            // Debit wallet
            $wallet->debit($totalAmount);

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'withdrawal',
                'amount' => -$amount,
                'fee' => $fee,
                'status' => 'completed',
                'reference' => 'WDL-' . strtoupper(Str::random(12)),
                'description' => $description ?? 'Withdrawal',
                'metadata' => $metadata,
            ]);

            // Update limits
            $this->incrementLimitUsage($user, 'withdrawal', $amount + $fee);

            return $transaction;
        });
    }

    public function processPayment(User $user, float $amount, string $merchant, ?string $description = null, ?array $metadata = null): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $merchant, $description, $metadata) {
            // Check limits
            if (!$this->checkLimits($user, 'payment', $amount)) {
                throw new \Exception('Transaction limit exceeded');
            }

            // Calculate fee
            $fee = Fee::calculate('payment', $amount);
            $totalAmount = $amount + $fee;

            // Get wallet
            $wallet = $user->wallet;
            if (!$wallet) {
                throw new \Exception('Wallet not found');
            }

            // Check if user has sufficient balance
            if (!$wallet->canDebit($totalAmount)) {
                throw new \Exception('Insufficient balance');
            }

            // Debit wallet
            $wallet->debit($totalAmount);

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'payment',
                'amount' => -$amount,
                'fee' => $fee,
                'status' => 'completed',
                'reference' => 'PAY-' . strtoupper(Str::random(12)),
                'description' => $description ?? "Payment to {$merchant}",
                'metadata' => array_merge($metadata ?? [], ['merchant' => $merchant]),
            ]);

            // Update limits
            $this->incrementLimitUsage($user, 'payment', $amount + $fee);

            return $transaction;
        });
    }

    public function calculateFee(string $transactionType, float $amount): float
    {
        return Fee::calculate($transactionType, $amount);
    }

    public function checkLimits(User $user, string $transactionType, float $amount): bool
    {
        // Check daily limit
        $dailyLimit = $user->transactionLimits()
            ->where('limit_type', 'daily')
            ->where(function ($query) use ($transactionType) {
                $query->where('transaction_type', $transactionType)
                    ->orWhere('transaction_type', 'all');
            })
            ->first();

        if ($dailyLimit && !$dailyLimit->checkLimit($amount)) {
            return false;
        }

        // Check monthly limit
        $monthlyLimit = $user->transactionLimits()
            ->where('limit_type', 'monthly')
            ->where(function ($query) use ($transactionType) {
                $query->where('transaction_type', $transactionType)
                    ->orWhere('transaction_type', 'all');
            })
            ->first();

        if ($monthlyLimit && !$monthlyLimit->checkLimit($amount)) {
            return false;
        }

        return true;
    }

    protected function incrementLimitUsage(User $user, string $transactionType, float $amount): void
    {
        // Update daily limit
        $dailyLimit = $user->transactionLimits()
            ->where('limit_type', 'daily')
            ->where(function ($query) use ($transactionType) {
                $query->where('transaction_type', $transactionType)
                    ->orWhere('transaction_type', 'all');
            })
            ->first();

        if ($dailyLimit) {
            $dailyLimit->incrementUsage($amount);
        }

        // Update monthly limit
        $monthlyLimit = $user->transactionLimits()
            ->where('limit_type', 'monthly')
            ->where(function ($query) use ($transactionType) {
                $query->where('transaction_type', $transactionType)
                    ->orWhere('transaction_type', 'all');
            })
            ->first();

        if ($monthlyLimit) {
            $monthlyLimit->incrementUsage($amount);
        }
    }
}

