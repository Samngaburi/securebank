@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">System Overview</h1>
        <p class="text-slate-500 font-medium">Real-time status of bank operations.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Members</p>
            <h3 class="text-3xl font-black text-slate-900 mt-2">{{ number_format($stats['total_users']) }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pending KYC</p>
            <h3 class="text-3xl font-black text-blue-600 mt-2">{{ number_format($stats['pending_approvals']) }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Assets</p>
            <h3 class="text-3xl font-black text-slate-900 mt-2">${{ number_format($stats['total_deposits'], 2) }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Projected Payout</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-2">${{ number_format($stats['monthly_interest_projected'], 2) }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900">Recent Applications</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-black text-blue-600 uppercase hover:underline">View All Queue</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                </table>
        </div>
    </div>
</div>
@endsection