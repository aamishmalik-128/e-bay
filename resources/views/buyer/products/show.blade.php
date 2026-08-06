@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-12" x-data="{ selectedVariant: null, activeImg: '{{ $product->main_image ?? '' }}' }">

    <!-- Product Overview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        <!-- Left Column: Image Gallery -->
        <div class="space-y-4">
            <div class="aspect-square bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden flex items-center justify-center relative shadow-2xl">
                @if($product->main_image)
                    <img :src="activeImg || '{{ $product->main_image }}'" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-300">
                @else
                    <div class="text-slate-700 flex flex-col items-center gap-2">
                        <i class="fa-solid fa-box-open text-6xl"></i>
                        <span class="text-xs">No image available</span>
                    </div>
                @endif
            </div>

            <!-- Image Thumbnails -->
            @if($product->image_urls && count($product->image_urls) > 1)
                <div class="flex gap-3 overflow-x-auto pb-2 no-scrollbar">
                    @foreach($product->image_urls as $img)
                        <button type="button" @click="activeImg = '{{ $img }}'" 
                                class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shrink-0 hover:border-sky-500 transition-all">
                            <img src="{{ $img }}" alt="Thumbnail" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Column: Details & Add to Cart -->
        <div class="space-y-6">

            <!-- Category & Vendor Badge -->
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-sky-400">{{ $product->category->name ?? 'Category' }}</span>
                @if($product->store)
                    <a href="#" class="px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-xs font-bold text-slate-300 flex items-center gap-1.5 hover:border-slate-700">
                        <i class="fa-solid fa-store text-emerald-400"></i> {{ $product->store->name }}
                    </a>
                @endif
            </div>

            <!-- Product Title -->
            <h1 class="font-heading font-black text-3xl text-white leading-tight">{{ $product->name }}</h1>

            <!-- SKU & Rating -->
            <div class="flex items-center gap-4 text-xs text-slate-400 border-b border-slate-800 pb-4">
                <span>SKU: <strong class="font-mono text-slate-200">{{ $product->sku }}</strong></span>
                <span>&bull;</span>
                <div class="flex items-center gap-1 text-amber-400">
                    <i class="fa-solid fa-star"></i>
                    <span class="font-bold text-white me-1">
                        {{ $product->reviews->avg('rating') ? number_format($product->reviews->avg('rating'), 1) : '5.0' }}
                    </span>
                    <span class="text-slate-400">({{ $product->reviews->count() }} reviews)</span>
                </div>
            </div>

            <!-- Price & Stock Status -->
            <div class="flex items-center justify-between bg-slate-900/60 border border-slate-800 p-5 rounded-2xl">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Unit Price</span>
                    <span class="font-heading font-black text-3xl text-emerald-400">${{ number_format($product->base_price, 2) }}</span>
                </div>
                <div>
                    @if($product->stock > 0)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <i class="fa-solid fa-circle-check me-1"></i> In Stock ({{ $product->stock }})
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                            Out of Stock
                        </span>
                    @endif
                </div>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Variants Selection if any -->
                @if($product->variants && count($product->variants) > 0)
                    <div class="space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300">Select Option / Variant:</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($product->variants as $variant)
                                <label @click="selectedVariant = '{{ $variant->id }}'" 
                                       :class="selectedVariant == '{{ $variant->id }}' ? 'border-sky-500 bg-sky-500/15 text-white shadow-lg' : 'border-slate-800 bg-slate-900 text-slate-300 hover:border-slate-700'"
                                       class="border rounded-2xl p-3 cursor-pointer text-center transition-all">
                                    <input type="radio" name="product_variant_id" value="{{ $variant->id }}" x-model="selectedVariant" class="hidden">
                                    <span class="block text-xs font-bold">{{ $variant->name }}</span>
                                    @if($variant->additional_price > 0)
                                        <span class="block text-[10px] text-emerald-400">+${{ number_format($variant->additional_price, 2) }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity & Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="w-32 flex items-center bg-slate-900 border border-slate-800 rounded-2xl px-3 py-2">
                        <label class="text-xs text-slate-400 me-2 font-semibold">Qty:</label>
                        <input type="number" name="quantity" min="1" max="{{ max(1, $product->stock) }}" value="1" 
                               class="w-full bg-transparent text-white font-bold text-sm focus:outline-none text-center">
                    </div>

                    <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }} 
                            class="flex-1 py-3.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm rounded-2xl transition-all shadow-xl shadow-sky-500/20 disabled:opacity-50 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-shopping"></i> Add to Shopping Cart
                    </button>
                </div>
            </form>

            <!-- Wishlist Button -->
            @auth
                <form action="{{ route('wishlist.toggle') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="w-full py-3 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-200 font-semibold text-xs rounded-2xl transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-heart text-rose-400"></i> Save to Wishlist
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-full py-3 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 font-semibold text-xs rounded-2xl transition-all flex items-center justify-center gap-2">
                    <i class="fa-regular fa-heart text-rose-400"></i> Sign In to Save Wishlist
                </a>
            @endauth

            <!-- Description -->
            <div class="pt-4 border-t border-slate-800 space-y-2">
                <h3 class="font-heading font-bold text-white text-sm">Product Description</h3>
                <p class="text-xs text-slate-300 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
            </div>

        </div>

    </div>

    <!-- Customer Reviews Section -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-8 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <h2 class="font-heading font-black text-2xl text-white">Customer Ratings & Reviews</h2>
                <p class="text-xs text-slate-400 mt-0.5">Verified buyer feedback for {{ $product->name }}</p>
            </div>
            <div class="flex items-center gap-2 bg-slate-950 border border-slate-800 px-4 py-2 rounded-2xl">
                <i class="fa-solid fa-star text-amber-400 text-lg"></i>
                <span class="font-heading font-black text-xl text-white">
                    {{ $product->reviews->avg('rating') ? number_format($product->reviews->avg('rating'), 1) : '5.0' }}
                </span>
                <span class="text-xs text-slate-400">/ 5.0</span>
            </div>
        </div>

        <!-- Submit Review Form (Auth only) -->
        @auth
            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-heading font-bold text-sm text-white">Write a Review</h3>
                <form action="{{ route('buyer.reviews.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex items-center gap-4">
                        <label class="text-xs font-semibold text-slate-300">Rating:</label>
                        <select name="rating" required class="bg-slate-900 border border-slate-800 text-amber-400 text-xs rounded-xl px-3 py-2 font-bold focus:outline-none">
                            <option value="5">⭐⭐⭐⭐⭐ (5 Stars)</option>
                            <option value="4">⭐⭐⭐⭐ (4 Stars)</option>
                            <option value="3">⭐⭐⭐ (3 Stars)</option>
                            <option value="2">⭐⭐ (2 Stars)</option>
                            <option value="1">⭐ (1 Star)</option>
                        </select>
                    </div>

                    <div>
                        <textarea name="comment" rows="3" placeholder="Share your experience with this product..." 
                                  class="w-full bg-slate-900 border border-slate-800 text-white text-xs rounded-xl p-3 focus:outline-none focus:border-sky-500"></textarea>
                    </div>

                    <button type="submit" class="px-5 py-2.5 bg-sky-500 hover:bg-sky-400 text-white font-bold text-xs rounded-xl transition-all">
                        Submit Review
                    </button>
                </form>
            </div>
        @endauth

        <!-- Reviews List -->
        <div class="space-y-4">
            @forelse($product->reviews as $review)
                <div class="p-4 bg-slate-950/60 border border-slate-800/80 rounded-2xl space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-sky-500/20 text-sky-400 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($review->user->name ?? 'User', 0, 1)) }}
                            </div>
                            <span class="text-xs font-bold text-slate-200">{{ $review->user->name ?? 'Verified Buyer' }}</span>
                        </div>
                        <div class="flex items-center text-amber-400 text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                        <p class="text-xs text-slate-300 leading-relaxed pl-9">{{ $review->comment }}</p>
                    @endif
                    <span class="text-[10px] text-slate-500 block pl-9">{{ $review->created_at->format('M d, Y') }}</span>
                </div>
            @empty
                <div class="py-8 text-center text-slate-500 text-xs">
                    No customer reviews yet. Be the first to rate this product!
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
