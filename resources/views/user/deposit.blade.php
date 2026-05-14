@extends('layouts.master')

@section('content')
<div class="max-w-2xl mx-auto mt-10">
    {{-- Success Alert --}}
    @if(session('success'))
        <div id="alert-success" class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded shadow-sm flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-900">&times;</button>
        </div>
    @endif

    {{-- Error Alert --}}
    @if($errors->any())
        <div id="alert-error" class="mb-6 p-4 bg-rose-100 border-l-4 border-rose-500 text-rose-700 font-bold rounded shadow-sm">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-slate-100">
        <div class="bg-indigo-600 p-10 text-white text-center">
            <h2 class="text-4xl font-black italic mb-2">Checking Deposit</h2>
            <p class="text-indigo-100 text-xl opacity-80">Add funds to your account instantly.</p>
        </div>

        <form id="deposit-form" action="{{ route('user.deposit.handle') }}" method="POST" class="p-10 space-y-10">
            @csrf
            <input type="hidden" name="account_id" value="{{ $account->id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-xs font-black uppercase text-indigo-600 mb-3 tracking-widest">Source Bank</label>
                    <select id="source_bank" name="source_bank" class="w-full p-5 bg-slate-50 border-2 border-transparent rounded-2xl text-lg font-bold focus:border-indigo-600 outline-none" required>
                        <option value="">Select Source</option>
                        <option value="JPMorgan Chase (USA)">JPMorgan Chase (USA)</option>
                        <option value="HSBC (UK)">HSBC (UK)</option>
                        <option value="UBS (Switzerland)">UBS (Switzerland)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-indigo-600 mb-3 tracking-widest">Source Account No.</label>
                    <input type="text" name="source_account" placeholder="Acc No. / IBAN" class="w-full p-5 bg-slate-50 border-2 border-transparent rounded-2xl text-lg font-bold focus:border-indigo-600 outline-none" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-indigo-600 mb-3 tracking-widest text-center">Deposit Amount ($)</label>
                <input type="number" id="deposit_amount" name="amount" step="0.01" class="w-full p-8 bg-slate-50 border-2 border-transparent rounded-3xl text-5xl font-black text-indigo-600 text-center focus:bg-white focus:border-indigo-600 outline-none" required>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-6 rounded-3xl transition-all shadow-xl hover:shadow-indigo-200 text-2xl uppercase tracking-widest">
                Confirm Deposit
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
    document.getElementById('deposit-form').onsubmit = function() {
        const amount = document.getElementById('deposit_amount').value;
        return confirm(`Confirm deposit of $${amount} into your checking account?`);
        };
</script>
@endsection