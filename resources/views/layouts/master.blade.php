<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SecureBank - Dashboard</title>

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- SweetAlert2 for beautiful alerts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif !important;
            font-size: 16px; /* Base font increase */
        }
        .tracking-tighter { letter-spacing: -0.05em; }
    </style>
</head>
<body class="bg-slate-50 antialiased">
    
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            {{-- Brand Logo --}}
            <a href="{{ route('user.dashboard') }}" class="font-black text-xl text-indigo-600 tracking-tighter italic">
                SecureBank
            </a>
            
            <div class="flex items-center gap-8">
                
               @isset($account)
                @if($account->type === 'savings')
                    @include('user.partials.header-savings')
                @else
                    @include('user.partials.header-checking')
                @endif
            @endisset
                {{-- Vertical Divider --}}
                <div class="h-4 w-px bg-slate-200"></div>

                {{-- Authentication --}}
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-rose-500 hover:text-rose-700 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Main Content Injection --}}
    <main class="py-10">
        @yield('content')
    </main>

    {{-- Footer or Global Scripts could go here --}}
</body>
</html>