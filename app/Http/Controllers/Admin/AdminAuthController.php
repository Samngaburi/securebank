<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AdminAuthController extends Controller
{
    // Show the custom admin login page
    public function showLogin()
    {
        return view('admin.login');
    }

    // Handle the login attempt using the 'admin' guard
    public function login(Request $request)
    {
        // Enhanced Validation: Minimum 8 chars, letters, numbers, and symbols
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(8)->letters()->numbers()->symbols()],
        ]);

        // Capture credentials and the "remember" checkbox value
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember'); 

        // Attempt authentication using the 'admin' guard with the remember parameter
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            // Secure the session against fixation attacks
            $request->session()->regenerate();
            
            // Redirect to the intended page or the admin dashboard
            return redirect()->intended(route('admin.dashboard'));
        }

        // Return with generic error to prevent account enumeration
        return back()->withErrors([
            'email' => 'The provided credentials do not match our staff records.',
        ]);
    }

    // Securely log out the admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}