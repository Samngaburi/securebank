<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Use hasTable check to avoid "Table already exists" error in pgAdmin
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                // This links to your users table
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('type'); // 'deposit', 'withdrawal', 'transfer'
                $table->decimal('amount', 15, 2);
                $table->string('description')->nullable();
                $table->string('target_bank')->nullable();
                $table->string('target_account')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};