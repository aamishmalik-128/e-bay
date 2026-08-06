@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Title & Search Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Marketplace Catalog</h1>
            <p class="text-xs text-slate-400 mt-1">Discover verified products from independent vendors worldwide.</p>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-xl">
        <form action="{{ route('catalog.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Search Query -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass text-slate-500 absolute left-4 top-3.5 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." 
                       class="w-full bg-slate-950 border border-slate-800 text-white text-xs rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Category Filter -->
            <div>
                <select name="category" class="w-full bg-slate-950 border border-slate-800 text-slate-300 text-xs rounded-xl px-4 py-2.5 focus:outline-none focus:border-sky-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Min / Max Price Inputs -->
            <div class="flex gap-2">
                <input type="number" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="Min $" 
                       class="w-1/2 bg-slate-950 border border-slate-800 text-white text-xs rounded-xl px-3 py-2.5 focus:outline-none focus:border-sky-500">
                <input type="number" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="Max $" 
                       class="w-1/2 bg-slate-950 border border-slate-800 text-white text-xs rounded-xl px-3 py-2.5 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Submit Filter Button -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-md shadow-sky-500/20">
                    Filter Results
                </button>
                @if(request()->anyFilled(['search', 'category', 'min_price', 'max_price']))
                    <a href="{{ route('catalog.index') }}" class="px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-400 hover:text-white rounded-xl text-xs flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Products Grid (Sleek Compact Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl overflow-hidden flex flex-col hover:border-sky-500/40 transition-all duration-300 shadow-xl">
                
                <!-- Image Container (Reduced Height h-36) -->
                <div class="h-36 bg-slate-950 flex items-center justify-center p-2.5 relative overflow-hidden group">
                    <a href="{{ route('catalog.show', $product->slug) }}" class="w-full h-full flex items-center justify-center">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-700">
                                <i class="fa-solid fa-box-open text-2xl"></i>
                            </div>
                        @endif
                    </a>

                    @if($product->category)
                        <span class="absolute top-2 left-2 bg-sky-500/20 text-sky-400 border border-sky-500/30 text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>

                <!-- Details Box (Compact p-3) -->
                <div class="p-3 flex flex-col flex-1 justify-between space-y-2">
                    <div>
                        <div class="flex items-center justify-between text-xs text-slate-400 mb-0.5">
                            <span class="flex items-center gap-1 text-[10px]">
                                <span class="text-slate-300 font-medium truncate max-w-[110px]">{{ $product->store->name ?? 'Vendor' }}</span>
                                <i class="fa-solid fa-circle-check text-sky-400 text-[9px]"></i>
                            </span>
                            <span class="text-amber-400 font-bold text-[10px] flex items-center gap-0.5">
                                <i class="fa-solid fa-star text-[8px]"></i> 5.0
                            </span>
                        </div>
                        <h3 class="font-bold text-white text-xs truncate" title="{{ $product->name }}">
                            <a href="{{ route('catalog.show', $product->slug) }}" class="hover:text-sky-400 transition-colors">
                                {{ $product->name }}
                            </a>
                        </h3>
                    </div>

                    <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between gap-1.5">
                        <div>
                            <span class="text-sm font-black text-emerald-400 font-heading">${{ number_format($product->base_price, 2) }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            @auth
                                <form action="{{ route('wishlist.toggle') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="w-8 h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-rose-400 hover:border-rose-500/40 hover:bg-rose-500/10 transition-all" title="Wishlist">
                                        <i class="fa-regular fa-heart text-xs"></i>
                                    </button>
                                </form>
                            @endauth

                            <form action="{{ route('cart.add') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-center text-slate-300 hover:text-sky-400 hover:border-sky-500/40 hover:bg-sky-500/10 transition-all" title="Add to Cart">
                                    <i class="fa-solid fa-cart-plus text-xs"></i>
                                </button>
                            </form>

                            <a href="{{ route('catalog.show', $product->slug) }}" class="bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs px-3.5 py-1.5 rounded-xl transition-all shadow-md shadow-sky-500/20">
                                Buy
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500 text-xs">
                <i class="fa-solid fa-box-open text-5xl mb-3 block text-slate-700"></i>
                No products match your search or filter criteria.
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="mt-6">
        {{ $products->appends(request()->query())->links() }}
    </div>

</div>
@endsection
