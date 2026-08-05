@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div>
        <h2 class="font-heading font-black text-2xl text-white">Categories Management</h2>
        <p class="text-xs text-slate-400 mt-1">Manage marketplace product categories and commission rate percentages</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Category Listing Table -->
        <div class="lg:col-span-8 bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
            <h3 class="font-heading font-bold text-lg text-white mb-4">All Product Categories</h3>

            @if($categories->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Category Name</th>
                                <th class="p-3.5">Parent Category</th>
                                <th class="p-3.5">Commission Rate</th>
                                <th class="p-3.5 text-right rounded-r-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-slate-300">
                            @foreach($categories as $category)
                                <tr class="hover:bg-slate-800/40 transition-all">
                                    <td class="p-3.5">
                                        <div class="font-bold text-white flex items-center gap-2">
                                            @if($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}" class="w-8 h-8 rounded-lg object-cover">
                                            @else
                                                <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-sky-400">
                                                    <i class="fa-solid fa-folder text-xs"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div>{{ $category->name }}</div>
                                                <div class="text-[10px] text-slate-500 font-mono">{{ $category->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3.5 text-slate-400 font-medium">
                                        {{ $category->parent->name ?? 'None (Top Level)' }}
                                    </td>
                                    <td class="p-3.5 font-bold text-sky-400">
                                        {{ $category->commission_rate }}%
                                    </td>
                                    <td class="p-3.5 text-right">
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-500/15 border border-rose-500/30 text-rose-400 hover:bg-rose-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-800">
                    {{ $categories->links() }}
                </div>
            @else
                <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-folder-open text-2xl text-slate-500 mb-2"></i>
                    <p>No product categories created yet.</p>
                </div>
            @endif
        </div>

        <!-- Add Category Form -->
        <div class="lg:col-span-4 bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl h-fit">
            <h3 class="font-heading font-bold text-lg text-white mb-4">Add New Category</h3>

            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Category Name</label>
                    <input type="text" name="name" placeholder="e.g. Laptops & Computers" required
                           class="w-full bg-slate-950 border border-slate-800 text-slate-100 text-xs rounded-xl p-3 focus:outline-none focus:border-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Parent Category (Optional)</label>
                    <select name="parent_id" class="w-full bg-slate-950 border border-slate-800 text-slate-300 text-xs rounded-xl p-3 focus:outline-none focus:border-sky-500">
                        <option value="">None (Top Level Category)</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Commission Rate (%)</label>
                    <input type="number" step="0.1" name="commission_rate" placeholder="5.0" required min="0" max="100"
                           class="w-full bg-slate-950 border border-slate-800 text-slate-100 text-xs rounded-xl p-3 focus:outline-none focus:border-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Category Image (Optional)</label>
                    <input type="file" name="image" class="w-full bg-slate-950 border border-slate-800 text-slate-400 text-xs rounded-xl p-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-sky-500/10 file:text-sky-400">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs py-3 rounded-xl transition-all shadow-lg shadow-sky-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus"></i> Create Category
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
