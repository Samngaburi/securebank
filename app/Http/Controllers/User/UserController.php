<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\Account;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
public function index($type = null)
{
    // 1. Get the authenticated user
    $user = Auth::user();

    // 2. Get all accounts for this user to populate the switcher/sidebar
    $accounts = $user->accounts;

    // 3. Determine which account object we are looking at
    if ($type) {
        $account = $accounts->where('type', $type)->first();
    } else {
        $account = $accounts->where('type', 'checking')->first() 
                   ?? $accounts->where('type', 'savings')->first();
    }

    // 4. If no account exists, return empty state
    if (!$account) {
        return view('user.dashboard', [
            'account' => null,
            'accounts' => $accounts,
            'transactions' => collect([])
        ]);
    }

    // 5. THE SECURE FIX: Fetch transactions belonging to THIS USER and THIS ACCOUNT
    // This uses the user_id in the transactions table as the primary security wall.
    $transactions = Transaction::where('user_id', $user->id) // Security: Must belong to User
        ->where('account_id', $account->id)                // Specificity: Must belong to this Account
        ->latest()
        ->take(10)
        ->get();

    // 6. Return the data to the dashboard
    return view('user.dashboard', [
        'account' => $account,
        'accounts' => $accounts,
        'transactions' => $transactions,
    ]);
}
 public function showDeposit(Request $request)
{
    $user = Auth::user();
    $isSavings = $request->query('type') === 'savings';

    $account = $user->accounts()
        ->where('type', $isSavings ? 'savings' : 'checking')
        ->first();

    if (!$account) {
        return redirect()->route('user.dashboard')->with('error', 'Account not found.');
    }

    // Logic: Explicitly return different files from different folders
    if ($isSavings) {
        return view('user.savings.deposit', [
            'account' => $account,
            'isSavings' => true
        ]);
    }

    return view('user.deposit', [
        'account' => $account,
        'isSavings' => false
    ]);
}
public function handleDeposit(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            
            'amount'         => 'required|numeric|min:1',
            'source_bank'    => 'required|string',
            'source_account' => 'required|string',
        ]);

        try {
            DB::transaction(function () use ($user, $request) {
                // LOCK FOR UPDATE
                $account = $user->accounts()
                    ->where('id', $request->account_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $transactionnumber = 'DEP-' . strtoupper(Str::random(10));

                Transaction::create([
                    'user_id'     => $user->id,
                    'account_id'  => $account->id,
                    'type'        => 'deposit',
                    'amount'      => $request->amount,
                    'status'      => 'completed',
                    'transaction_number'   => $transactionnumber,
                    'source_bank'    => $request->source_bank,
                    'source_account' => $request->source_account,
                    
                    'description' => "Deposit from {$request->source_bank} (Acc: {$request->source_account})"
                ]);

                $account->increment('balance', $request->amount);
            });

            return redirect()->route('user.dashboard')->with('success', 'Deposit successful!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred during deposit processing.']);
        }
    }
public function showWithdraw(Request $request)
{
    $user = Auth::user();
    $isSavings = $request->query('type') === 'savings';

    $account = $user->accounts()
        ->where('type', $isSavings ? 'savings' : 'checking')
        ->first();

    if (!$account) {
        return redirect()->route('user.dashboard')->with('error', 'Account not found.');
    }

    // Count withdrawals for this account in the current month
    $monthlyWithdrawals = Transaction::where('account_id', $account->id)
        ->where('type', 'withdrawal')
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->count();

    $view = $isSavings ? 'user.savings.withdraw' : 'user.withdraw';

    return view($view, [
        'account' => $account,
        'isSavings' => $isSavings,
        'monthlyWithdrawals' => $monthlyWithdrawals // Pass this to the view
    ]);
}

   public function handleWithdraw(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'account_id'     => 'required|exists:accounts,id',
            'amount'         => 'required|numeric|min:1',
            'target_bank'    => 'required|string',
            'target_account' => 'required|string',
            'pin'            => 'required|digits:4',
        ]);

        // 1. Verify Hashed Transaction PIN
        if (!Hash::check($request->pin, $user->transaction_pin)) {
            return back()->withErrors(['pin' => 'The provided Transaction PIN is incorrect.']);
        }

        try {
            $result = DB::transaction(function () use ($user, $request) {
                // 2. LOCK FOR UPDATE: Prevent race conditions on balance
                $account = $user->accounts()
                    ->where('id', $request->account_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $penalty = 0;
                $withdrawalCount = 0;

                // 3. Savings Specific: Check for excessive withdrawals (Limit: 3 per month)
                if ($account->type === 'savings') {
                    $withdrawalCount = Transaction::where('account_id', $account->id)
                        ->where('type', 'withdrawal')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();

                    if ($withdrawalCount >= 3) {
                        $penalty = 20.00;
                    }
                }

                $totalDeduction = $request->amount + $penalty;

                // 4. Determine Limit (Checking: 20% overdraft | Savings: Strict balance)
                $maxLimit = ($account->type === 'checking') 
                    ? $account->balance * 1.20 
                    : $account->balance;

                if ($totalDeduction > $maxLimit) {
                    throw new \Exception('Insufficient funds. Total required: $' . number_format($totalDeduction, 2));
                }

                $transactionnumber = strtoupper(Str::random(10));

                // 5. Create Withdrawal Transaction
                Transaction::create([
                    'user_id'     => $user->id,
                    'account_id'  => $account->id,
                    'type'        => 'withdrawal',
                    'amount'      => $request->amount,
                    'status'      => 'pending',
                    
                    'target_bank'    => $request->target_bank,
                    'target_account' => $request->target_account,
                    'transaction_number' => $transactionnumber,
                    'description' => "Withdrawal to {$request->target_bank} (Acc: {$request->target_account})"
                ]);

                // 6. Create Penalty Transaction if applicable
                if ($penalty > 0) {
                    Transaction::create([
                        'user_id'     => $user->id,
                        'account_id'  => $account->id,
                        'type'        => 'fee',
                        'amount'      => $penalty,
                        'status'      => 'completed',
                        'transaction_number'   => 'FEE-' . strtoupper(Str::random(10)),
                        'description' => "Excessive withdrawal fee (Transaction #".($withdrawalCount + 1).")"
                    ]);
                }

                // 7. Finalize Deduction
                $account->decrement('balance', $totalDeduction);

                return $transactionnumber;
            });

            return redirect()->route('user.dashboard')->with('success', "Transfer initiated. Reference: $result");

        } catch (\Exception $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }
    }
public function showStatement(Request $request)
{
    $user = Auth::user();
    
    // 1. Determine which account we are looking at
    // We check the query string ?type=savings, otherwise default to checking
    $type = $request->query('type', 'checking');
    $account = $user->accounts->where('type', $type)->first();

    if (!$account) {
        return redirect()->route('user.dashboard')->with('error', 'Account not found.');
    }

    // 2. Fetch transactions for this specific account
    $transactions = Transaction::where('account_id', $account->id)
        ->latest()
        ->paginate(15); // Use pagination for better performance

    // 3. Traffic Cop: Route to the correct view based on type
    $viewPath = ($account->type === 'savings') ? 'user.savings.transaction' : 'user.transaction';

    return view($viewPath, [
        'account' => $account,
        'transactions' => $transactions,
        'type' => $type
    ]);
}
public function downloadPDF(Request $request)
{
    $user = Auth::user();
    $type = $request->query('type', 'checking');

    // 1. Fetch transactions for the specific account type for the current month
    $transactions = Transaction::where('user_id', $user->id)
        ->whereHas('account', function($q) use ($type) {
            $q->where('type', $type);
        })
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->latest()
        ->get();

    // 2. Calculate Summary Data for the header
    $totalDeposits = $transactions->where('type', 'deposit')->sum('amount');
    $totalWithdrawals = $transactions->where('type', 'withdrawal')->sum('amount');
    $totalInterest = $transactions->where('type', 'interest')->sum('amount');
    $totalFees = $transactions->where('type', 'fee')->sum('amount');

    // 3. Final Net Calculation
    $netChange = ($totalDeposits + $totalInterest) - ($totalWithdrawals + $totalFees);

    $data = [
        'title' => ucfirst($type) . ' Account Statement',
        'subTitle' => now()->format('F Y'),
        'user' => $user,
        'transactions' => $transactions,
        'summary' => [
            'deposits'    => $totalDeposits,
            'withdrawals' => $totalWithdrawals,
            'interest'    => $totalInterest,
            'fees'        => $totalFees,
            'net'         => $netChange
        ]
    ];

    // 4. Load the view and set paper size
    $pdf = Pdf::loadView('user.pdf.statement', $data)
              ->setPaper('a4', 'portrait');
    
    return $pdf->download('Statement_' . $type . '_' . now()->format('Y_m_d') . '.pdf');
}
}