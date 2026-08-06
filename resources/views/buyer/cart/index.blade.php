@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Header -->
    <div>
        <h1 class="font-heading font-black text-3xl text-white">Your Shopping Cart</h1>
        <p class="text-xs text-slate-400 mt-1">Review items in your cart before proceeding to escrow protected checkout.</p>
    </div>

    @if(!empty($cart) && count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Cart Items List (Left 2 Columns) -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart as $key => $item)
                    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xl">
                        
                        <!-- Item Details -->
                        <div class="flex items-center gap-4 flex-1">
                            @if(!empty($item['image']))
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-700 shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-700 shrink-0">
                                    <i class="fa-solid fa-box text-2xl"></i>
                                </div>
                            @endif

                            <div class="space-y-1">
                                <span class="text-[10px] uppercase font-bold text-sky-400"><i class="fa-solid fa-store me-1"></i> {{ $item['store_name'] ?? 'Vendor' }}</span>
                                <a href="{{ route('catalog.show', $item['product_id']) }}" class="block font-heading font-bold text-sm text-white hover:text-sky-400 transition-colors line-clamp-1">
                                    {{ $item['name'] }}
                                </a>
                                @if(!empty($item['variant_name']))
                                    <span class="inline-block text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded-full font-semibold">Variant: {{ $item['variant_name'] }}</span>
                                @endif
                                <span class="font-bold text-emerald-400 text-sm block sm:hidden">${{ number_format($item['price'], 2) }}</span>
                            </div>
                        </div>

                        <!-- Price, Quantity Form & Remove -->
                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-800">
                            <span class="font-heading font-bold text-emerald-400 text-base hidden sm:block">${{ number_format($item['price'], 2) }}</span>

                            <!-- Quantity Form -->
                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="cart_key" value="{{ $key }}">
                                <input type="number" name="quantity" min="1" value="{{ $item['quantity'] }}" onchange="this.form.submit()" 
                                       class="w-16 bg-slate-950 border border-slate-800 text-white font-bold text-xs rounded-xl px-2 py-1.5 text-center focus:outline-none focus:border-sky-500">
                            </form>

                            <!-- Remove Form -->
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="cart_key" value="{{ $key }}">
                                <button type="submit" class="p-2 text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all" title="Remove item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Order Summary Sidebar (Right 1 Column) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-6 h-fit shadow-xl">
                <h3 class="font-heading font-bold text-lg text-white border-b border-slate-800 pb-4">Order Summary</h3>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between text-slate-300">
                        <span>Items Subtotal</span>
                        <span class="font-bold text-white">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="flex justify-between text-slate-400">
                        <span>Estimated Express Shipping</span>
                        <span class="font-semibold text-slate-200">$5.00</span>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex justify-between text-sm font-bold">
                        <span class="text-white">Total Amount</span>
                        <span class="text-emerald-400 text-lg">${{ number_format($subtotal + 5.00, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full py-4 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-slate-950 font-black text-sm uppercase tracking-wider rounded-2xl transition-all shadow-xl shadow-emerald-500/20 flex items-center justify-center gap-2">
                    <span>Proceed to Checkout</span> <i class="fa-solid fa-arrow-right"></i>
                </a>

                <div class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1.5 pt-2">
                    <i class="fa-solid fa-shield-check text-emerald-400"></i> Protected by eBay Money Back Guarantee
                </div>
            </div>

        </div>
    @else
        <!-- Empty Cart State -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-16 text-center space-y-4 shadow-xl">
            <div class="w-20 h-20 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 text-3xl mx-auto">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h3 class="font-heading font-black text-xl text-white">Your Shopping Cart is Empty</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto">Explore thousands of verified products from independent merchant storefronts.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-sky-500 to-indigo-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-sky-500/20">
                Explore Marketplace Catalog &rarr;
            </a>
        </div>
    @endif

</div>
@endsection
