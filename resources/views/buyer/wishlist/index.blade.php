@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Header -->
    <div>
        <h1 class="font-heading font-black text-3xl text-white">Your Saved Wishlist</h1>
        <p class="text-xs text-slate-400 mt-1">Keep track of items you want to purchase later.</p>
    </div>

    @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($wishlists as $wish)
                @php $product = $wish->product; @endphp
                @if($product)
                    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl overflow-hidden flex flex-col justify-between group hover:border-slate-700 transition-all shadow-xl">
                        <div class="relative">
                            <a href="{{ route('catalog.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-slate-950">
                                @if($product->images && count($product->images) > 0)
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-700">
                                        <i class="fa-solid fa-box-open text-4xl"></i>
                                    </div>
                                @endif
                            </a>

                            <!-- Remove Button -->
                            <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-3 right-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="w-9 h-9 rounded-full bg-rose-500/20 backdrop-blur-md border border-rose-500/40 flex items-center justify-center text-rose-400 hover:bg-rose-500 hover:text-white transition-all" title="Remove from Wishlist">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>

                            @if($product->store)
                                <div class="absolute bottom-3 left-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-[10px] font-bold text-slate-300 px-2.5 py-1 rounded-full flex items-center gap-1">
                                    <i class="fa-solid fa-store text-sky-400"></i> {{ $product->store->name }}
                                </div>
                            @endif
                        </div>

                        <div class="p-5 space-y-3 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-sky-400 tracking-wider">{{ $product->category->name ?? 'Marketplace' }}</span>
                                <a href="{{ route('catalog.show', $product->slug) }}" class="block font-heading font-bold text-sm text-white hover:text-sky-400 transition-colors line-clamp-2 mt-1">
                                    {{ $product->name }}
                                </a>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-slate-800/80">
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Price</span>
                                    <span class="font-heading font-black text-lg text-emerald-400">${{ number_format($product->base_price, 2) }}</span>
                                </div>

                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="px-3.5 py-2 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-sky-500/10 flex items-center gap-1.5">
                                        <i class="fa-solid fa-cart-plus"></i> Add
                                    </button>
                                </form>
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
