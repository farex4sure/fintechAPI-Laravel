<?php

namespace Database\Seeders;

use App\Models\TransactionLimit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionLimitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default limits for all users
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            $limits = [
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'all',
                    'max_amount' => 10000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ],
                [
                    'user_id' => $user->id,
                    'limit_type' => 'monthly',
                    'transaction_type' => 'all',
                    'max_amount' => 100000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addMonth()->startOfMonth(),
                ],
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'transfer',
                    'max_amount' => 5000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ],
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'withdrawal',
                    'max_amount' => 2000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ],
            ];

            foreach ($limits as $limit) {
                TransactionLimit::updateOrCreate(
                    [
                        'user_id' => $limit['user_id'],
                        'limit_type' => $limit['limit_type'],
                        'transaction_type' => $limit['transaction_type'],
                    ],
                    $limit
                );
            }
        }
    }
}
