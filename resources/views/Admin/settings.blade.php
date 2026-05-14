@extends('layouts.admin')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-black text-slate-900 mb-8 tracking-tight">System Configuration</h1>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                
                <div class="space-y-6">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-widest">Financial Constraints</h3>
                    
                    <div class="p-6 bg-slate-50 rounded-3xl">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Max Daily Withdrawal</label>
                        <p class="text-2xl font-black text-slate-900">${{ number_format($settings['max_withdrawal'], 2) }}</p>
                    </div>

                    <div class="p-6 bg-slate-50 rounded-3xl">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Minimum Deposit</label>
                        <p class="text-2xl font-black text-slate-900">${{ number_format($settings['min_deposit'], 2) }}</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-widest">Operation Controls</h3>
                    
                    <div class="p-6 bg-slate-50 rounded-3xl">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Standard Transfer Fee</label>
                        <p class="text-2xl font-black text-slate-900">{{ $settings['transfer_fee'] }}%</p>
                    </div>

                    <div class="p-6 border-2 border-emerald-100 bg-emerald-50 rounded-3xl">
                        <label class="block text-[10px] font-black text-emerald-500 uppercase mb-1">System Health</label>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></span>
                            <p class="text-2xl font-black text-emerald-700">{{ $settings['system_status'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-50 text-center">
                <p class="text-slate-400 text-xs italic">To modify these core parameters, please update the SystemSeeder or Environment Variables.</p>
            </div>
        </div>
    </div>
</div>
@endsection