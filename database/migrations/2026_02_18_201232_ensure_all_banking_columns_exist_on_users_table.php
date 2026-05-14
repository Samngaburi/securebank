<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        if (!Schema::hasColumn('users', 'account_number')) {
            $table->string('account_number')->unique()->nullable()->after('password');
        }
        if (!Schema::hasColumn('users', 'national_id_path')) {
            $table->string('national_id_path')->nullable()->after('account_number');
        }
        if (!Schema::hasColumn('users', 'dob')) {
            $table->date('dob')->nullable()->after('national_id_path');
        }
        if (!Schema::hasColumn('users', 'balance')) {
            $table->decimal('balance', 15, 2)->default(0.00)->after('dob');
        }
        if (!Schema::hasColumn('users', 'transaction_pin')) {
            $table->string('transaction_pin')->nullable()->after('password');
        }
        if (!Schema::hasColumn('users', 'is_linked')) {
            $table->boolean('is_linked')->default(false)->after('balance');
        }
        if (!Schema::hasColumn('users', 'is_admin')) {
            $table->boolean('is_admin')->default(false)->after('is_linked');
        }
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['account_number', 'national_id_path', 'dob', 'balance', 'transaction_pin', 'is_linked', 'is_admin']);
    });
}
};
