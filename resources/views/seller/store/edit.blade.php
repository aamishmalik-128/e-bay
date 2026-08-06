@extends('layouts.seller')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Title -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Store Profile Setup</h1>
            <p class="text-xs text-slate-400 mt-1">Customize your seller storefront branding, business policies, and operating hours.</p>
        </div>
        @if($store)
            <div class="flex items-center gap-2">
                @if($store->status === 'approved')
                    <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-circle-check me-1"></i> Approved Store
                    </span>
                @elseif($store->status === 'pending')
                    <span class="bg-amber-500/10 text-amber-400 border border-amber-500/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-clock me-1"></i> Pending Verification
                    </span>
                @else
                    <span class="bg-rose-500/10 text-rose-400 border border-rose-500/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-ban me-1"></i> {{ ucfirst($store->status) }}
                    </span>
                @endif
            </div>
        @endif
    </div>

    <!-- Form Card -->
    <form action="{{ route('seller.store.update') }}" method="POST" enctype="multipart/form-data" class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Store Name & Commission Rate -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Store Name <span class="text-rose-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" required placeholder="e.g. Apex Tech & Kicks" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Commission Rate</label>
                <input type="text" value="{{ $store->commission_rate ?? 'Global Default' }}%" disabled 
                       class="w-full bg-slate-950/50 border border-slate-800/80 text-slate-400 rounded-xl px-4 py-3 text-sm cursor-not-allowed">
            </div>
        </div>

        <!-- Store Description -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Store Description</label>
            <textarea name="description" rows="3" placeholder="Tell buyers about your shop, specialties, and background..." 
                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">{{ old('description', $store->description ?? '') }}</textarea>
        </div>

        <!-- Operating Hours & Policy -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Operating Hours</label>
                <input type="text" name="operating_hours" value="{{ old('operating_hours', is_array($store->operating_hours ?? null) ? ($store->operating_hours['schedule'] ?? '') : ($store->operating_hours ?? '')) }}" placeholder="e.g. Mon - Sat: 9:00 AM - 8:00 PM" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Shipping & Return Policy</label>
                <textarea name="policy" rows="3" placeholder="Specify your return window, shipping speeds, warranty details..." 
                          class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">{{ old('policy', $store->policy ?? '') }}</textarea>
            </div>
        </div>

        <!-- Media Uploads (Logo & Banner) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-800">
            
            <!-- Store Logo -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Store Logo (Avatar)</label>
                <div class="flex items-center gap-4">
                    @if($store && $store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="Logo" class="w-16 h-16 rounded-2xl object-cover border border-slate-700">
                    @else
                        <div class="w-16 h-16 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600">
                            <i class="fa-solid fa-image text-2xl"></i>
                        </div>
                    @endif
                    <input type="file" name="logo" accept="image/*" class="text-xs text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                </div>
            </div>

            <!-- Store Banner -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Store Header Banner</label>
                <div class="space-y-2">
                    @if($store && $store->banner)
                        <img src="{{ asset('storage/' . $store->banner) }}" alt="Banner" class="w-full h-16 rounded-2xl object-cover border border-slate-700">
                    @endif
                    <input type="file" name="banner" accept="image/*" class="text-xs text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                </div>
            </div>

        </div>

        <!-- Save Submit Button -->
        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Save Store Settings
            </button>
        </div>

    </form>

</div>
@endsection
