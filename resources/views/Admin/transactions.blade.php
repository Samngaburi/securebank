@extends('layouts.admin') {{-- Updated to use admin layout --}}

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Master Ledger</h1>
        <p class="text-sm text-slate-500">Monitor and filter all system-wide transactions.</p>
    </div>

    {{-- Filter Form --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8">
        <form action="{{ route('admin.transactions') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Search Reference</label>
                <input type="text" name="ref" value="{{ request('ref') }}" placeholder="TXN-..." 
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="w-48">
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Transaction Type</label>
                <select name="type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">All Types</option>
                    <option value="withdraw" {{ request('type') == 'withdraw' ? 'selected' : '' }}>Withdrawals</option>
                    <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposits</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition">
                Filter Ledger
            </button>
        </form>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Customer</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Reference</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Amount</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400">Date/Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($transactions as $txn)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $txn->user->name }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $txn->transaction_number }}</td>
                    <td class="px-6 py-4 text-sm font-black {{ $txn->type == 'withdraw' ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $txn->type == 'withdraw' ? '-' : '+' }}${{ number_format($txn->amount, 2) }}
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500">{{ $txn->created_at->format('d M Y, H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 bg-slate-50 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection