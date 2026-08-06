@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Your Saved Wishlist</h1>
            <p class="text-xs text-slate-400 mt-1">Keep track of items you want to purchase later.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300">
            Browse Catalog &rarr;
        </a>
    </div>

    @if($wishlists->count() > 0)
        <!-- Sleek Compact 2-Column Mobile / 4-Column Desktop Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach($wishlists as $wish)
                @php $product = $wish->product; @endphp
                @if($product)
                    <div onclick="window.location.href='{{ route('catalog.show', $product->slug) }}'" 
                         class="bg-slate-900/80 border border-slate-800/80 rounded-2xl overflow-hidden flex flex-col hover:border-sky-500/40 transition-all duration-300 shadow-xl cursor-pointer group">
                        
                        <!-- Image Container (h-40 on mobile, h-36 on desktop) -->
                        <div class="h-40 sm:h-36 bg-slate-950 flex items-center justify-center p-2 sm:p-2.5 relative overflow-hidden">
                            @if($product->main_image)
                                <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-700">
                                    <i class="fa-solid fa-box-open text-2xl"></i>
                                </div>
                            @endif

                            @if($product->category)
                                <span class="absolute top-2 left-2 bg-sky-500/20 text-sky-400 border border-sky-500/30 text-[8px] sm:text-[9px] font-extrabold px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Details Box -->
                        <div class="p-2.5 sm:p-3 flex flex-col flex-1 justify-between space-y-2">
                            <div>
                                <div class="flex items-center justify-between text-xs text-slate-400 mb-0.5">
                                    <span class="flex items-center gap-1 text-[9px] sm:text-[10px]">
                                        <span class="text-slate-300 font-medium truncate max-w-[70px] sm:max-w-[110px]">{{ $product->store->name ?? 'Vendor' }}</span>
                                        <i class="fa-solid fa-circle-check text-sky-400 text-[8px] sm:text-[9px]"></i>
                                    </span>
                                    <span class="text-amber-400 font-bold text-[9px] sm:text-[10px] flex items-center gap-0.5">
                                        <i class="fa-solid fa-star text-[7px] sm:text-[8px]"></i> 5.0
                                    </span>
                                </div>
                                <h3 class="font-bold text-white text-[11px] sm:text-xs truncate group-hover:text-sky-400 transition-colors" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h3>
                            </div>

                            <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between gap-1" onclick="event.stopPropagation()">
                                <div>
                                    <span class="text-xs sm:text-sm font-black text-emerald-400 font-heading">${{ number_format($product->base_price, 2) }}</span>
                                </div>
                                <div class="flex items-center gap-1 sm:gap-1.5">
                                    <!-- Remove from Wishlist -->
                                    <form action="{{ route('wishlist.toggle') }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center text-rose-400 hover:bg-rose-500 hover:text-white transition-all" title="Remove from Wishlist">
                                            <i class="fa-solid fa-trash-can text-[10px] sm:text-xs"></i>
                                        </button>
                                    </form>

                                    <!-- Add to Cart -->
                                    <form action="{{ route('cart.add') }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                            <i class="fa-solid fa-cart-plus text-[10px] sm:text-xs"></i>
                                        </button>
                                    </form>

                                    <!-- Buy Button -->
                                    <a href="{{ route('catalog.show', $product->slug) }}" onclick="event.stopPropagation()" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-[10px] sm:text-xs px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                        Buy
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-16 text-center space-y-4 shadow-xl">
            <div class="w-20 h-20 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 text-3xl mx-auto">
                <i class="fa-solid fa-heart text-rose-500"></i>
            </div>
            <h3 class="font-heading font-black text-xl text-white">Your Wishlist is Empty</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto">Explore products in our catalog and click the heart icon to save them here.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-sky-500 to-indigo-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-sky-500/20">
                Explore Catalog &rarr;
            </a>
        </div>
    @endif

</div>
@endsection
