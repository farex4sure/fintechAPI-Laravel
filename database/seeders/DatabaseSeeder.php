<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed fees first
        $this->call(FeeSeeder::class);

        // Create test user (only if it doesn't exist)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Seed transaction limits (after users are created)
        $this->call(TransactionLimitSeeder::class);

        // Seed sample data (users, transactions, KYC)
        $this->call(SampleDataSeeder::class);
    }
}
