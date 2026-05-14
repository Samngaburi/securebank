@extends('layouts.master')

@section('content')
<div class="max-w-7xl mx-auto mt-10 p-6">
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-900">Transaction History</h1>
        <p class="text-indigo-600 text-lg font-medium">Review your recent deposits, withdrawals, and account fees.</p>
    </div>

    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-slate-200">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-indigo-600 text-white">
                    <th class="p-6 text-xs font-black uppercase tracking-widest">Date & Ref</th>
                    <th class="p-6 text-xs font-black uppercase tracking-widest">Account</th>
                    <th class="p-6 text-xs font-black uppercase tracking-widest">Description</th>
                    <th class="p-6 text-xs font-black uppercase tracking-widest">Status</th>
                    <th class="p-6 text-xs font-black uppercase tracking-widest text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($transactions as $transaction)
                <tr class="hover:bg-indigo-50/50 transition-colors">
                    <td class="p-6">
                        <div class="text-lg font-black text-slate-900">{{ $transaction->created_at->format('M d, Y') }}</div>
                        <div class="text-xs text-indigo-500 font-mono font-bold">{{ $transaction->transaction_number }}</div>
                    </td>
                    <td class="p-6"></td> {{-- Restored empty account cell as per original --}}
                    <td class="p-6">
                        <div class="text-lg text-slate-700 font-bold">{{ $transaction->description }}</div>
                    </td>
                    <td class="p-6">
                        @if($transaction->status === 'completed')
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-black uppercase">Completed</span>
                        @elseif($transaction->status === 'pending')
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-black uppercase animate-pulse">Pending</span>
                        @endif
                    </td>
                    <td class="p-6 text-right">
                        <span class="text-xl font-black {{ in_array($transaction->type, ['withdrawal', 'fee']) ? 'text-rose-600' : 'text-emerald-600' }}">
                            {{ in_array($transaction->type, ['withdrawal', 'fee']) ? '-' : '+' }}
                            ${{ number_format($transaction->amount, 2) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 bg-slate-50 border-t border-slate-200">
            {{ $transactions->links() }}
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        const s = document.getElementById('alert-success');
        if(s) s.style.display = 'none';
    }, 5000);
</script>
@endsection