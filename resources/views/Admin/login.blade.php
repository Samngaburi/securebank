@extends('layouts.admin') {{-- Extending admin layout --}}

@section('content')
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50">
    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl rounded-2xl border border-slate-200">
        
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Admin Portal</h2>
            <p class="text-sm text-slate-500">Please sign in to access the management console.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div>
                <label for="email" class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-1">Email Address</label>
                <input id="email" 
                       class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-6">
                <label for="password" class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-1">Password</label>
                <input id="password" 
                       class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                       type="password" 
                       name="password" 
                       required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="block mt-6">
                <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <span class="ms-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 transition">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-8">
                <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black uppercase text-xs tracking-widest rounded-xl shadow-lg shadow-blue-200 transition-all active:scale-95">
                    {{ __('Admin Login') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection