<?php

namespace Database\Seeders;

use App\Models\Fee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fees = [
            [
                'transaction_type' => 'transfer',
                'fee_type' => 'percentage',
                'amount' => 0.5, // 0.5%
                'min_fee' => 0.10,
                'max_fee' => 10.00,
                'is_active' => true,
            ],
            [
                'transaction_type' => 'deposit',
                'fee_type' => 'fixed',
                'amount' => 0.00,
                'min_fee' => null,
                'max_fee' => null,
                'is_active' => true,
            ],
            [
                'transaction_type' => 'withdrawal',
                'fee_type' => 'percentage',
                'amount' => 1.0, // 1%
                'min_fee' => 0.50,
                'max_fee' => 25.00,
                'is_active' => true,
            ],
            [
                'transaction_type' => 'payment',
                'fee_type' => 'percentage',
                'amount' => 2.5, // 2.5%
                'min_fee' => 0.25,
                'max_fee' => 50.00,
                'is_active' => true,
            ],
        ];

        foreach ($fees as $fee) {
            Fee::updateOrCreate(
                ['transaction_type' => $fee['transaction_type']],
                $fee
            );
        }
    }
}
