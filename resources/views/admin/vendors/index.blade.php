@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <!-- Page Header & Filter Pills -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-heading font-black text-2xl text-white">Vendor Stores Management</h2>
            <p class="text-xs text-slate-400 mt-1">Review vendor applications and manage storefront account status</p>
        </div>

        <div class="flex items-center gap-1.5 bg-slate-900 border border-slate-800 p-1.5 rounded-2xl text-xs font-medium">
            <a href="{{ route('admin.vendors.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $status === 'all' ? 'bg-sky-500 text-white font-bold' : 'text-slate-400 hover:text-white' }}">All Stores</a>
            <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $status === 'pending' ? 'bg-amber-500 text-white font-bold' : 'text-slate-400 hover:text-white' }}">Pending</a>
            <a href="{{ route('admin.vendors.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $status === 'approved' ? 'bg-emerald-500 text-white font-bold' : 'text-slate-400 hover:text-white' }}">Approved</a>
            <a href="{{ route('admin.vendors.index', ['status' => 'suspended']) }}" class="px-3 py-1.5 rounded-xl transition-all {{ $status === 'suspended' ? 'bg-rose-500 text-white font-bold' : 'text-slate-400 hover:text-white' }}">Suspended</a>
        </div>
    </div>

    <!-- Vendor Stores Table Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
        @if($stores->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="p-3.5 rounded-l-xl">Storefront</th>
                            <th class="p-3.5">Seller Account</th>
                            <th class="p-3.5">Contact Details</th>
                            <th class="p-3.5">Commission Rate</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-right rounded-r-xl">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @foreach($stores as $store)
                            <tr class="hover:bg-slate-800/40 transition-all">
                                <td class="p-3.5">
                                    <div class="font-bold text-white flex items-center gap-2">
                                        <i class="fa-solid fa-store text-sky-400"></i> {{ $store->store_name ?? 'Store #' . $store->id }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">ID: #{{ $store->id }}</div>
                                </td>
                                <td class="p-3.5">
                                    <div class="font-semibold text-slate-200">{{ $store->seller->name ?? 'N/A' }}</div>
                                </td>
                                <td class="p-3.5 text-slate-400">
                                    <div>{{ $store->seller->email ?? 'N/A' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $store->seller->phone ?? 'N/A' }}</div>
                                </td>
                                <td class="p-3.5 font-bold text-sky-400">
                                    {{ $store->commission_rate ? $store->commission_rate . '%' : 'Default Rate' }}
                                </td>
                                <td class="p-3.5">
                                    @if($store->status === 'approved')
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Approved</span>
                                    @elseif($store->status === 'pending')
                                        <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Pending</span>
                                    @else
                                        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">{{ $store->status }}</span>
                                    @endif
                                </td>
                                <td class="p-3.5 text-right">
                                    <div class="inline-flex gap-1.5">
                                        @if($store->status !== 'approved')
                                            <form method="POST" action="{{ route('admin.vendors.status', $store) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif
                                        @if($store->status !== 'suspended')
                                            <form method="POST" action="{{ route('admin.vendors.status', $store) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="suspended">
                                                <button type="submit" class="bg-rose-500/15 border border-rose-500/30 text-rose-400 hover:bg-rose-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                                    Suspend
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-6 pt-4 border-t border-slate-800">
                {{ $stores->appends(['status' => $status])->links() }}
            </div>
        @else
            <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-store-slash text-2xl text-slate-500 mb-2"></i>
                <p>No vendor stores found matching status filter "{{ $status }}".</p>
            </div>
        @endif
    </div>

</div>
@endsection
