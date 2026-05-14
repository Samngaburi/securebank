@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight transition-all">User Management</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Review, manage, and monitor all registered bank members.</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-white border border-slate-200 px-4 py-2 rounded-2xl shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Users</p>
                <p class="text-xl font-bold text-slate-900">{{ $users->total() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden transition-all">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Member Details</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Account Status</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest">Joined Date</th>
                        <th class="p-6 text-[11px] font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-500 font-medium">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6">
                                @if($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-wider border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending KYC
                                    </span>
                                @endif
                            </td>
                            <td class="p-6 text-sm text-slate-500 font-medium">
                                {{ $user->created_at->format('M d, Y') }}
                                <p class="text-[10px] text-slate-400 uppercase font-bold mt-0.5">{{ $user->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="p-6 text-right">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-bold rounded-xl transition-all active:scale-95 shadow-lg shadow-slate-200">
                                    Manage User
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No members found in system</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection