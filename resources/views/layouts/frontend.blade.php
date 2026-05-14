<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SecureBank') - Empowering your financial future</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 antialiased">
    
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="font-bold text-xl text-blue-600">SecureBank</a>
            
            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md hover:bg-blue-700 transition">Join Now</a>
            </div>
        </div>
    </nav>

    <main class="min-h-screen py-12">
        @yield('content')
    </main>

    <footer class="py-10 text-center text-slate-400 text-xs border-t border-slate-200 mt-20">
        &copy; {{ date('Y') }} SecureBank. Empowering your financial future.
    </footer>

</body>
</html>