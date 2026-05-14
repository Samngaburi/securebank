@extends('layouts.master')

@section('content')
<div class="p-8 max-w-3xl mx-auto min-h-screen">
    {{-- High-Impact Header --}}
    <div class="mb-10 bg-gradient-to-br from-emerald-500 to-teal-700 p-10 rounded-[2.5rem] text-white shadow-2xl shadow-emerald-100 relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-[11px] font-black uppercase tracking-[0.2em] opacity-80 mb-2">Wealth Management</p>
            <h2 class="text-4xl font-black tracking-tight">Deposit Funds (Savings)</h2>
            <p class="mt-4 flex items-center gap-2 font-bold text-emerald-50">
                Current Yield: <span class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-xl text-sm">{{ $account->apy }}% APY</span>
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
        <form id="depositform" action="{{ route('user.deposit.handle') }}" method="POST" class="space-y-8">
            @csrf
            <input type="hidden" name="account_id" value="{{ $account->id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Source Institution / Bank --}}
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Source Bank</label>
                    <select name="source_bank" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl font-bold text-slate-700 focus:border-emerald-500 focus:bg-white transition-all outline-none appearance-none">
                         <option value="">Select Source</option>
                        <option value="JPMorgan Chase (USA)">JPMorgan Chase (USA)</option>
                        <option value="HSBC (UK)">HSBC (UK)</option>
                        <option value="UBS (Switzerland)">UBS (Switzerland)</option>
                    </select>
                </div>

                {{-- Source Account Field --}}
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Source Account Number</label>
                    <input type="text" name="source_account" required placeholder="Enter account number"
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl font-bold text-slate-700 focus:border-emerald-500 focus:bg-white transition-all outline-none">
                </div>

                {{-- Deposit Amount --}}
                <div class="space-y-2 md:col-span-2">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Deposit Amount</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 text-xl">$</span>
                        <input type="number" id="amount" name="amount" step="0.01" required placeholder="0.00"
                               class="w-full pl-12 pr-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl font-black text-xl text-slate-800 focus:border-emerald-500 focus:bg-white transition-all outline-none">
                    </div>
                </div>
            </div>

            {{-- Growth Projection Box --}}
            <div id="projection-box" class="p-6 bg-emerald-50 rounded-[2rem] border border-emerald-100 hidden transform transition-all duration-500 scale-95 opacity-0">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-emerald-700">Projected Monthly Growth</p>
                        <p class="text-xl font-black text-emerald-900">+ <span id="interest-gain">0.00</span> in earnings</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-5 bg-slate-900 text-white font-black rounded-2xl uppercase tracking-[0.2em] text-sm hover:bg-emerald-600 hover:shadow-2xl hover:shadow-emerald-200 transition-all active:scale-[0.98]">
                Finalize Deposit
            </button>
        </form>
    </div>
</div>

<script>
    const amountInput = document.getElementById('amount');
    const projectionBox = document.getElementById('projection-box');
    const gainText = document.getElementById('interest-gain');
    const apy = {{ $account->apy }};

    amountInput.addEventListener('input', function() {
        const val = parseFloat(this.value);
        if(val > 0) {
            projectionBox.classList.remove('hidden', 'scale-95', 'opacity-0');
            // APY calculation for monthly growth
            const monthlyIncrease = (val * (apy / 100)) / 12;
            gainText.innerText = '$' + monthlyIncrease.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        } else {
            projectionBox.classList.add('hidden');
        }
    });
     setTimeout(() => {
        const s = document.getElementById('alert-success');
        const e = document.getElementById('alert-error');
        if(s) s.style.display = 'none';
        if(e) e.style.display = 'none';
    }, 5000);
    document.getElementById('deposit-form').onsubmit = function() {
        const amount = document.getElementById('deposit_amount').value;
        return confirm(`Confirm deposit of $${amount} into your checking account?`);
        };
</script>
@endsection