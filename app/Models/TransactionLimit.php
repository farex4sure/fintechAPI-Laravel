<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionLimit extends Model
{
    protected $fillable = [
        'user_id',
        'limit_type',
        'transaction_type',
        'max_amount',
        'current_usage',
        'reset_at',
    ];

    protected function casts(): array
    {
        return [
            'max_amount' => 'decimal:2',
            'current_usage' => 'decimal:2',
            'reset_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checkLimit(float $amount): bool
    {
        // Reset usage if reset_at has passed
        if ($this->reset_at && $this->reset_at->isPast()) {
            $this->resetUsage();
        }

        return ($this->current_usage + $amount) <= $this->max_amount;
    }

    public function incrementUsage(float $amount): bool
    {
        $this->current_usage += $amount;
        return $this->save();
    }

    public function resetUsage(): bool
    {
        $this->current_usage = 0;
        
        // Set next reset date
        if ($this->limit_type === 'daily') {
            $this->reset_at = now()->addDay()->startOfDay();
        } else {
            $this->reset_at = now()->addMonth()->startOfMonth();
        }
        
        return $this->save();
    }
}
