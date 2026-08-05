@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    <div>
        <h2 class="font-heading font-black text-2xl text-white">Commission Rate Configuration</h2>
        <p class="text-xs text-slate-400 mt-1">Configure marketplace platform percentage fees for product categories and individual stores</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Category Commission Rates Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-4">
            <div>
                <h3 class="font-heading font-bold text-lg text-white">Category Commission Rates</h3>
                <p class="text-xs text-slate-400">Set commission percentage charged per sale in each category</p>
            </div>

            <div class="divide-y divide-slate-800 max-h-[500px] overflow-y-auto pr-2">
                @foreach($categories as $category)
                    <form method="POST" action="{{ route('admin.commissions.category', $category) }}" class="py-3 flex items-center justify-between gap-4">
                        @csrf
                        <div>
                            <div class="font-bold text-xs text-white">{{ $category->name }}</div>
                            <div class="text-[10px] text-slate-500 font-mono">{{ $category->slug }}</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="relative flex items-center w-24">
                                <input type="number" step="0.1" name="commission_rate" value="{{ $category->commission_rate }}" min="0" max="100" required
                                       class="w-full bg-slate-950 border border-slate-800 text-slate-100 text-xs rounded-xl pl-3 pr-6 py-2 text-right focus:outline-none focus:border-sky-500 font-bold">
                                <span class="absolute right-2 text-xs text-slate-500 font-bold">%</span>
                            </div>
                            <button type="submit" class="bg-sky-500/15 border border-sky-500/30 text-sky-400 hover:bg-sky-500/25 px-3 py-2 rounded-xl text-xs font-semibold transition-all">
                                Save
                            </button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

        <!-- Store Commission Rate Overrides Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-4">
            <div>
                <h3 class="font-heading font-bold text-lg text-white">Vendor-Specific Rate Overrides</h3>
                <p class="text-xs text-slate-400">Override default commission rates for specific partner vendors</p>
            </div>

            <div class="divide-y divide-slate-800 max-h-[500px] overflow-y-auto pr-2">
                @foreach($stores as $store)
                    <form method="POST" action="{{ route('admin.commissions.store', $store) }}" class="py-3 flex items-center justify-between gap-4">
                        @csrf
                        <div>
                            <div class="font-bold text-xs text-white flex items-center gap-1.5">
                                <i class="fa-solid fa-store text-sky-400 text-xs"></i> {{ $store->store_name ?? 'Store #' . $store->id }}
                            </div>
                            <div class="text-[10px] text-slate-500">Seller: {{ $store->seller->name ?? 'N/A' }}</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="relative flex items-center w-28">
                                <input type="number" step="0.1" name="commission_rate" value="{{ $store->commission_rate }}" placeholder="Default" min="0" max="100"
                                       class="w-full bg-slate-950 border border-slate-800 text-slate-100 text-xs rounded-xl pl-3 pr-6 py-2 text-right focus:outline-none focus:border-sky-500 font-bold">
                                <span class="absolute right-2 text-xs text-slate-500 font-bold">%</span>
                            </div>
                            <button type="submit" class="bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 hover:bg-indigo-500/25 px-3 py-2 rounded-xl text-xs font-semibold transition-all">
                                Update
                            </button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
