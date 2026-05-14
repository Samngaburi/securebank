<div class="flex items-center gap-8">
    <a href="{{ route('user.deposit', ['type' => 'savings']) }}" 
       class="text-[10px] font-black uppercase tracking-widest text-emerald-600 hover:text-emerald-700 transition">
        Deposit to Savings
    </a>
    <a href="{{ route('user.withdraw', ['type' => 'savings']) }}" 
       class="text-[10px] font-black uppercase tracking-widest text-emerald-600 hover:text-emerald-700 transition">
        Withdraw from Savings
    </a>
    <a href="{{ route('user.statement', ['type' => 'savings']) }}" 
       class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
        Savings Statement
    </a>
</div>