<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class CalculateSavingsInterest extends Command
{
    // The name used to run the command manually
    protected $signature = 'savings:calculate-interest';

    protected $description = 'Calculates and deposits monthly APY interest for savings accounts';

    public function handle()
    {
        // 1. Fetch only active savings accounts with a balance
        $accounts = Account::where('type', 'savings')
                            ->where('status', 'active')
                            ->where('balance', '>', 0)
                            ->get();

        $this->info("Processing interest for {$accounts->count()} accounts...");

        foreach ($accounts as $account) {
            DB::transaction(function () use ($account) {
                // 2. Formula: (Balance * (APY / 100)) / 12 months
                $monthlyApy = $account->apy / 100 / 12;
                $interestAmount = $account->balance * $monthlyApy;

                if ($interestAmount > 0) {
                    // 3. Update account balance
                    $account->increment('balance', $interestAmount);

                    // 4. Record the transaction for the user's ledger
                    Transaction::create([
                        'user_id' => $account->user_id,
                        'account_id' => $account->id, // Linked to the specific account
                        'type' => 'interest',
                        'amount' => $interestAmount,
                        'description' => "Monthly Interest Credit (" . $account->apy . "% APY)",
                        'status' => 'completed'
                    ]);
                }
            });
        }

        $this->info('Interest calculation completed successfully.');
    }
}