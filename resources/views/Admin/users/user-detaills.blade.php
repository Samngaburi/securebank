@extends('layouts.admin')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-black text-gray-900">User Profile: {{ $user->name }}</h1>
            
            <div class="flex gap-4">
                @if($user->status === 'pending')
                    <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                        @csrf
                        <button class="bg-emerald-600 text-white px-6 py-2 rounded-xl font-bold shadow-lg hover:bg-emerald-700 transition">
                            Approve Identity
                        </button>
                    </form>

                    <form action="{{ route('admin.users.deny', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        <button class="bg-red-600 text-white px-6 py-2 rounded-xl font-bold shadow-lg hover:bg-red-700 transition">
                            Deny Approval
                        </button>
                    </form>
                @elseif($user->status === 'denied')
                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-lg font-bold">APPLICATION DENIED</span>
                @else
                    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg font-bold">VERIFIED USER</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Left Column: User Statistics & Info --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xs font-black uppercase text-gray-400 mb-4 tracking-widest">Account Overview</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Current Balance</p>
                            <p class="text-2xl font-black text-indigo-600 underline decoration-indigo-100 underline-offset-4">${{ number_format($user->balance, 2) }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">Account Number</p>
                                <p class="text-sm font-bold text-gray-900">{{ $user->account_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">Phone Number</p>
                                <p class="text-sm font-bold text-gray-900">{{ $user->phone_number }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Email Address</p>
                            <p class="text-sm font-bold text-gray-900">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-indigo-900 p-6 rounded-3xl shadow-xl text-white">
                    <h3 class="text-xs font-black uppercase text-indigo-300 mb-4 tracking-widest">Security Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-xs text-indigo-200">KYC Status</span>
                            <span class="text-xs font-bold uppercase">{{ $user->status }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-indigo-200">Registered On</span>
                            <span class="text-xs font-bold">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Identity Images --}}
            <div class="md:col-span-2 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- National ID Block --}}
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <h3 class="text-xs font-black uppercase text-gray-400 mb-4 tracking-widest">1. National ID Document</h3>
                        @if($user->national_id_path)
                            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-inner bg-slate-50">
                                <img src="{{ asset('storage/' . $user->national_id_path) }}" 
                                     class="w-full h-48 object-cover mx-auto" 
                                     alt="ID Document">
                            </div>
                            <div class="mt-3 flex justify-end">
                                <a href="{{ asset('storage/' . $user->national_id_path) }}" target="_blank" class="text-indigo-600 text-[10px] font-bold uppercase hover:underline">View Full Screen</a>
                            </div>
                        @else
                            <div class="py-12 text-center border-2 border-dashed border-gray-100 rounded-2xl">
                                <p class="text-gray-400 text-xs font-medium uppercase italic">No Document Uploaded</p>
                            </div>
                        @endif
                    </div>

                    {{-- Selfie Block --}}
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <h3 class="text-xs font-black uppercase text-gray-400 mb-4 tracking-widest">2. Captured Identity Selfie</h3>
                        @if($user->selfie_path)
                            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-inner bg-slate-50">
                                <img src="{{ asset('storage/' . $user->selfie_path) }}" 
                                     class="w-full h-48 object-cover mx-auto" 
                                     alt="Biometric Selfie">
                            </div>
                            <div class="mt-3 flex justify-end">
                                <a href="{{ asset('storage/' . $user->selfie_path) }}" target="_blank" class="text-indigo-600 text-[10px] font-bold uppercase hover:underline">View Full Screen</a>
                            </div>
                        @else
                            <div class="py-12 text-center border-2 border-dashed border-gray-100 rounded-2xl">
                                <p class="text-gray-400 text-xs font-medium uppercase italic">No Selfie Captured</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Transaction History --}}
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xs font-black uppercase text-gray-400 mb-6 tracking-widest">Recent Activity</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="pb-4 text-[10px] font-black uppercase text-gray-400 tracking-wider">Reference</th>
                                    <th class="pb-4 text-[10px] font-black uppercase text-gray-400 tracking-wider">Type</th>
                                    <th class="pb-4 text-[10px] font-black uppercase text-gray-400 tracking-wider">Amount</th>
                                    <th class="pb-4 text-[10px] font-black uppercase text-gray-400 tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($userTransactions as $tx)
                                <tr>
                                    <td class="py-4 text-xs font-mono font-bold text-gray-900">{{ $tx->reference }}</td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $tx->type == 'deposit' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $tx->type }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-sm font-black text-gray-900">${{ number_format($tx->amount, 2) }}</td>
                                    <td class="py-4 text-xs font-bold text-gray-400">{{ \Carbon\Carbon::parse($tx->created_at)->format('d M, H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400 text-xs font-bold uppercase tracking-widest">No transactions found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection