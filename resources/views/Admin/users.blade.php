@extends('layouts.app')

@section('title', 'Withdraw Funds')

@section('content')

<div class="p-6">
    <h2 class="text-xl font-bold mb-4">User Directory</h2>
    <div class="bg-white rounded-lg shadow border overflow-hidden">
        <table class="w-full">
            <tr class="bg-slate-100 text-left text-xs font-bold uppercase text-slate-500">
                <th class="p-4">Name / Email</th>
                <th class="p-4">Current Balance</th>
                <th class="p-4">Overdraft Limit</th>
                <th class="p-4">Joined</th>
            </tr>
            @foreach($users as $user)
            <tr class="border-t hover:bg-slate-50 {{ !$user->is_active ? 'bg-red-50' : '' }}">
    <td class="p-4">
        <div class="font-bold">{{ $user->name }}</div>
        <div class="text-xs text-slate-400">{{ $user->email }}</div>
        @if(!$user->is_active)
            <span class="text-[10px] bg-red-600 text-white px-2 py-0.5 rounded-full uppercase">Frozen</span>
        @endif
    </td>
    
    <td class="p-4 font-mono font-bold text-blue-700">
        ${{ number_format($user->balance, 2) }}
    </td>

    <td class="p-4">
        <span class="text-slate-500 font-medium">${{ number_format($user->overdraft_limit, 2) }}</span>
        <p class="text-[10px] text-slate-400">Current Limit</p>
    </td>

    <td class="p-4 text-xs text-slate-400">
        {{ $user->created_at->format('M d, Y') }}
    </td>

    <td class="p-4 text-right">
        <div class="flex gap-2 justify-end">
            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                @csrf
                <button type="submit" class="text-xs px-3 py-1 rounded border {{ $user->is_active ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                    {{ $user->is_active ? 'Freeze' : 'Unfreeze' }}
                </button>
            </form>
        </div>
    </td>
</tr>
            @endforeach
        </table>
    </div>
</div>