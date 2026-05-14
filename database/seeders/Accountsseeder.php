<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account; // Ensure you have an Account model
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('accounts')->insert([
            [
                'user_id' => 1, 
                'account_number' => '0000000010',
                'type' => 'checking',
                'balance' => 4447.00,
                'apy' => 0.00,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'account_number' => '0000000009',
                'type' => 'savings',
                'balance' => 4456.00,
                'apy' => 4.50,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}