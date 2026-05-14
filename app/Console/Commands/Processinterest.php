<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UpdateSavingsInterest extends Command
{
    protected $signature = 'savings:update-interest';
    protected $description = 'Calculates and adds monthly APY interest to all savings accounts';

    public function handle()
    {
        // Get all savings accounts with a balance > 0
        $accounts = Account::where('type', 'savings')->where('balance', '>', 0)->get();

        foreach ($accounts as $account) {
            DB::transaction(function () use ($account) {
                // Lock the row to prevent balance changes during calculation
                $lockedAccount = Account::where('id', $account->id)->lockForUpdate()->first();

                // Calculate Monthly Interest: (Balance * (APY / 100)) / 12 months
                $interestAmount = ($lockedAccount->balance * ($lockedAccount->apy / 100)) / 12;

                if ($interestAmount > 0) {
                    $ref = 'INT-' . strtoupper(Str::random(8));

                    // 1. Record the Interest Transaction
                    Transaction::create([
                        'user_id' => $lockedAccount->user_id,
                        'account_id' => $lockedAccount->id,
                        'type' => 'interest',
                        'amount' => $interestAmount,
                        'status' => 'completed',
                        'reference' => $ref,
                        'description' => "Monthly Interest Earned (" . $lockedAccount->apy . "% APY)"
                    ]);

                    // 2. Increment the balance
                    $lockedAccount->increment('balance', $interestAmount);
                }
            });
        }

        $this->info('Monthly interest has been successfully applied to savings accounts.');
    }
}