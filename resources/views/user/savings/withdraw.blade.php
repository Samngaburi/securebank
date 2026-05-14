@extends('layouts.master')

@section('content')
<div class="p-8 max-w-3xl mx-auto min-h-screen">
    {{-- Warning Header --}}
    <div class="mb-10 bg-slate-900 p-10 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-rose-400 mb-2">Secure Transfer</p>
            <h2 class="text-4xl font-black tracking-tight">Withdraw Funds</h2>
            <div class="mt-6 flex items-baseline gap-2">
                <span class="text-sm font-medium opacity-60">Available Balance:</span>
                <span class="text-2xl font-black text-emerald-400">${{ number_format($account->balance, 2) }}</span>
            </div>
        </div>
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
        </div>
    </div>

    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
        <form id="withdrawform" action="{{ route('user.withdraw.handle') }}" method="POST" class="space-y-8">
            @csrf
            @if($monthlyWithdrawals >= 3)
            <div class="p-5 bg-amber-50 border-2 border-amber-200 rounded-2xl flex items-start gap-4">
                <div class="mt-1 text-amber-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                </div>
                <div>
                    <p class="text-xs font-black uppercase text-amber-700 tracking-widest">Excessive Withdrawal Warning</p>
                    <p class="text-sm text-slate-700 font-medium">You have made <strong>{{ $monthlyWithdrawals }}</strong> withdrawals this month. A <strong>$20.00 fee</strong> applies.</p>
                </div>
            </div>
            @endif
            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Transfer Amount</label>
                    <input type="number" name="amount" step="0.01" max="{{ $account->balance }}" required placeholder="0.00"
                           class="w-full px-8 py-5 bg-slate-50 border-2 border-transparent rounded-2xl font-black text-2xl text-slate-800 focus:border-rose-500 focus:bg-white transition-all outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Recipient Bank</label>
                        <input type="text" name="target_bank" required placeholder="Bank Name"
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl font-bold focus:border-rose-500 focus:bg-white transition-all outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Account Number</label>
                        <input type="text" name="target_account" required placeholder="0000000000"
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl font-bold focus:border-rose-500 focus:bg-white transition-all outline-none">
                    </div>
                </div>

                <div class="p-5 bg-rose-50 rounded-2xl border border-rose-100 flex gap-4 items-center">
                    <div class="text-rose-500">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-rose-800 leading-relaxed">
                        Security Notice: Large withdrawals may require up to 24 hours for manual verification. Funds will be debited from your account immediately.
                    </p>
                </div>

                <button type="submit" class="w-full py-6 bg-rose-600 text-white font-black rounded-2xl uppercase tracking-[0.2em] text-sm hover:bg-rose-700 shadow-xl shadow-rose-100 transition-all active:scale-[0.98]">
                    Confirm & Send
                </button>
            </div>
        </form>
    </div>
</div>
@endsection