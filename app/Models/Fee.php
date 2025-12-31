<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = [
        'transaction_type',
        'fee_type',
        'amount',
        'min_fee',
        'max_fee',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'min_fee' => 'decimal:2',
            'max_fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public static function calculate(string $transactionType, float $amount): float
    {
        $fee = self::where('transaction_type', $transactionType)
            ->where('is_active', true)
            ->first();

        if (!$fee) {
            return 0;
        }

        $calculatedFee = 0;

        if ($fee->fee_type === 'fixed') {
            $calculatedFee = $fee->amount;
        } else {
            // percentage
            $calculatedFee = ($amount * $fee->amount) / 100;
        }

        // Apply min/max constraints
        if ($fee->min_fee && $calculatedFee < $fee->min_fee) {
            $calculatedFee = $fee->min_fee;
        }

        if ($fee->max_fee && $calculatedFee > $fee->max_fee) {
            $calculatedFee = $fee->max_fee;
        }

        return round($calculatedFee, 2);
    }
}
