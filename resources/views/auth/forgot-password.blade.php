@extends('layouts.app')

@section('content')
<div class="py-16 px-4">
    <div class="max-w-xl mx-auto">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-400 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Reset Password</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Enter your email address to receive an instant password reset link</p>
            </div>

            @if (session('status'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-xl p-4 mb-6 text-xs font-semibold">
                    <i class="fa-solid fa-circle-check me-1"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-envelope text-slate-500 absolute left-4"></i>
                        <input type="email" name="email" placeholder="name@example.com" required autofocus
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Send Password Reset Link
                </button>
            </form>

            <div class="text-center mt-8 pt-6 border-t border-slate-800">
                <a href="{{ route('login') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center justify-center gap-1">
                    <i class="fa-solid fa-arrow-left"></i> Return to Sign In
                </a>
            </div>
        </div>
    </div>
</div>
@endsection