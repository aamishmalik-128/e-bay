@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Header -->
    <div>
        <h1 class="font-heading font-black text-3xl text-white">Escrow Checkout</h1>
        <p class="text-xs text-slate-400 mt-1">Provide your delivery address and confirm escrow payment protection.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        <!-- Shipping & Payment Form (Left 2 Columns) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Delivery Address Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-xl">
                <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-lg text-white">1. Shipping & Contact Details</h3>
                        <p class="text-xs text-slate-400">Where should our delivery riders drop off your order?</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Phone Number <span class="text-rose-400">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}" required placeholder="+1 (555) 000-0000" 
                               class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-sky-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Full Shipping Address <span class="text-rose-400">*</span></label>
                        <textarea name="shipping_address" rows="3" required placeholder="Street address, Apartment/Suite, City, State, ZIP..." 
                                  class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-sky-500">{{ old('shipping_address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Payment Method Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-xl" x-data="{ method: 'escrow' }">
                <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-lg text-white">2. Payment Protection Method</h3>
                        <p class="text-xs text-slate-400">Choose how your funds are securely processed.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <label @click="method = 'escrow'" 
                           :class="method === 'escrow' ? 'bg-emerald-500/15 border-emerald-500 text-white' : 'bg-slate-950/60 border-slate-800 text-slate-400'"
                           class="border rounded-2xl p-4 flex items-center justify-between cursor-pointer transition-all">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="escrow" checked x-model="method" class="text-emerald-500">
                            <div>
                                <h4 class="text-xs font-bold text-white">eBay Escrow Buyer Protection (Recommended)</h4>
                                <p class="text-[11px] text-slate-400">Funds are held safely until you receive and verify the item.</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-shield-check text-emerald-400 text-xl"></i>
                    </label>

                    <label @click="method = 'cod'" 
                           :class="method === 'cod' ? 'bg-emerald-500/15 border-emerald-500 text-white' : 'bg-slate-950/60 border-slate-800 text-slate-400'"
                           class="border rounded-2xl p-4 flex items-center justify-between cursor-pointer transition-all">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="cod" x-model="method" class="text-emerald-500">
                            <div>
                                <h4 class="text-xs font-bold text-white">Cash on Delivery (COD)</h4>
                                <p class="text-[11px] text-slate-400">Pay directly to the delivery rider upon arrival.</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-money-bill-wave text-sky-400 text-xl"></i>
                    </label>
                </div>
            </div>

        </div>

        <!-- Order Summary & Confirm (Right 1 Column) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-6 h-fit shadow-xl">
            <h3 class="font-heading font-bold text-lg text-white border-b border-slate-800 pb-4">Order Items Overview</h3>

            <!-- Itemized List -->
            <div class="space-y-3 divide-y divide-slate-800">
                @foreach($cart as $item)
                    <div class="pt-3 first:pt-0 flex items-center justify-between gap-3 text-xs">
                        <div class="overflow-hidden">
                            <h4 class="font-bold text-white truncate">{{ $item['name'] }}</h4>
                            <span class="text-[10px] text-slate-400">${{ number_format($item['price'], 2) }} &times; {{ $item['quantity'] }}</span>
                        </div>
                        <span class="font-bold text-emerald-400 shrink-0">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Financial Breakdown -->
            <div class="pt-4 border-t border-slate-800 space-y-3 text-xs">
                <div class="flex justify-between text-slate-300">
                    <span>Subtotal</span>
                    <span class="font-bold text-white">${{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between text-slate-400">
                    <span>Express Delivery Fee</span>
                    <span class="font-semibold text-slate-200">${{ number_format($deliveryFee, 2) }}</span>
                </div>

                <div class="pt-3 border-t border-slate-800 flex justify-between text-sm font-bold">
                    <span class="text-white">Total Payment</span>
                    <span class="text-emerald-400 text-xl">${{ number_format($grandTotal, 2) }}</span>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-4 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-slate-950 font-black text-sm uppercase tracking-wider rounded-2xl transition-all shadow-xl shadow-emerald-500/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock"></i> Confirm & Place Order
            </button>

            <div class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1">
                <i class="fa-solid fa-shield-halved text-emerald-400"></i> Protected by eBay Money Back Guarantee
            </div>
        </div>

    </form>

</div>
@endsection
