@extends('layouts.master')

@section('title', 'Withdraw Funds')

@section('content')
<style>
    /* This CSS property hides the characters like a password field 
       without triggering the browser's "password breach" scanner */
    .pin-input {
        -webkit-text-security: disc;
    }
</style>
<div class="max-w-3xl mx-auto mt-10">
    @if(session('success'))
        <div id="alert-success" class="mb-6 p-5 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded shadow-sm flex justify-between items-center text-lg">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-900 text-2xl">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div id="alert-error" class="mb-6 p-5 bg-rose-100 border-l-4 border-rose-500 text-rose-700 font-bold rounded shadow-sm text-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-slate-200">
        <div class="bg-indigo-600 p-8 text-white">
            <h2 class="text-2xl font-black">External Withdrawal</h2>
            <p class="text-indigo-100 text-base">Send money from your checking account to an international bank.</p>
        </div>

        <form id="withdraw-form" action="{{ route('user.withdraw.handle') }}" method="POST" class="p-10 space-y-8">
            @csrf
            <input type="hidden" name="account_id" value="{{ $account->id }}">

            <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100 flex justify-between items-center">
                <span class="text-indigo-900 font-bold text-lg">Balance + Overdraft (20%): Max Amount</span>
                <span class="text-indigo-600 font-black text-2xl">
                    ${{ number_format($account->balance + ($account->balance * 0.20), 2) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold uppercase text-slate-700 mb-3">Target Bank (International)</label>
                    <select id="target_bank" name="target_bank" class="w-full p-4 text-lg border-2 border-slate-200 rounded-xl focus:border-indigo-600 outline-none" required>
                        <option value="">Select Financial Institution</option>
                        <option value="JPMorgan Chase (USA)">JPMorgan Chase (USA)</option>
                        <option value="HSBC (UK)">HSBC (UK)</option>
                        <option value="Deutsche Bank (Germany)">Deutsche Bank (Germany)</option>
                        <option value="Santander (Spain)">Santander (Spain)</option>
                        <option value="UBS (Switzerland)">UBS (Switzerland)</option>
                        <option value="Barclays (UK)">Barclays (UK)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold uppercase text-slate-700 mb-3">Recipient Account (IBAN/Swift)</label>
                    <input type="text" name="target_account" placeholder="Enter Account/IBAN" class="w-full p-4 text-lg border-2 border-slate-200 rounded-xl focus:border-indigo-600 outline-none" required>
                </div>
            </div>

            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-bold uppercase text-slate-700 mb-3">Amount to Withdraw</label>
                    <input type="number" id="withdraw_amount" name="amount" step="0.01" class="w-full p-4 border-2 border-slate-200 rounded-xl text-3xl font-black text-indigo-600 focus:border-indigo-600 outline-none" required>
                </div>
                <div>
    <label class="block text-sm font-bold uppercase text-slate-700 mb-3">Transaction PIN</label>
    
    <input type="text" 
           name="pin" 
           maxlength="4" 
           inputmode="numeric" 
           pattern="[0-9]*" 
           placeholder="****" 
           class="pin-input w-full p-4 border-2 border-slate-200 rounded-xl text-center text-3xl tracking-[0.5rem] font-black focus:border-indigo-600 outline-none" 
           required>
</div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 rounded-xl shadow-xl transition-all text-xl uppercase tracking-widest">
                Initiate Transfer
            </button>
        </form>
    </div>
</div>

<script>
    setTimeout(() => {
        const s = document.getElementById('alert-success');
        const e = document.getElementById('alert-error');
        if(s) s.style.display = 'none';
        if(e) e.style.display = 'none';
    }, 5000);

    document.getElementById('withdraw-form').onsubmit = function() {
        const amount = document.getElementById('withdraw_amount').value;
        const bank = document.getElementById('target_bank').value;
        return confirm(`Confirm withdrawal of $${amount} to ${bank}?`);
    };
</script>
@endsection