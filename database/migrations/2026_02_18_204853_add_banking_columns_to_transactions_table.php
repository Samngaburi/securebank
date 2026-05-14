<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Check each column before adding to avoid PGSQL errors
            if (!Schema::hasColumn('transactions', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('id');
            }
            if (!Schema::hasColumn('transactions', 'type')) {
                $table->string('type')->after('user_id'); // deposit, withdrawal
            }
            if (!Schema::hasColumn('transactions', 'amount')) {
                $table->decimal('amount', 15, 2)->after('type');
            }
            if (!Schema::hasColumn('transactions', 'description')) {
                $table->string('description')->nullable()->after('amount');
            }
            if (!Schema::hasColumn('transactions', 'target_bank')) {
                $table->string('target_bank')->nullable()->after('description');
            }
            if (!Schema::hasColumn('transactions', 'target_account')) {
                $table->string('target_account')->nullable()->after('target_bank');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'type', 'amount', 'description', 'target_bank', 'target_account']);
        });
    }
};