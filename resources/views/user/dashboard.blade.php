@extends('layouts.master')

@section('content')
<div class="container mx-auto p-8 max-w-7xl">
    {{-- 1. Success Alerts --}}
    @if(session('success'))
        <div id="alert-success" class="mb-8 p-5 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 font-medium rounded-2xl shadow-sm animate-pulse">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if($account)
        {{-- Stylish Account Summary Card --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="md:col-span-2 bg-gradient-to-br from-indigo-600 to-violet-700 rounded-[2rem] p-10 text-white shadow-2xl shadow-indigo-200 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-indigo-100 text-sm font-bold uppercase tracking-[0.2em] mb-1">{{ $account->type }} Account</p>
                            <h3 class="text-xl font-mono tracking-widest opacity-90">{{ $account->account_number }}</h3>
                        </div>
                        <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-12">
                        <p class="text-indigo-100 text-sm font-medium mb-1">Available Balance</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-6xl font-black tracking-tighter">${{ number_format($account->balance, 2) }}</span>
                        </div>
                    </div>
                </div>
                {{-- Decorative circles --}}
                <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute -top-24 -left-24 w-60 h-60 bg-indigo-400/20 rounded-full blur-3xl"></div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm flex flex-col justify-center">
                <p class="text-slate-400 text-xs font-black uppercase tracking-widest mb-6 text-center">Quick Actions</p>
                <div class="grid grid-cols-1 gap-4">
                    
                </div>
            </div>
        </div>

        {{-- Transaction Table Section --}}
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex justify-between items-end">
                <div>
                    <h2 class="font-black text-slate-900 text-2xl tracking-tight mb-1">Recent Activity</h2>
                    <p class="text-sm text-slate-400 font-medium italic">Your latest transactions for this period</p>
                </div>
                <a href="{{ route('user.transactions.pdf', ['type' => $account->type]) }}" class="flex items-center gap-2 px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export PDF
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Details</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transactions as $transaction)
                        <tr class="group hover:bg-slate-50/80 transition-all cursor-default">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ in_array($transaction->type, ['withdrawal', 'fee']) ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                                        @if(in_array($transaction->type, ['withdrawal', 'fee']))
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17l-4 4m0 0l-4-4m4 4V3"></path></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-base font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $transaction->description }}</div>
                                        <div class="text-xs font-semibold text-slate-400 mt-0.5">{{ $transaction->created_at->format('M d, Y • h:i A') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $transaction->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $transaction->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <span class="text-lg font-black {{ in_array($transaction->type, ['withdrawal', 'fee']) ? 'text-slate-900' : 'text-emerald-600' }}">
                                    {{ in_array($transaction->type, ['withdrawal', 'fee']) ? '-' : '+' }}${{ number_format($transaction->amount, 2) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-8 py-20 text-center">
                                <div class="text-slate-300 mb-2">
                                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                                <p class="text-slate-400 font-medium">No recent transactions to display.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-slate-200 shadow-inner">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Account Restricted</h2>
            <p class="text-slate-500 mt-2 max-w-sm mx-auto text-base">Your account is currently under review or inactive. Please contact our support team for assistance.</p>
        </div>
    @endif
</div>
@endsection