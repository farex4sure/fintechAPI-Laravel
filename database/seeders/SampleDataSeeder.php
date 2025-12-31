<?php

namespace Database\Seeders;

use App\Models\KycVerification;
use App\Models\Profile;
use App\Models\Transaction;
use App\Models\TransactionLimit;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample users with profiles and wallets
        $users = [];

        // User 1 - John Doe
        $user1 = User::firstOrCreate(
            ['email' => 'john.doe@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password'),
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $user1->id],
            [
                'phone' => '+2348012345678',
                'date_of_birth' => '1990-05-15',
                'address' => '123 Main Street',
                'city' => 'Lagos',
                'state' => 'Lagos',
                'country' => 'Nigeria',
                'postal_code' => '100001',
                'kyc_status' => 'verified',
                'kyc_level' => 2,
                'preferences' => [
                    'notifications' => true,
                    'currency' => 'NGN',
                ],
            ]
        );

        $wallet1 = Wallet::firstOrCreate(
            ['user_id' => $user1->id],
            [
                'balance' => 50000.00,
                'currency' => 'NGN',
                'status' => 'active',
            ]
        );

        $users[] = ['user' => $user1, 'wallet' => $wallet1];

        // User 2 - Jane Smith
        $user2 = User::firstOrCreate(
            ['email' => 'jane.smith@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => bcrypt('password'),
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $user2->id],
            [
                'phone' => '+2348023456789',
                'date_of_birth' => '1988-08-22',
                'address' => '456 Oak Avenue',
                'city' => 'Abuja',
                'state' => 'FCT',
                'country' => 'Nigeria',
                'postal_code' => '900001',
                'kyc_status' => 'verified',
                'kyc_level' => 3,
                'preferences' => [
                    'notifications' => true,
                    'currency' => 'NGN',
                ],
            ]
        );

        $wallet2 = Wallet::firstOrCreate(
            ['user_id' => $user2->id],
            [
                'balance' => 75000.00,
                'currency' => 'NGN',
                'status' => 'active',
            ]
        );

        $users[] = ['user' => $user2, 'wallet' => $wallet2];

        // User 3 - Mike Johnson
        $user3 = User::firstOrCreate(
            ['email' => 'mike.johnson@example.com'],
            [
                'name' => 'Mike Johnson',
                'password' => bcrypt('password'),
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $user3->id],
            [
                'phone' => '+2348034567890',
                'date_of_birth' => '1992-12-10',
                'address' => '789 Pine Road',
                'city' => 'Port Harcourt',
                'state' => 'Rivers',
                'country' => 'Nigeria',
                'postal_code' => '500001',
                'kyc_status' => 'pending',
                'kyc_level' => 1,
                'preferences' => [
                    'notifications' => false,
                    'currency' => 'NGN',
                ],
            ]
        );

        $wallet3 = Wallet::firstOrCreate(
            ['user_id' => $user3->id],
            [
                'balance' => 25000.00,
                'currency' => 'NGN',
                'status' => 'active',
            ]
        );

        $users[] = ['user' => $user3, 'wallet' => $wallet3];

        // User 4 - Sarah Williams
        $user4 = User::firstOrCreate(
            ['email' => 'sarah.williams@example.com'],
            [
                'name' => 'Sarah Williams',
                'password' => bcrypt('password'),
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $user4->id],
            [
                'phone' => '+2348045678901',
                'date_of_birth' => '1995-03-18',
                'address' => '321 Elm Street',
                'city' => 'Ibadan',
                'state' => 'Oyo',
                'country' => 'Nigeria',
                'postal_code' => '200001',
                'kyc_status' => 'verified',
                'kyc_level' => 2,
                'preferences' => [
                    'notifications' => true,
                    'currency' => 'NGN',
                ],
            ]
        );

        $wallet4 = Wallet::firstOrCreate(
            ['user_id' => $user4->id],
            [
                'balance' => 100000.00,
                'currency' => 'NGN',
                'status' => 'active',
            ]
        );

        $users[] = ['user' => $user4, 'wallet' => $wallet4];

        // Create transaction limits for all users
        foreach ($users as $userData) {
            $user = $userData['user'];
            
            TransactionLimit::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'all',
                ],
                [
                    'max_amount' => 10000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ]
            );

            TransactionLimit::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'limit_type' => 'monthly',
                    'transaction_type' => 'all',
                ],
                [
                    'max_amount' => 100000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addMonth()->startOfMonth(),
                ]
            );

            TransactionLimit::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'transfer',
                ],
                [
                    'max_amount' => 5000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ]
            );

            TransactionLimit::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'limit_type' => 'daily',
                    'transaction_type' => 'withdrawal',
                ],
                [
                    'max_amount' => 2000.00,
                    'current_usage' => 0,
                    'reset_at' => now()->addDay()->startOfDay(),
                ]
            );
        }

        // Create sample transactions
        $this->createSampleTransactions($users);

        // Create sample KYC verifications
        $this->createSampleKycVerifications($users);
    }

    protected function createSampleTransactions(array $users): void
    {
        // Transaction 1: Deposit for User 1
        $reference1 = 'DEP-' . strtoupper(Str::random(12));
        Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[0]['wallet']->id,
            'type' => 'deposit',
            'amount' => 50000.00,
            'fee' => 0.00,
            'status' => 'completed',
            'reference' => $reference1,
            'description' => 'Initial deposit',
            'metadata' => ['source' => 'bank_transfer'],
            'created_at' => now()->subDays(5),
        ]);

        // Transaction 2: Transfer from User 1 to User 2
        $reference2 = 'TXN-' . strtoupper(Str::random(12));
        $amount2 = 5000.00;
        $fee2 = 25.00; // 0.5% of 5000

        $transaction2a = Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[0]['wallet']->id,
            'type' => 'transfer',
            'amount' => -$amount2,
            'fee' => $fee2,
            'status' => 'completed',
            'reference' => $reference2,
            'description' => 'Transfer to Jane Smith',
            'metadata' => [
                'recipient_id' => $users[1]['user']->id,
                'recipient_name' => $users[1]['user']->name,
            ],
            'created_at' => now()->subDays(3),
        ]);

        $transaction2b = Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[1]['wallet']->id,
            'type' => 'transfer',
            'amount' => $amount2,
            'fee' => 0.00,
            'status' => 'completed',
            'reference' => $reference2 . '-R',
            'description' => 'Transfer from John Doe',
            'metadata' => [
                'sender_id' => $users[0]['user']->id,
                'sender_name' => $users[0]['user']->name,
            ],
            'related_transaction_id' => $transaction2a->id,
            'created_at' => now()->subDays(3),
        ]);

        $transaction2a->update(['related_transaction_id' => $transaction2b->id]);

        // Update wallet balances
        $users[0]['wallet']->debit($amount2 + $fee2);
        $users[1]['wallet']->credit($amount2);

        // Transaction 3: Payment from User 2
        $reference3 = 'PAY-' . strtoupper(Str::random(12));
        $amount3 = 10000.00;
        $fee3 = 250.00; // 2.5% of 10000

        Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[1]['wallet']->id,
            'type' => 'payment',
            'amount' => -$amount3,
            'fee' => $fee3,
            'status' => 'completed',
            'reference' => $reference3,
            'description' => 'Payment to Online Store',
            'metadata' => ['merchant' => 'Online Store', 'order_id' => 'ORD-12345'],
            'created_at' => now()->subDays(2),
        ]);

        $users[1]['wallet']->debit($amount3 + $fee3);

        // Transaction 4: Deposit for User 3
        $reference4 = 'DEP-' . strtoupper(Str::random(12));
        Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[2]['wallet']->id,
            'type' => 'deposit',
            'amount' => 25000.00,
            'fee' => 0.00,
            'status' => 'completed',
            'reference' => $reference4,
            'description' => 'Mobile money deposit',
            'metadata' => ['source' => 'mobile_money'],
            'created_at' => now()->subDays(4),
        ]);

        // Transaction 5: Transfer from User 4 to User 3
        $reference5 = 'TXN-' . strtoupper(Str::random(12));
        $amount5 = 15000.00;
        $fee5 = 75.00; // 0.5% of 15000

        $transaction5a = Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[3]['wallet']->id,
            'type' => 'transfer',
            'amount' => -$amount5,
            'fee' => $fee5,
            'status' => 'completed',
            'reference' => $reference5,
            'description' => 'Transfer to Mike Johnson',
            'metadata' => [
                'recipient_id' => $users[2]['user']->id,
                'recipient_name' => $users[2]['user']->name,
            ],
            'created_at' => now()->subDay(),
        ]);

        $transaction5b = Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[2]['wallet']->id,
            'type' => 'transfer',
            'amount' => $amount5,
            'fee' => 0.00,
            'status' => 'completed',
            'reference' => $reference5 . '-R',
            'description' => 'Transfer from Sarah Williams',
            'metadata' => [
                'sender_id' => $users[3]['user']->id,
                'sender_name' => $users[3]['user']->name,
            ],
            'related_transaction_id' => $transaction5a->id,
            'created_at' => now()->subDay(),
        ]);

        $transaction5a->update(['related_transaction_id' => $transaction5b->id]);

        // Update wallet balances
        $users[3]['wallet']->debit($amount5 + $fee5);
        $users[2]['wallet']->credit($amount5);

        // Transaction 6: Withdrawal for User 1
        $reference6 = 'WDL-' . strtoupper(Str::random(12));
        $amount6 = 10000.00;
        $fee6 = 100.00; // 1% of 10000

        Transaction::create([
            'id' => Str::uuid(),
            'wallet_id' => $users[0]['wallet']->id,
            'type' => 'withdrawal',
            'amount' => -$amount6,
            'fee' => $fee6,
            'status' => 'completed',
            'reference' => $reference6,
            'description' => 'Bank withdrawal',
            'metadata' => ['bank_account' => '****1234'],
            'created_at' => now()->subHours(12),
        ]);

        $users[0]['wallet']->debit($amount6 + $fee6);
    }

    protected function createSampleKycVerifications(array $users): void
    {
        // KYC for User 1 (verified)
        KycVerification::create([
            'user_id' => $users[0]['user']->id,
            'document_type' => 'id_card',
            'document_number' => 'NGN123456789',
            'document_path' => 'kyc-documents/john-doe-id.pdf',
            'status' => 'approved',
            'verified_at' => now()->subDays(10),
            'verified_by' => null,
        ]);

        // KYC for User 2 (verified)
        KycVerification::create([
            'user_id' => $users[1]['user']->id,
            'document_type' => 'passport',
            'document_number' => 'A12345678',
            'document_path' => 'kyc-documents/jane-smith-passport.pdf',
            'status' => 'approved',
            'verified_at' => now()->subDays(8),
            'verified_by' => null,
        ]);

        // KYC for User 3 (pending)
        KycVerification::create([
            'user_id' => $users[2]['user']->id,
            'document_type' => 'driver_license',
            'document_number' => 'DL987654321',
            'document_path' => 'kyc-documents/mike-johnson-license.pdf',
            'status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
        ]);

        // KYC for User 4 (verified)
        KycVerification::create([
            'user_id' => $users[3]['user']->id,
            'document_type' => 'id_card',
            'document_number' => 'NGN987654321',
            'document_path' => 'kyc-documents/sarah-williams-id.pdf',
            'status' => 'approved',
            'verified_at' => now()->subDays(5),
            'verified_by' => null,
        ]);
    }
}
