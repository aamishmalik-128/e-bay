@extends('layouts.rider')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{ status: '{{ $order->order_status }}' }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Delivery Task Progress</h1>
            <p class="text-xs text-slate-400 mt-1">Update fulfillment status and upload doorstep delivery photo proof.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('rider.broadcast.view', $order) }}" class="px-4 py-2 bg-sky-500/10 border border-sky-500/30 text-sky-400 font-bold text-xs rounded-xl hover:bg-sky-500/20 transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-location-crosshairs"></i> Live GPS Broadcaster
            </a>
            <a href="{{ route('rider.dashboard') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <!-- Status Step Banner -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-heading font-bold text-white text-base">Fulfillment Status Checklist</h3>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/20">
                Order #{{ $order->order_number }}
            </span>
        </div>

        <div class="grid grid-cols-3 gap-3 text-center text-xs">
            <div class="p-3 rounded-2xl border transition-all {{ in_array($order->order_status, ['picked_up', 'on_the_way', 'delivered']) ? 'bg-sky-500/15 border-sky-500 text-sky-400 font-bold' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                <i class="fa-solid fa-box-archive text-base mb-1 block"></i>
                1. Item Picked Up
            </div>
            <div class="p-3 rounded-2xl border transition-all {{ in_array($order->order_status, ['on_the_way', 'delivered']) ? 'bg-indigo-500/15 border-indigo-500 text-indigo-400 font-bold' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                <i class="fa-solid fa-motorcycle text-base mb-1 block"></i>
                2. On The Way
            </div>
            <div class="p-3 rounded-2xl border transition-all {{ $order->order_status === 'delivered' ? 'bg-emerald-500/15 border-emerald-500 text-emerald-400 font-bold' : 'bg-slate-950 border-slate-800 text-slate-500' }}">
                <i class="fa-solid fa-house-circle-check text-base mb-1 block"></i>
                3. Delivered
            </div>
        </div>
    </div>

    <!-- Addresses Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Merchant Pickup -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 shadow-xl">
            <div class="flex items-center gap-2 text-xs font-bold uppercase text-sky-400">
                <i class="fa-solid fa-store"></i> Merchant Store Pickup Address
            </div>
            <h3 class="font-bold text-white text-base">{{ $order->store ? $order->store->name : 'Merchant Store' }}</h3>
            <p class="text-xs text-slate-300 leading-relaxed">{{ $order->store->address ?? 'Store Operating Hours Active' }}</p>
            <p class="text-xs text-slate-400">Phone: <strong class="text-white">{{ $order->store->phone ?? 'Registered Seller' }}</strong></p>
        </div>

        <!-- Customer Dropoff -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 shadow-xl">
            <div class="flex items-center gap-2 text-xs font-bold uppercase text-emerald-400">
                <i class="fa-solid fa-location-dot"></i> Customer Doorstep Dropoff
            </div>
            <h3 class="font-bold text-white text-base">{{ $order->buyer ? $order->buyer->name : 'Customer' }}</h3>
            <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">{{ $order->shipping_address }}</p>
        </div>

    </div>

    <!-- Update Status Form -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-xl">
        <h3 class="font-heading font-bold text-white text-lg border-b border-slate-800 pb-3">Update Delivery Status</h3>

        <form action="{{ route('rider.delivery.status', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-2">Select Next Status Step:</label>
                <select name="order_status" x-model="status" required class="w-full bg-slate-950 border border-slate-800 text-white font-bold text-xs rounded-xl px-4 py-3 focus:outline-none focus:border-amber-500">
                    <option value="on_the_way" {{ $order->order_status == 'on_the_way' ? 'selected' : '' }}>🛵 On The Way to Doorstep</option>
                    <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>✅ Delivered (Requires Photo Proof)</option>
                </select>
            </div>

            <!-- Photo Proof Upload Field (Shows when delivered selected) -->
            <div x-show="status === 'delivered'" x-transition class="space-y-3 bg-slate-950 border border-emerald-500/30 rounded-2xl p-5">
                <label class="block text-xs font-bold uppercase text-emerald-400">
                    Upload Doorstep Photo Proof <span class="text-rose-400">*</span>
                </label>
                <p class="text-xs text-slate-400">Take a clear picture of the delivered package at the customer's door.</p>
                <input type="file" name="proof_photo" accept="image/*" class="block w-full text-xs text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-500/10 file:text-emerald-400 hover:file:bg-emerald-500/20">
            </div>

            <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-slate-950 font-black text-xs uppercase tracking-wider rounded-2xl transition-all shadow-xl shadow-amber-500/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check"></i> Save & Confirm Delivery Update
            </button>
        </form>
    </div>

</div>
@endsection
