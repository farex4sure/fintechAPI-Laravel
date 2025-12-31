<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'currency',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function canDebit(float $amount): bool
    {
        return $this->status === 'active' && $this->balance >= $amount;
    }

    public function debit(float $amount): bool
    {
        if (!$this->canDebit($amount)) {
            return false;
        }

        $this->balance -= $amount;
        return $this->save();
    }

    public function credit(float $amount): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $this->balance += $amount;
        return $this->save();
    }

    public function getBalance(): float
    {
        return (float) $this->balance;
    }
}
