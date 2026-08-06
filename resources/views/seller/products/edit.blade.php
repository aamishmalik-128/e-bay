@extends('layouts.seller')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Edit Product</h1>
            <p class="text-xs text-slate-400 mt-1">Update details for SKU: <span class="font-mono text-emerald-400">{{ $product->sku }}</span></p>
        </div>
        <a href="{{ route('seller.products.index') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold">
            &larr; Back to Catalog
        </a>
    </div>

    <!-- Edit Form Card -->
    <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <!-- Product Name & Category -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Product Name <span class="text-rose-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Category <span class="text-rose-400">*</span></label>
                <select name="category_id" required class="w-full bg-slate-950 border border-slate-800 text-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Pricing, Stock, SKU -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Base Price ($) <span class="text-rose-400">*</span></label>
                <input type="number" step="0.01" min="0" name="base_price" value="{{ old('base_price', $product->base_price) }}" required 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Stock Quantity <span class="text-rose-400">*</span></label>
                <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">SKU Code <span class="text-rose-400">*</span></label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Product Description <span class="text-rose-400">*</span></label>
            <textarea name="description" rows="4" required 
                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Current Images Gallery -->
        @if($product->image_urls && count($product->image_urls) > 0)
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Existing Product Images</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($product->image_urls as $img)
                        <div class="w-20 h-20 rounded-2xl border border-slate-800 overflow-hidden relative group">
                            <img src="{{ $img }}" alt="Product Image" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Add More Images or URL -->
        <div class="pt-4 border-t border-slate-800 space-y-4">
            <div>
                <h4 class="font-heading font-bold text-white text-sm">Add Additional Product Images (Unlimited Photos Allowed)</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Upload multiple new image files at once (1 to 24+ images) OR paste additional web image URLs.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-400">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload Multiple Local Image Files
                    </label>
                    <input type="file" name="images[]" multiple accept="image/*" 
                           class="w-full text-xs text-slate-400 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    <span class="text-[10px] text-slate-500 block">Select multiple files (Hold Ctrl/Cmd to choose 1, 12, 24+ images).</span>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-sky-400">
                        <i class="fa-solid fa-link me-1"></i> Or Paste Multiple Direct Image Web URLs
                    </label>
                    <textarea name="image_urls" rows="3" placeholder="https://example.com/image1.jpg&#10;https://example.com/image2.jpg&#10;https://example.com/image3.jpg" 
                              class="w-full bg-slate-900 border border-slate-800 text-white rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-sky-500 font-mono">{{ old('image_urls') }}</textarea>
                    <span class="text-[10px] text-slate-500 block">Enter 1 URL per line or separate with commas.</span>
                </div>
            </div>
        </div>

        <!-- Active Toggle -->
        <div class="flex items-center gap-3 pt-2">
            <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-800 text-emerald-500 focus:ring-emerald-500/20 bg-slate-950">
            <label for="is_active" class="text-xs font-semibold text-slate-300">Active & visible in marketplace</label>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Update Product
            </button>
        </div>

    </form>

</div>
@endsection
