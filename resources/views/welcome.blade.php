@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative py-16 lg:py-24 overflow-hidden border-b border-slate-800/80">
    <div class="absolute inset-0 bg-gradient-to-b from-sky-500/10 via-transparent to-transparent pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Text -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 text-xs font-semibold">
                    <i class="fa-solid fa-shield-check"></i> Verified Multi-Vendor Network
                </div>
                <h1 class="font-heading font-black text-4xl sm:text-5xl lg:text-6xl tracking-tight text-white leading-tight">
                    Buy & Sell Products <br>
                    <span class="bg-gradient-to-r from-sky-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">From Verified Vendors</span>
                </h1>
                <p class="text-slate-400 text-base sm:text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Discover top tech items, fashion, automotive parts, and rare collectibles with <strong>100% eBay Money Back Guarantee</strong>.
                </p>
                <div class="flex flex-wrap gap-4 justify-center lg:justify-start pt-2">
                    <a href="#deals" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm px-6 py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping"></i> Browse Marketplace
                    </a>
                    <a href="{{ route('register') }}" class="bg-slate-900 border border-slate-800 hover:border-slate-700 text-slate-200 font-semibold text-sm px-6 py-3.5 rounded-xl transition-all flex items-center gap-2">
                        <i class="fa-solid fa-store"></i> Open Vendor Store
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-8 border-t border-slate-800/80 text-xs text-slate-400 max-w-md mx-auto lg:mx-0">
                    <div>
                        <p class="font-heading font-black text-xl text-white">500K+</p>
                        <p>Listings</p>
                    </div>
                    <div>
                        <p class="font-heading font-black text-xl text-sky-400">12,000+</p>
                        <p>Stores</p>
                    </div>
                    <div>
                        <p class="font-heading font-black text-xl text-emerald-400">99.9%</p>
                        <p>Satisfaction</p>
                    </div>
                </div>
            </div>

            <!-- Hero Feature Showcase Card -->
            <div class="lg:col-span-5">
                <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-6 shadow-2xl shadow-sky-500/5 relative group">
                    <div class="flex justify-between items-center mb-4">
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check"></i> In Stock
                        </span>
                        <span class="text-xs font-semibold text-sky-400 flex items-center gap-1">
                            <i class="fa-solid fa-truck-fast"></i> Free Express Ship
                        </span>
                    </div>

                    <div class="h-56 bg-slate-950/80 rounded-2xl flex items-center justify-center p-4 mb-4 border border-slate-800/50">
                        <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80" alt="MacBook Pro" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <span class="text-xs text-slate-400">TechVault Store <i class="fa-solid fa-circle-check text-sky-400"></i></span>
                            <h3 class="font-bold text-white text-lg">Apple MacBook Pro 16" M3 Max</h3>
                            <p class="text-xs text-slate-400">36GB RAM | 1TB SSD | Space Black</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500">Special Price</p>
                            <p class="font-heading font-black text-2xl text-sky-400">$1,999.00</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="w-10 h-10 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 transition-all" title="Wishlist">
                            <i class="fa-regular fa-heart text-sm"></i>
                        </button>
                        <button class="w-10 h-10 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 transition-all" title="Add to Cart">
                            <i class="fa-solid fa-cart-plus text-sm"></i>
                        </button>
                        <button class="flex-1 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm py-2.5 rounded-xl transition-all shadow-lg shadow-sky-500/20">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Shop Categories -->
<section id="categories" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="font-heading font-black text-2xl text-white">Shop by Category</h2>
                <p class="text-xs text-slate-400 mt-1">Explore top marketplace categories</p>
            </div>
            <a href="#" class="text-xs font-semibold text-sky-400 hover:text-sky-300">View All Categories &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-sky-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-laptop text-2xl text-sky-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Electronics</span>
                <span class="text-[11px] text-slate-500 mt-0.5">142k items</span>
            </a>

            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-purple-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-shoe-prints text-2xl text-purple-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Fashion & Kicks</span>
                <span class="text-[11px] text-slate-500 mt-0.5">89k items</span>
            </a>

            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-amber-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-car text-2xl text-amber-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Motors & Parts</span>
                <span class="text-[11px] text-slate-500 mt-0.5">64k items</span>
            </a>

            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-emerald-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-chess-king text-2xl text-emerald-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Collectibles</span>
                <span class="text-[11px] text-slate-500 mt-0.5">210k items</span>
            </a>

            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-blue-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-couch text-2xl text-blue-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Home & Living</span>
                <span class="text-[11px] text-slate-500 mt-0.5">52k items</span>
            </a>

            <a href="#" class="bg-slate-900/80 border border-slate-800/80 hover:border-pink-500/40 rounded-2xl p-5 text-center flex flex-col items-center justify-center group hover:-translate-y-1 transition-all duration-300">
                <i class="fa-solid fa-gem text-2xl text-pink-400 mb-3 group-hover:scale-110 transition-transform"></i>
                <span class="font-bold text-xs text-white">Luxury Watches</span>
                <span class="text-[11px] text-slate-500 mt-0.5">31k items</span>
            </a>
        </div>
    </div>
</section>

<!-- Trending Product Grid (Tailwind CSS Uniform Cards) -->
<section id="deals" class="py-16 bg-slate-900/30 border-y border-slate-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-end mb-8">
            <div>
                <span class="bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Hot Deals</span>
                <h2 class="font-heading font-black text-2xl text-white mt-2">Featured Products</h2>
            </div>
            <a href="#" class="text-xs font-semibold text-sky-400 hover:text-sky-300">Browse All Listings &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Card 1 -->
            <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-2xl overflow-hidden hover:border-sky-500/40 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col h-full group">
                <div class="h-48 w-full bg-slate-950/60 flex items-center justify-center p-4 relative border-b border-slate-800/50">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&auto=format&fit=crop&q=80" alt="Nike Jordan" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">25% OFF</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="flex items-center gap-1"><span class="text-slate-300 font-medium">KicksKingdom</span> <i class="fa-solid fa-circle-check text-sky-400 text-[11px]"></i></span>
                        <span class="text-amber-400 font-bold flex items-center gap-1"><i class="fa-solid fa-star text-[10px]"></i> 4.9</span>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1 truncate" title="Nike Air Jordan 1 Retro High OG">Nike Air Jordan 1 Retro High OG</h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2 leading-relaxed">Authentic deadstock sneakers with verified origin box.</p>

                    <div class="mt-auto pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-xs text-slate-500 line-through me-1">$220</span>
                            <span class="text-lg font-extrabold text-sky-400 font-heading">$165.00</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Add to Wishlist">
                                <i class="fa-regular fa-heart text-xs"></i>
                            </button>
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                            </button>
                            <button class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                Buy
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-2xl overflow-hidden hover:border-sky-500/40 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col h-full group">
                <div class="h-48 w-full bg-slate-950/60 flex items-center justify-center p-4 relative border-b border-slate-800/50">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&auto=format&fit=crop&q=80" alt="Smart Watch" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 bg-sky-500/20 text-sky-400 border border-sky-500/30 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">TOP RATED</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="flex items-center gap-1"><span class="text-slate-300 font-medium">TechVault Store</span> <i class="fa-solid fa-circle-check text-sky-400 text-[11px]"></i></span>
                        <span class="text-amber-400 font-bold flex items-center gap-1"><i class="fa-solid fa-star text-[10px]"></i> 4.8</span>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1 truncate" title="Minimalist Chronograph Smart Watch">Minimalist Chronograph Smart Watch</h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2 leading-relaxed">Waterproof stainless steel watch with health tracking.</p>

                    <div class="mt-auto pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-lg font-extrabold text-sky-400 font-heading">$280.00</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Add to Wishlist">
                                <i class="fa-regular fa-heart text-xs"></i>
                            </button>
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                            </button>
                            <button class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                Buy
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-2xl overflow-hidden hover:border-sky-500/40 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col h-full group">
                <div class="h-48 w-full bg-slate-950/60 flex items-center justify-center p-4 relative border-b border-slate-800/50">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80" alt="Headphones" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">FREE SHIP</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="flex items-center gap-1"><span class="text-slate-300 font-medium">AudioHub Store</span> <i class="fa-solid fa-circle-check text-sky-400 text-[11px]"></i></span>
                        <span class="text-amber-400 font-bold flex items-center gap-1"><i class="fa-solid fa-star text-[10px]"></i> 5.0</span>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1 truncate" title="Sony WH-1000XM5 Wireless Headphones">Sony WH-1000XM5 Headphones</h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2 leading-relaxed">Industry-leading noise canceling headphones with 30hr battery.</p>

                    <div class="mt-auto pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-xs text-slate-500 line-through me-1">$399</span>
                            <span class="text-lg font-extrabold text-sky-400 font-heading">$299.00</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Add to Wishlist">
                                <i class="fa-regular fa-heart text-xs"></i>
                            </button>
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                            </button>
                            <button class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                Buy
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-2xl overflow-hidden hover:border-sky-500/40 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col h-full group">
                <div class="h-48 w-full bg-slate-950/60 flex items-center justify-center p-4 relative border-b border-slate-800/50">
                    <img src="https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=500&auto=format&fit=crop&q=80" alt="Collectible Figure" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 bg-purple-500/20 text-purple-400 border border-purple-500/30 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">RARE FIND</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="flex items-center gap-1"><span class="text-slate-300 font-medium">PokeMaster Vault</span> <i class="fa-solid fa-circle-check text-sky-400 text-[11px]"></i></span>
                        <span class="text-amber-400 font-bold flex items-center gap-1"><i class="fa-solid fa-star text-[10px]"></i> 4.9</span>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1 truncate" title="Rare Anime Limited Edition Figure">Rare Anime Limited Edition Figure</h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2 leading-relaxed">Authentic Japanese imported collectible figure in sealed box.</p>

                    <div class="mt-auto pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-lg font-extrabold text-sky-400 font-heading">$450.00</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Add to Wishlist">
                                <i class="fa-regular fa-heart text-xs"></i>
                            </button>
                            <button class="w-9 h-9 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                            </button>
                            <button class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                Buy
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Vendor Stores Showcase -->
<section id="vendors" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Verified Vendors</span>
            <h2 class="font-heading font-black text-2xl sm:text-3xl text-white mt-2">Featured Marketplace Stores</h2>
            <p class="text-xs text-slate-400 mt-1">Shop directly from official seller accounts with verified authenticity ratings.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-6 text-center flex flex-col items-center hover:border-sky-500/40 transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-sky-400 text-xl mb-4">
                    <i class="fa-solid fa-laptop"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1 flex items-center gap-1.5">TechVault Store <i class="fa-solid fa-circle-check text-sky-400 text-xs"></i></h3>
                <p class="text-xs text-amber-400 font-bold mb-3"><i class="fa-solid fa-star text-[10px]"></i> 4.9 (18.4k Sales)</p>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed flex-grow">Refurbished laptops, smartphones, and genuine electronics accessories with 1-Year Warranty.</p>
                <a href="#" class="w-full bg-slate-800/80 border border-slate-700/60 hover:bg-slate-800 text-sky-400 font-semibold text-xs py-2.5 rounded-xl transition-all">Visit Storefront &rarr;</a>
            </div>

            <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-6 text-center flex flex-col items-center hover:border-sky-500/40 transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-purple-400 text-xl mb-4">
                    <i class="fa-solid fa-shoe-prints"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1 flex items-center gap-1.5">KicksKingdom <i class="fa-solid fa-circle-check text-sky-400 text-xs"></i></h3>
                <p class="text-xs text-amber-400 font-bold mb-3"><i class="fa-solid fa-star text-[10px]"></i> 5.0 (9.2k Sales)</p>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed flex-grow">Authentic deadstock sneakers, streetwear grails, and vintage designer apparel.</p>
                <a href="#" class="w-full bg-slate-800/80 border border-slate-700/60 hover:bg-slate-800 text-sky-400 font-semibold text-xs py-2.5 rounded-xl transition-all">Visit Storefront &rarr;</a>
            </div>

            <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-6 text-center flex flex-col items-center hover:border-sky-500/40 transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-pink-400 text-xl mb-4">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1 flex items-center gap-1.5">LuxuryTime Vault <i class="fa-solid fa-circle-check text-sky-400 text-xs"></i></h3>
                <p class="text-xs text-amber-400 font-bold mb-3"><i class="fa-solid fa-star text-[10px]"></i> 4.9 (4.1k Sales)</p>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed flex-grow">Certified pre-owned luxury timepieces verified by certified horologists with physical papers.</p>
                <a href="#" class="w-full bg-slate-800/80 border border-slate-700/60 hover:bg-slate-800 text-sky-400 font-semibold text-xs py-2.5 rounded-xl transition-all">Visit Storefront &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Vendor Register Callout -->
<section class="py-8 my-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center md:text-left">
                <span class="bg-amber-500/20 text-amber-300 border border-amber-500/30 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Sell With Us</span>
                <h3 class="font-heading font-black text-2xl sm:text-3xl text-white">Ready to open your vendor store on eBay?</h3>
                <p class="text-slate-400 text-xs sm:text-sm max-w-xl">Open your storefront, list products to millions of active buyers worldwide, and track rider deliveries.</p>
            </div>
            <a href="{{ route('register') }}" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm px-6 py-3.5 rounded-xl transition-all shadow-xl shadow-sky-500/20 whitespace-nowrap">
                Register as Vendor
            </a>
        </div>
    </div>
</section>
@endsection
