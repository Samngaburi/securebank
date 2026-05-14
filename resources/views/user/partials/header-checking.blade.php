<div class="flex items-center gap-8">
    <a href="{{ route('user.deposit') }}" 
       class="text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('user.deposit') ? 'text-indigo-600' : 'text-slate-500' }} hover:text-indigo-600 transition">
        Deposit
    </a>
    <a href="{{ route('user.withdraw') }}" 
       class="text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('user.withdraw') ? 'text-indigo-600' : 'text-slate-500' }} hover:text-indigo-600 transition">
        Withdraw
    </a>
    <a href="{{ route('user.statement') }}" 
       class="text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('user.statement') ? 'text-indigo-600' : 'text-slate-500' }} hover:text-indigo-600 transition">
        Statement
    </a>
</div>