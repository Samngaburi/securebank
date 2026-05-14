<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Account;
use App\Models\Transaction; // Added to fetch ledger data
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\AccountApproved;
use App\Mail\AccountDenied;

class AdminDashboardController extends Controller 
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'pending_approvals' => User::where('status', 'pending')->count(),
            'total_deposits' => Account::sum('balance'),
            'monthly_interest_projected' => Account::where('type', 'savings')
                                            ->sum(DB::raw('balance * (apy / 100 / 12)'))
        ];

        $pendingUsers = User::where('status', 'pending')
                        ->with('accounts')
                        ->latest()
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact('stats', 'pendingUsers'));
    }

    public function users()
    {
        $users = User::with('accounts')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function showUser($id)
    {
        $user = User::with('accounts')->findOrFail($id);
        return view('admin.users.user-details', compact('user'));
    }

    public function approve($id)
    {
        DB::transaction(function () use ($id) {
            $user = User::findOrFail($id);
            $user->update(['status' => 'active']);
            $user->accounts()->where('status', 'pending')->update(['status' => 'active']);

            Mail::to($user->email)->send(new AccountApproved($user));
        });

        return redirect()->route('admin.users.index')->with('success', 'Member activated and notified.');
    }

    public function deny($id)
    {
        $user = User::findOrFail($id);
        
        Mail::to($user->email)->send(new AccountDenied($user));

        if ($user->national_id_path) {
            Storage::disk('public')->delete($user->national_id_path);
        }
        if ($user->selfie_path) {
            Storage::disk('public')->delete($user->selfie_path);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Application denied and user notified.');
    }

    // FIXED: Now fetches actual transaction data for the ledger
    public function transactions(Request $request)
{
    // Initialize query with user details for the name column
    $query = Transaction::with('user');

    // Filter by Reference (TXN-...)
    if ($request->filled('ref')) {
        $query->where('reference_no', 'like', '%' . $request->ref . '%');
    }

    // Filter by Type (Withdrawals/Deposits)
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Execute query with pagination for better performance
    $transactions = $query->latest()->paginate(15);

    // Return the specific admin transaction view
    return view('admin.transactions', compact('transactions'));
}

    public function settings()
    {
        return view('admin.settings');
    }
}