@extends('layouts.frontend')

@section('title', 'Modern Online Banking')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-24 lg:flex lg:items-center gap-12">
    <div class="lg:w-1/2 relative z-10">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-widest mb-6">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            Next-Gen Banking is Here
        </div>
        <h1 class="text-6xl lg:text-8xl font-black tracking-tighter text-slate-900 leading-[0.9]">
            Smart banking for <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">busy people.</span>
        </h1>
        <p class="mt-8 text-xl text-slate-600 max-w-lg leading-relaxed">
            Stop waiting for bank hours. Experience a financial command center that works at the speed of your life—anywhere, anytime.
        </p>
        <div class="mt-10 flex flex-wrap gap-4">
            <a href="{{ route('register') }}" class="px-10 py-5 bg-blue-600 text-white rounded-2xl font-bold shadow-2xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">Open Free Account</a>
            <button class="px-10 py-5 bg-white text-slate-900 border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition-all">View All Perks</button>
        </div>
        
        <div class="mt-12 flex items-center gap-4 text-slate-400">
            <div class="flex -space-x-3">
                <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="{{ Vite::asset('resources/images/one.jpeg') }}" alt="User">
                <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="{{ Vite::asset('resources/images/two.jpeg') }}" alt="User">
                <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="{{ Vite::asset('resources/images/three.jpeg') }}" alt="User">
            </div>
            <p class="text-sm font-medium"><span class="text-slate-900 font-bold">12k+</span> people joined this week</p>
        </div>
    </div>

    <div class="lg:w-1/2 mt-16 lg:mt-0 relative">
        <div class="relative w-full max-w-lg mx-auto">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

            <div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-[3rem] p-8 shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-700">
                <div class="absolute top-6 right-8 bg-blue-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-tighter">
                    Live Preview
                </div>
                
                <div class="flex justify-between mb-12">
                    <div class="w-12 h-8 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-md opacity-80 shadow-inner"></div>
                    <div class="text-white/20 font-bold italic tracking-tighter">SecureBank</div>
                </div>
                
                <div class="text-white space-y-1 mb-8">
                    <p class="text-xs uppercase tracking-widest opacity-50">Savings Goal Progress</p>
                    <h2 class="text-4xl font-bold">$25,000.00</h2>
                </div>

                <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden mb-2">
                    <div class="bg-blue-500 h-full w-3/4 rounded-full"></div>
                </div>
                <div class="flex justify-between text-[10px] text-white/40 italic">
                    <span>Target: New Home</span>
                    <span>75% Achieved</span>
                </div>
            </div>

            <div class="absolute -left-12 top-1/2 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-4 animate-bounce-slow border border-slate-100 hidden sm:flex">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Reward Earned</p>
                    <p class="text-sm font-black text-slate-800">+$50.00 Bonus</p>
                </div>
            </div>

            <div class="absolute -right-8 -bottom-8 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 hidden md:block">
                <p class="text-xs font-bold text-slate-400 mb-2 uppercase">Spending Trends</p>
                <div class="flex items-end gap-1 h-12">
                    <div class="w-2 bg-blue-100 h-6 rounded-t"></div>
                    <div class="w-2 bg-blue-200 h-8 rounded-t"></div>
                    <div class="w-2 bg-blue-500 h-12 rounded-t"></div>
                    <div class="w-2 bg-blue-400 h-10 rounded-t"></div>
                    <div class="w-2 bg-blue-600 h-12 rounded-t"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="py-12 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <p class="text-center text-sm font-semibold text-slate-400 uppercase tracking-widest mb-8">Trusted by Industry Leaders</p>
        <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-40 grayscale">
            <span class="text-2xl font-bold tracking-tighter">FORBES</span>
            <span class="text-2xl font-bold tracking-tighter">TECHCRUNCH</span>
            <span class="text-2xl font-bold tracking-tighter">BLOOMBERG</span>
            <span class="text-2xl font-bold tracking-tighter">THE WSJ</span>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="max-w-xl">
                <h2 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 leading-none">Built for the modern <br>financial workflow.</h2>
            </div>
            <p class="text-slate-500 text-lg max-w-xs">Everything you need to manage, save, and grow your wealth in one place.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8 bg-slate-50 rounded-[2.5rem] p-10 border border-slate-100 relative overflow-hidden group">
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold text-slate-900 mb-4">Smart Savings Vaults</h3>
                    <p class="text-slate-600 max-w-sm mb-8">Organize your money into custom vaults. Set goals, track progress, and earn 4.5% APY automatically.</p>
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 flex items-center gap-2 group-hover:gap-4 transition-all">
                        Start Saving <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <div class="absolute right-[-10%] bottom-[-10%] w-1/2 opacity-20 group-hover:opacity-40 transition-opacity">
                    <svg class="w-full h-full text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45L18.8 19H5.2L12 5.45z"/></svg>
                </div>
            </div>
            <div class="md:col-span-4 bg-blue-600 rounded-[2.5rem] p-10 text-white flex flex-col justify-between shadow-xl shadow-blue-100">
                <svg class="w-12 h-12 mb-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <div>
                    <h3 class="text-2xl font-bold mb-2">Instant Wire</h3>
                    <p class="text-blue-100 text-sm">Send funds globally in under 60 seconds with zero network fees.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-slate-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div>
                <h2 class="text-4xl md:text-6xl font-black text-white leading-tight">Your security is <br><span class="text-blue-500">non-negotiable.</span></h2>
                <div class="mt-12 space-y-8">
                    <div class="flex gap-6">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Biometric Protection</h4>
                            <p class="text-slate-400">FaceID and fingerprint authentication required for every major transaction.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Bank-Grade Encryption</h4>
                            <p class="text-slate-400">Military-grade AES-256 encryption keeps your financial data invisible to the world.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative flex justify-center">
                <div class="w-80 h-80 bg-blue-600/10 rounded-full flex items-center justify-center animate-pulse">
                    <div class="w-60 h-60 bg-blue-600/20 rounded-full flex items-center justify-center">
                         <div class="w-40 h-40 bg-blue-500 rounded-full shadow-[0_0_60px_rgba(59,130,246,0.5)] flex items-center justify-center">
                            <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.9L10 1.5l7.834 3.4a1 1 0 01.666.927v4.265a13.13 13.13 0 01-2.558 7.824l-.154.192A1 1 0 0115.154 19l-4.5-3.5a1 1 0 01-.654-.707L10 12.5l-.654 2.293a1 1 0 01-.654.707l-4.5 3.5a1 1 0 01-.646.208 1 1 0 01-.812-1.584l.154-.192a13.13 13.13 0 01-2.558-7.824V5.827a1 1 0 01.666-.927z" clip-rule="evenodd"/></svg>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-900 text-white border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 text-center">
        <div>
            <div class="text-4xl font-black mb-2">$50B+</div>
            <div class="text-slate-500 text-sm uppercase tracking-widest font-bold">Processed Yearly</div>
        </div>
        <div>
            <div class="text-4xl font-black mb-2">12M+</div>
            <div class="text-slate-500 text-sm uppercase tracking-widest font-bold">Global Users</div>
        </div>
        <div>
            <div class="text-4xl font-black mb-2">99.9%</div>
            <div class="text-slate-500 text-sm uppercase tracking-widest font-bold">Uptime Security</div>
        </div>
        <div>
            <div class="text-4xl font-black mb-2">4.9/5</div>
            <div class="text-slate-500 text-sm uppercase tracking-widest font-bold">App Store Rating</div>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <div class="bg-blue-600 rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden shadow-2xl shadow-blue-200">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500 rounded-full opacity-50"></div>
            <h2 class="text-4xl md:text-6xl font-black text-white mb-8 relative z-10 leading-tight">Ready to take control <br>of your future?</h2>
            <div class="relative z-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="px-10 py-5 bg-white text-blue-600 rounded-2xl font-bold shadow-lg hover:bg-slate-50 transition-all">Get Started Now</a>
                <a href="#" class="px-10 py-5 bg-blue-700 text-white rounded-2xl font-bold hover:bg-blue-800 transition-all">Contact Sales</a>
            </div>
        </div>
    </div>
</section>



<a href="https://wa.me/1234567890" target="_blank" class="fixed bottom-8 right-8 z-50 group">
    <div class="flex items-center gap-3">
        <span class="opacity-0 group-hover:opacity-100 transition-opacity bg-slate-900 text-white text-xs font-black py-2 px-4 rounded-xl shadow-xl uppercase tracking-widest">
            Chat with us
        </span>
        <div class="bg-[#25D366] p-4 rounded-2xl shadow-2xl shadow-emerald-200 transform group-hover:scale-110 group-active:scale-95 transition-all">
            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.658 1.43 5.711 1.431h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </div>
    </div>
</a>
@endsection