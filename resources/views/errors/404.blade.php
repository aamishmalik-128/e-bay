@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-20 text-center">
    <div class="max-w-xl mx-auto bg-slate-900/90 border border-slate-800 rounded-3xl p-10 shadow-2xl space-y-6">
        
        <!-- Robot Mascot Illustration -->
        <div class="w-28 h-28 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto text-sky-400 text-6xl shadow-xl shadow-sky-500/10 animate-bounce">
            <i class="fa-solid fa-robot"></i>
        </div>

        <div class="space-y-2">
            <h1 class="font-heading font-black text-6xl text-white tracking-tight">404</h1>
            <h2 class="font-heading font-bold text-xl text-sky-400">Beep Boop! Page Not Found</h2>
            <p class="text-xs text-slate-400 leading-relaxed max-w-md mx-auto">
                Our robot helper couldn't find the page you are looking for. It might have been moved or removed from our marketplace.
            </p>
        </div>

        <div class="pt-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs uppercase tracking-wider rounded-2xl transition-all shadow-xl shadow-sky-500/20">
                <i class="fa-solid fa-house"></i> Return to Homepage
            </a>
        </div>

    </div>
</div>
@endsection
