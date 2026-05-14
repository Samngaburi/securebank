@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Financial Ledger</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Real-time audit trail of all banking activity across the system.</p>
        </div>
        <div class="bg-white border border-slate-200 px-6 py-3 rounded-2xl shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Volume</p>
            <p class="text-xl font-bold text-indigo-600">${{ number_format(\App\Models\Transaction::sum('amount'), 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Reference ID</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Member</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Type</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Amount</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-6 font-mono text-xs text-slate-400">
                                #{{ strtoupper(substr($trx->id, 0, 8)) }}
                            </td>
                            <td class="p-6">
                                <p class="font-bold text-slate-900">{{ $trx->user->name }}</p>
                                <p class="text-[10px] text-slate-400 uppercase font-black tracking-tighter">
                                    {{ $trx->account->account_number ?? 'No Account' }}
                                </p>
                            </td>
                            <td class="p-6">
                                @if($trx->type === 'deposit')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider border border-emerald-100">
                                        Credit
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-wider border border-rose-100">
                                        Debit
                                    </span>
                                @endif
                            </td>
                            <td class="p-6">
                                <p class="font-black {{ $trx->type === 'deposit' ? 'text-emerald-600' : 'text-slate-900' }}">
                                    {{ $trx->type === 'deposit' ? '+' : '-' }} ${{ number_format($trx->amount, 2) }}
                                </p>
                            </td>
                            <td class="p-6 text-sm text-slate-500 font-medium">
                                {{ $trx->created_at->format('M d, Y') }}
                                <p class="text-[10px] text-slate-400 uppercase font-bold mt-0.5">{{ $trx->created_at->format('H:i:s') }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">The ledger is currently empty</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($transactions->hasPages())
            <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection