@extends('layouts.app')

@section('content')
<div class="py-16 px-4">
    <div class="max-w-3xl mx-auto space-y-8">

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl p-4 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-2xl p-4 text-xs font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Profile Info Form Card -->
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-800">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-sky-500/50">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-400 font-bold text-xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="font-heading font-bold text-xl text-white">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-400">Manage your personal information and contact options</p>
                </div>
            </div>
            
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Full Name</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-user text-slate-500 absolute left-4"></i>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-envelope text-slate-500 absolute left-4"></i>
                        <input type="email" value="{{ $user->email }}" disabled readonly
                               class="w-full bg-slate-950/60 border border-slate-800 text-slate-400 text-sm rounded-xl pl-11 pr-4 py-3">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1"><i class="fa-solid fa-lock me-1"></i> Email address is verified and cannot be changed.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Phone Number</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-phone text-slate-500 absolute left-4"></i>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Avatar Picture</label>
                    <input type="file" name="avatar" class="w-full bg-slate-950/90 border border-slate-800 text-slate-400 text-xs rounded-xl p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-500/10 file:text-sky-400 hover:file:bg-sky-500/20">
                </div>

                <button type="submit" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-6 py-3 rounded-xl transition-all shadow-lg shadow-sky-500/20 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Save Profile Changes
                </button>
            </form>
        </div>

        <!-- Change Password Form Card -->
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-800">
                <div class="w-12 h-12 rounded-2xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center text-rose-400 text-xl">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <h2 class="font-heading font-bold text-xl text-white">Security Password</h2>
                    <p class="text-xs text-slate-400">Ensure your account is using a long, random password to stay secure</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Current Password</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-key text-slate-500 absolute left-4"></i>
                        <input type="password" name="current_password" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">New Password</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-lock text-slate-500 absolute left-4"></i>
                            <input type="password" name="password" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Confirm New Password</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-shield text-slate-500 absolute left-4"></i>
                            <input type="password" name="password_confirmation" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all">
                        </div>
                    </div>
                </div>

                <button type="submit" class="bg-slate-800/80 border border-slate-700/60 hover:bg-slate-800 text-rose-400 font-bold text-xs px-6 py-3 rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-shield-check"></i> Update Security Password
                </button>
            </form>
        </div>

    </div>
</div>
@endsection