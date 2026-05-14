<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

  public function create(): View
    {
        return view('auth.login');
    }
    public function store(LoginRequest $request): RedirectResponse
    {
        $remember = $request->boolean('remember'); 

    // Authenticate the user. Ensure your LoginRequest's authenticate method 
    // is updated to accept and use the $remember variable.
    $request->authenticate($remember);

    $user = Auth::user();

    // 1. Status Check
    if (strtolower($user->status) !== 'active') {
        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Your account is currently ' . $user->status
        ]);
    }

    $request->session()->regenerate();

    // 2. BREAK THE LOOP: Force redirect to the named route
    return redirect()->route('user.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function checkStatus(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        return response()->json(['status' => $user ? strtolower($user->status) : 'not_found']);
    }
}