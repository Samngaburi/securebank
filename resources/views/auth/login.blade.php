@extends('layouts.frontend')

@section('content')
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 bg-slate-50">
    <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-2xl rounded-3xl border border-slate-100">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Welcome Back</h1>
            <p class="text-slate-500 mt-2 text-sm">Access your SecureBank account.</p>
        </div>

        <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Email Address</label>
                <input id="email" type="email" name="email" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none" required autofocus>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Password</label>
                <input id="password" type="password" name="password" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-600 outline-none" required>
            </div>

            {{-- UPDATED: Remember Me Section --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded-md cursor-pointer transition duration-150 ease-in-out">
                    <label for="remember" class="ml-2 block text-xs font-bold uppercase tracking-widest text-slate-500 cursor-pointer select-none">
                        Remember me
                    </label>
                </div>
                
                <a href="#" class="text-[10px] font-bold uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg transition duration-150 transform active:scale-95">
                Sign In
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const form = this;

        // Check status BEFORE attempting password verification
        fetch(`/check-user-status?email=${encodeURIComponent(email)}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'pending') {
                    Swal.fire({
                        title: 'Verification Pending',
                        text: 'Admin must approve your account before you can log in.',
                        icon: 'info',
                        confirmButtonColor: '#4f46e5'
                    });
                } else if (data.status === 'denied') {
                    Swal.fire({
                        title: 'Access Denied',
                        text: 'Your account application was rejected.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                } else {
                    // Status is 'active' or user doesn't exist - let Laravel handle it
                    form.submit();
                }
            })
            .catch(() => {
                form.submit(); 
            });
    });
</script>
@endsection