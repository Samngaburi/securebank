@extends('layouts.admin')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-black text-slate-900">Application Review</h1>
            <span class="px-4 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold uppercase">
                {{ $user->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-3">National ID Scan</p>
                    <img src="{{ asset('storage/' . $user->national_id_path) }}" class="w-full rounded-2xl shadow-inner">
                </div>

                <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-3">Identity Selfie</p>
                    <img src="{{ asset('storage/' . $user->selfie_path) }}" class="w-full rounded-2xl shadow-inner">
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="font-bold text-slate-900 mb-4">User Information</h3>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between border-b pb-2"><span class="text-slate-400">Name:</span> <span class="font-bold">{{ $user->name }}</span></div>
                        <div class="flex justify-between border-b pb-2"><span class="text-slate-400">Email:</span> <span class="font-bold">{{ $user->email }}</span></div>
                        <div class="flex justify-between border-b pb-2"><span class="text-slate-400">Phone:</span> <span class="font-bold">{{ $user->phone_number }}</span></div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <form action="{{ route('admin.approve', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-indigo-200">
                                Approve & Activate Account
                            </button>
                        </form>

                        <form action="{{ route('admin.deny', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to deny this application? All user data will be deleted.')">
                            @csrf
                            <button type="submit" class="w-full py-3 bg-white border-2 border-rose-100 text-rose-500 hover:bg-rose-50 font-bold rounded-2xl transition-all">
                                Deny Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection