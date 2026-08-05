@extends('layouts.app')

@section('content')
<div class="py-16 px-4">
    <div class="max-w-xl mx-auto">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-400 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Set New Password</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Choose a strong password for your eBay account</p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-xl p-4 mb-6 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-envelope text-slate-500 absolute left-4"></i>
                        <input type="email" name="email" value="{{ old('email', $email) }}" required readonly
                               class="w-full bg-slate-950/60 border border-slate-800 text-slate-400 text-sm rounded-xl pl-11 pr-4 py-3">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">New Password</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock text-slate-500 absolute left-4"></i>
                        <input type="password" name="password" placeholder="Minimum 8 characters" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Confirm New Password</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-shield text-slate-500 absolute left-4"></i>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-key"></i> Update Password & Sign In
                </button>
            </form>
        </div>
    </div>
</div>
@endsection