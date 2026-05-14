<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        /**
         * REDIRECTION LOGIC
         * * 'guests' defines where to send unauthenticated users (triggered by 'auth' middleware).
         * 'users' defines where to send already authenticated users (triggered by 'guest' middleware).
         */
        $middleware->redirectTo(
            // 1. Where to go if NOT logged in
            guests: function (Request $request) {
                // If the user tries to access any route starting with /admin, 
                // send them to your manual admin login page.
                if ($request->is('admin') || $request->is('admin/*')) {
                    return route('admin.login');
                }

                // Default behavior for Breeze: send regular users to the standard login.
                return route('login');
            },

            // 2. Where to go if ALREADY logged in
            users: function (Request $request) {
                // Check if the current session belongs to your custom 'admin' guard.
                if ($request->is('admin') || $request->is('admin/*')) {
                    if (Auth::guard('admin')->check()) {
                        return '/admin/dashboard';
                    }
                }

                // Default behavior for Breeze: send regular users to their dashboard.
                return '/dashboard';
            }
        );

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();