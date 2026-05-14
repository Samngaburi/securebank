<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Str;

class SavingsController extends Controller
{
    // 1. History / Statement Page
    public function history()
    {
        $user = Auth::user();
        $account = $user->accounts()->where('type', 'savings')->firstOrFail();
        
        // Fetch all transactions for this savings account
        $transactions = Transaction::where('account_id', $account->id)
            ->latest()
            ->get();

        return view('user.savings.history', compact('account', 'transactions'));
    }

    // 2. Deposit Form
    public function deposit()
    {
        $account = Auth::user()->accounts()->where('type', 'savings')->firstOrFail();
        return view('user.savings.deposit', compact('account'));
    }

    public function handleDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'source_bank' => 'required|string'
        ]);

        $account = Auth::user()->accounts()->where('type', 'savings')->firstOrFail();

        DB::transaction(function () use ($account, $request) {
            $account->increment('balance', $request->amount);

            Transaction::create([
                'user_id' => Auth::id(),
                'account_id' => $account->id,
                'type' => 'deposit',
                'amount' => $request->amount,
                'running_balance' => $account->balance,
                'description' => "Savings Deposit from {$request->source_bank}",
                'transaction_number' => 'SAV-DEP-' . strtoupper(Str::random(10)),
                'status' => 'completed'
            ]);
        });

        return redirect()->route('user.savings.history')->with('success', 'Deposit processed successfully.');
    }

    // 3. Withdraw Form
    public function withdraw()
    {
        $account = Auth::user()->accounts()->where('type', 'savings')->firstOrFail();
        $usage = $account->getMonthlyWithdrawalCount();
        return view('user.savings.withdraw', compact('account', 'usage'));
    }

    public function handleWithdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'target_bank' => 'required|string',
            'target_account' => 'required|string',
        ]);

        $account = Auth::user()->accounts()->where('type', 'savings')->firstOrFail();
        
        // Apply 3-limit rule
        $usage = $account->getMonthlyWithdrawalCount();
        $fee = ($usage >= 3) ? 20.00 : 0;
        $totalDeduction = $request->amount + $fee;

        if ($totalDeduction > $account->balance) {
            return back()->with('error', "Insufficient funds. Required: $" . number_format($totalDeduction, 2) . " (Includes fees)");
        }

        DB::transaction(function () use ($account, $request, $fee, $totalDeduction) {
            $account->decrement('balance', $totalDeduction);

            // Record Main Withdrawal
            Transaction::create([
                'user_id' => Auth::id(),
                'account_id' => $account->id,
                'type' => 'withdrawal',
                'amount' => $request->amount,
                'running_balance' => $account->balance + $fee,
                'description' => "Savings Withdrawal to {$request->target_bank}",
                'transaction_number' => 'SAV-WTH-' . strtoupper(Str::random(10)),
                'status' => 'completed'
            ]);

            // Record Fee if applicable
            if ($fee > 0) {
                Transaction::create([
                    'user_id' => Auth::id(),
                    'account_id' => $account->id,
                    'type' => 'withdrawal',
                    'amount' => $fee,
                    'running_balance' => $account->balance,
                    'description' => "Excess Withdrawal Fee (Limit Exceeded)",
                    'transaction_number' => 'FEE-' . strtoupper(Str::random(10)),
                    'status' => 'completed'
                ]);
            }
        });

        return redirect()->route('user.savings.history')->with('success', 'Withdrawal processed.');
    }
}