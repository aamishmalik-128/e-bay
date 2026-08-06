@extends('layouts.seller')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ variants: [] }">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Create New Product</h1>
            <p class="text-xs text-slate-400 mt-1">List a new product item in your vendor store.</p>
        </div>
        <a href="{{ route('seller.products.index') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold">
            &larr; Back to Catalog
        </a>
    </div>

    <!-- Create Form Card -->
    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Product Name & Category -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Product Name <span class="text-rose-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Wireless Noise Canceling Headphones" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Category <span class="text-rose-400">*</span></label>
                <select name="category_id" required class="w-full bg-slate-950 border border-slate-800 text-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Pricing, Stock, SKU -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Base Price ($) <span class="text-rose-400">*</span></label>
                <input type="number" step="0.01" min="0" name="base_price" value="{{ old('base_price') }}" required placeholder="99.99" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Base Stock Quantity <span class="text-rose-400">*</span></label>
                <input type="number" min="0" name="stock" value="{{ old('stock', 10) }}" required placeholder="10" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">SKU Code <span class="text-rose-400">*</span></label>
                <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="e.g. PRD-HEAD-001" 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Product Description <span class="text-rose-400">*</span></label>
            <textarea name="description" rows="4" required placeholder="Detailed specifications, features, warranty info..." 
                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all">{{ old('description') }}</textarea>
        </div>

        <!-- Product Variants Section -->
        <div class="space-y-4 pt-4 border-t border-slate-800">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-heading font-bold text-white text-sm">Product Variants (Optional)</h4>
                    <p class="text-[11px] text-slate-400">Add size, color, or style options for this item.</p>
                </div>
                <button type="button" @click="variants.push({ name: '', sku: '', additional_price: 0, stock: 5 })" 
                        class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-emerald-400 font-semibold text-xs rounded-xl transition-all flex items-center gap-1">
                    <i class="fa-solid fa-plus text-xs"></i> Add Variant
                </button>
            </div>

            <template x-for="(v, index) in variants" :key="index">
                <div class="p-4 bg-slate-950 border border-slate-800 rounded-2xl grid grid-cols-1 sm:grid-cols-4 gap-3 relative">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400 mb-1">Variant Name</label>
                        <input type="text" :name="'variants['+index+'][name]'" x-model="v.name" placeholder="e.g. Red / XL" required class="w-full bg-slate-900 border border-slate-800 text-white text-xs rounded-xl px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400 mb-1">Variant SKU</label>
                        <input type="text" :name="'variants['+index+'][sku]'" x-model="v.sku" placeholder="e.g. PRD-HEAD-RED" required class="w-full bg-slate-900 border border-slate-800 text-white text-xs rounded-xl px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400 mb-1">Extra Price ($)</label>
                        <input type="number" step="0.01" min="0" :name="'variants['+index+'][additional_price]'" x-model="v.additional_price" placeholder="0.00" class="w-full bg-slate-900 border border-slate-800 text-white text-xs rounded-xl px-3 py-2">
                    </div>
                    <div class="flex items-end gap-2">
                        <div class="flex-1">
                            <label class="block text-[10px] uppercase font-bold text-slate-400 mb-1">Variant Stock</label>
                            <input type="number" min="0" :name="'variants['+index+'][stock]'" x-model="v.stock" placeholder="5" required class="w-full bg-slate-900 border border-slate-800 text-white text-xs rounded-xl px-3 py-2">
                        </div>
                        <button type="button" @click="variants.splice(index, 1)" class="p-2 text-rose-400 hover:bg-rose-500/10 rounded-xl">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Product Gallery Images & Web URLs -->
        <div class="pt-4 border-t border-slate-800 space-y-4">
            <div>
                <h4 class="font-heading font-bold text-white text-sm">Product Gallery Images (Unlimited Photos Allowed)</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Upload multiple image files at once (1 to 24+ images) OR paste web image URLs.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-400">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload Multiple Image Files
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

        <!-- Submit Button -->
        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                <i class="fa-solid fa-check"></i> Create Product
            </button>
        </div>

    </form>

</div>
@endsection
