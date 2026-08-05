@extends('layouts.app')

@section('content')
<div class="py-16 px-4">
    <div class="max-w-xl mx-auto">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-400 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-user-lock"></i>
                </div>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Sign In to Your Account</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Access your saved items, orders, and vendor dashboard</p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-xl p-4 mb-6 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-envelope text-slate-500 absolute left-4"></i>
                        <input type="email" name="email" placeholder="name@example.com" required autofocus
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-xs font-semibold text-slate-300">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-sky-400 hover:text-sky-300 font-medium">Forgot password?</a>
                    </div>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock text-slate-500 absolute left-4"></i>
                        <input type="password" name="password" placeholder="••••••••" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-sky-500 focus:ring-sky-500/20">
                    <label for="remember" class="ml-2 text-xs text-slate-400">Keep me signed in on this device</label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In to Account
                </button>
            </form>

            <div class="text-center mt-8 pt-6 border-t border-slate-800">
                <p class="text-xs text-slate-400">New to eBay? <a href="{{ route('register') }}" class="font-bold text-sky-400 hover:text-sky-300 ms-1">Create an account</a></p>
            </div>
        </div>
    </div>
</div>
@endsection