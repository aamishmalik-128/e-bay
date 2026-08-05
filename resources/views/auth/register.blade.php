@extends('layouts.app')

@section('content')
<div class="py-16 px-4" x-data="{ role: 'Buyer' }">
    <div class="max-w-2xl mx-auto">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl">
            
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-400 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h2 class="font-heading font-black text-2xl sm:text-3xl text-white">Create an Account</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Register as a Buyer, Vendor, or Delivery Rider</p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-xl p-4 mb-6 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Role Selection Cards -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Select Account Type:</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label @click="role = 'Buyer'" 
                               :class="role === 'Buyer' ? 'bg-sky-500/15 border-sky-500 text-white font-bold shadow-lg shadow-sky-500/10' : 'bg-slate-950/60 border-slate-800 text-slate-400 hover:border-slate-700'"
                               class="border rounded-2xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center">
                            <input type="radio" name="role" value="Buyer" x-model="role" class="hidden">
                            <i class="fa-solid fa-bag-shopping text-xl mb-1.5" :class="role === 'Buyer' ? 'text-sky-400' : 'text-slate-500'"></i>
                            <span class="text-xs">Buyer</span>
                        </label>

                        <label @click="role = 'Seller'" 
                               :class="role === 'Seller' ? 'bg-sky-500/15 border-sky-500 text-white font-bold shadow-lg shadow-sky-500/10' : 'bg-slate-950/60 border-slate-800 text-slate-400 hover:border-slate-700'"
                               class="border rounded-2xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center">
                            <input type="radio" name="role" value="Seller" x-model="role" class="hidden">
                            <i class="fa-solid fa-store text-xl mb-1.5" :class="role === 'Seller' ? 'text-sky-400' : 'text-slate-500'"></i>
                            <span class="text-xs">Vendor</span>
                        </label>

                        <label @click="role = 'Delivery Guy'" 
                               :class="role === 'Delivery Guy' ? 'bg-sky-500/15 border-sky-500 text-white font-bold shadow-lg shadow-sky-500/10' : 'bg-slate-950/60 border-slate-800 text-slate-400 hover:border-slate-700'"
                               class="border rounded-2xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center">
                            <input type="radio" name="role" value="Delivery Guy" x-model="role" class="hidden">
                            <i class="fa-solid fa-motorcycle text-xl mb-1.5" :class="role === 'Delivery Guy' ? 'text-sky-400' : 'text-slate-500'"></i>
                            <span class="text-xs">Rider</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Full Name</label>
                        <div class="relative flex items-center">
                            <i class="fa-regular fa-user text-slate-500 absolute left-4"></i>
                            <input type="text" name="name" placeholder="John Doe" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Phone Number</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-phone text-slate-500 absolute left-4"></i>
                            <input type="text" name="phone" placeholder="+1 (555) 000-0000" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                        </div>
                    </div>
                </div>

                <!-- Vendor Store Name conditional input -->
                <div x-show="role === 'Seller'" x-transition>
                    <label class="block text-xs font-semibold text-sky-400 mb-2">Store / Vendor Name</label>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-store text-sky-400 absolute left-4"></i>
                        <input type="text" name="store_name" placeholder="e.g. TechVault Store"
                               class="w-full bg-slate-950/90 border border-sky-500/40 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">Email Address</label>
                    <div class="relative flex items-center">
                        <i class="fa-regular fa-envelope text-slate-500 absolute left-4"></i>
                        <input type="email" name="email" placeholder="john@example.com" required
                               class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Password</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-lock text-slate-500 absolute left-4"></i>
                            <input type="password" name="password" placeholder="••••••••" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Confirm Password</label>
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-shield text-slate-500 absolute left-4"></i>
                            <input type="password" name="password_confirmation" placeholder="••••••••" required
                                   class="w-full bg-slate-950/90 border border-slate-800 text-slate-100 text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 transition-all placeholder:text-slate-600">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-check"></i> Complete Registration
                </button>
            </form>

            <div class="text-center mt-8 pt-6 border-t border-slate-800">
                <p class="text-xs text-slate-400">Already have an eBay account? <a href="{{ route('login') }}" class="font-bold text-sky-400 hover:text-sky-300 ms-1">Sign In</a></p>
            </div>
        </div>
    </div>
</div>
@endsection