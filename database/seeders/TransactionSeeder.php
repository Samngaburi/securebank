<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('transactions')->insert([
            [
                'user_id' => 1, // Ensure this ID exists in your users table
                'type' => 'deposit',
                'amount' => 5000.00,
                'description' => 'Initial deposit',
                'target_bank' => null,
                'target_account' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'type' => 'withdrawal',
                'amount' => 200.00,
                'description' => 'ATM Withdrawal',
                'target_bank' => null,
                'target_account' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'type' => 'transfer',
                'amount' => 1500.00,
                'description' => 'Rent payment',
                'target_bank' => 'Equity Bank', // Example bank name
                'target_account' => '987654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}