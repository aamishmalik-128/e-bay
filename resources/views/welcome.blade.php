@extends('layouts.app')

@section('content')
<div class="space-y-16 py-8">

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 border border-slate-800/80 p-6 sm:p-14 shadow-2xl">
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -top-20 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-semibold">
                    <i class="fa-solid fa-shield-halved text-emerald-400"></i> 100% Escrow Protected Shopping
                </div>

                <h1 class="font-heading font-black text-3xl sm:text-6xl text-white tracking-tight leading-tight">
                    Shop Verified Vendors. <span class="bg-gradient-to-r from-sky-400 to-indigo-400 bg-clip-text text-transparent">Direct & Secure.</span>
                </h1>

                <p class="text-slate-300 text-xs sm:text-base leading-relaxed">
                    Discover thousands of verified products from independent sellers worldwide. Payment is held safely in escrow until your order is delivered.
                </p>

                <!-- Search Bar -->
                <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 pt-2">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass text-slate-500 absolute left-4 top-4 text-sm"></i>
                        <input type="text" name="search" placeholder="Search electronics, fashion, collectibles, sneakers..." 
                               class="w-full bg-slate-950/80 border border-slate-800 text-white rounded-2xl pl-11 pr-4 py-3.5 text-sm focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 shadow-inner">
                    </div>
                    <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm rounded-2xl transition-all shadow-lg shadow-sky-500/20 whitespace-nowrap">
                        Search Catalog
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-heading font-black text-xl sm:text-2xl text-white">Explore Categories</h2>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Browse products grouped by verified categories.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300">
                View All Categories &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 sm:gap-4">
            @forelse($categories as $cat)
                <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" 
                   class="bg-slate-900/90 border border-slate-800/80 rounded-2xl p-3 sm:p-4 text-center group hover:border-sky-500/40 hover:bg-slate-800/60 transition-all flex flex-col items-center justify-center space-y-2 sm:space-y-3">
                    @if($cat->image)
                        <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover">
                    @else
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center text-lg sm:text-xl group-hover:scale-110 transition-all">
                            <i class="fa-solid fa-shapes"></i>
                        </div>
                    @endif
                    <span class="font-heading font-bold text-[11px] sm:text-xs text-slate-200 group-hover:text-white line-clamp-1">{{ $cat->name }}</span>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-slate-500 text-xs">
                    No categories configured yet.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-heading font-black text-xl sm:text-2xl text-white">Featured Marketplace Arrivals</h2>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Top rated items from verified independent stores.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300">
                Explore Full Catalog &rarr;
            </a>
        </div>

        <!-- 2 Cards Side-by-Side on Mobile (grid-cols-2), slightly larger height h-40 on mobile -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
            @forelse($featuredProducts as $product)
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
                                @auth
                                    <form action="{{ route('wishlist.toggle') }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Save to Wishlist">
                                            <i class="fa-regular fa-heart text-[10px] sm:text-xs"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" onclick="event.stopPropagation()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Sign In to Save Wishlist">
                                        <i class="fa-regular fa-heart text-[10px] sm:text-xs"></i>
                                    </a>
                                @endauth

                                <form action="{{ route('cart.add') }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                        <i class="fa-solid fa-cart-plus text-[10px] sm:text-xs"></i>
                                    </button>
                                </form>

                                <a href="{{ route('catalog.show', $product->slug) }}" onclick="event.stopPropagation()" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-[10px] sm:text-xs px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                    Buy
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-500 text-xs">
                    No featured products available at this time.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Trust Badges Bar -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-white text-sm">eBay Escrow Guarantee</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Your payment is safely held until delivery is confirmed.</p>
                </div>
            </div>

            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-white text-sm">Verified Rider Network</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Express doorstep fulfillment with real-time tracking.</p>
                </div>
            </div>

            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-store"></i>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-white text-sm">Independent Sellers</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Support verified independent merchant storefronts.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
