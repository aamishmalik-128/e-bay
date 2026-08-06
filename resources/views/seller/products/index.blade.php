@extends('layouts.seller')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Product Catalog</h1>
            <p class="text-xs text-slate-400 mt-1">Manage product inventory, pricing, and stock status for your store.</p>
        </div>
        <a href="{{ route('seller.products.create') }}" class="px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i> Add New Product
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-4">
        <form action="{{ route('seller.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass text-slate-500 absolute left-4 top-3.5 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl pl-10 pr-4 py-2.5 text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <select name="category_id" class="w-full bg-slate-950 border border-slate-800 text-slate-300 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-emerald-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('seller.products.index') }}" class="px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-400 hover:text-white rounded-xl text-xs flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Product Details</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Base Price</th>
                        <th class="py-3 px-4">Stock Level</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($product->images && count($product->images) > 0)
                                        <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-700 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 shrink-0">
                                            <i class="fa-solid fa-box text-lg"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-white text-sm line-clamp-1">{{ $product->name }}</h4>
                                        <span class="text-[10px] font-mono text-slate-400 uppercase">SKU: {{ $product->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-300">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>
                            <td class="py-4 px-4 font-bold text-emerald-400">
                                ${{ number_format($product->base_price, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                @if($product->stock > 10)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $product->stock }} in stock
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Low stock ({{ $product->stock }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if($product->is_active)
                                    <span class="text-emerald-400 font-semibold flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Active
                                    </span>
                                @else
                                    <span class="text-slate-500 font-semibold flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-slate-500"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right space-x-2">
                                <a href="{{ route('seller.products.edit', $product) }}" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all inline-block" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/20 rounded-xl text-xs font-semibold transition-all" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500 text-xs">
                                <i class="fa-solid fa-box-open text-4xl mb-3 block text-slate-600"></i>
                                No products found in your store catalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
