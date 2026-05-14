<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Wipe the table completely to remove any 'stuck' or corrupt records
        DB::table('admins')->truncate();

        // 2. Insert fresh data directly into the table
        // We use DB::table to ensure we are hitting the exact table pgAdmin sees
        DB::table('admins')->insert([
            'name' => 'Super Admin',
            'email' => 'administrator@bank.com',
            
            'password' => Hash::make('AdminPass123!'), // Manually hashing here for DB facade
            'role' => 'manager',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Admin table has been wiped and reset!');
    }
}