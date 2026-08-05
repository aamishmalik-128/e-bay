@extends('layouts.admin')

@section('content')
<!-- Overview Header Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    
    <!-- Total Sales Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-slate-400 font-medium">Total Sales</span>
            <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                <i class="fa-solid fa-dollar-sign text-xs"></i>
            </div>
        </div>
        <div class="font-heading font-black text-2xl text-white">${{ number_format($totalSales, 2) }}</div>
        <p class="text-[11px] text-slate-500 mt-1">Platform gross revenue</p>
    </div>

    <!-- Active Vendors Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-slate-400 font-medium">Active Vendors</span>
            <div class="w-8 h-8 rounded-xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-400">
                <i class="fa-solid fa-store text-xs"></i>
            </div>
        </div>
        <div class="font-heading font-black text-2xl text-sky-400">{{ $activeVendorsCount }}</div>
        <p class="text-[11px] text-slate-500 mt-1">Approved seller stores</p>
    </div>

    <!-- Pending Vendors Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-slate-400 font-medium">Pending Stores</span>
            <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                <i class="fa-solid fa-clock text-xs"></i>
            </div>
        </div>
        <div class="font-heading font-black text-2xl text-amber-400">{{ $pendingVendorsCount }}</div>
        <p class="text-[11px] text-slate-500 mt-1">Awaiting verification</p>
    </div>

    <!-- Pending Payouts Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-slate-400 font-medium">Pending Payouts</span>
            <div class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                <i class="fa-solid fa-wallet text-xs"></i>
            </div>
        </div>
        <div class="font-heading font-black text-2xl text-indigo-400">${{ number_format($pendingPayoutsAmount, 2) }}</div>
        <p class="text-[11px] text-slate-500 mt-1">Escrow to be released</p>
    </div>

    <!-- Open Disputes Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-slate-400 font-medium">Open Disputes</span>
            <div class="w-8 h-8 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                <i class="fa-solid fa-scale-balanced text-xs"></i>
            </div>
        </div>
        <div class="font-heading font-black text-2xl text-rose-400">{{ $openDisputesCount }}</div>
        <p class="text-[11px] text-slate-500 mt-1">Requires arbitration</p>
    </div>

</div>

<!-- Pending Vendor Approvals Table -->
<div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-heading font-bold text-lg text-white">Pending Vendor Applications</h2>
            <p class="text-xs text-slate-400">Review and approve new seller storefront requests</p>
        </div>
        <a href="{{ route('admin.vendors.index') }}" class="text-xs font-semibold text-sky-400 hover:text-sky-300">View All Vendors &rarr;</a>
    </div>

    @if($pendingVendors->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="p-3.5 rounded-l-xl">Store Name</th>
                        <th class="p-3.5">Seller Name</th>
                        <th class="p-3.5">Phone</th>
                        <th class="p-3.5">Applied Date</th>
                        <th class="p-3.5 text-right rounded-r-xl">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @foreach($pendingVendors as $store)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="p-3.5 font-bold text-white flex items-center gap-2">
                                <i class="fa-solid fa-store text-sky-400"></i> {{ $store->store_name ?? 'Store #' . $store->id }}
                            </td>
                            <td class="p-3.5">{{ $store->seller->name ?? 'N/A' }}</td>
                            <td class="p-3.5">{{ $store->seller->phone ?? 'N/A' }}</td>
                            <td class="p-3.5 text-slate-400">{{ $store->created_at->format('M d, Y') }}</td>
                            <td class="p-3.5 text-right">
                                <form method="POST" action="{{ route('admin.vendors.status', $store) }}" class="inline-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.vendors.status', $store) }}" class="inline-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="bg-rose-500/15 border border-rose-500/30 text-rose-400 hover:bg-rose-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
            <i class="fa-solid fa-circle-check text-2xl text-emerald-400 mb-2"></i>
            <p>No pending vendor applications awaiting approval.</p>
        </div>
    @endif
</div>

<!-- Recent Orders Table -->
<div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-heading font-bold text-lg text-white">Recent Marketplace Orders</h2>
            <p class="text-xs text-slate-400">Latest transactions processed across stores</p>
        </div>
    </div>

    @if($recentOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="p-3.5 rounded-l-xl">Order Code</th>
                        <th class="p-3.5">Buyer</th>
                        <th class="p-3.5">Vendor Store</th>
                        <th class="p-3.5">Grand Total</th>
                        <th class="p-3.5">Payment</th>
                        <th class="p-3.5 rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @foreach($recentOrders as $order)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="p-3.5 font-bold text-sky-400">#{{ $order->order_number ?? $order->id }}</td>
                            <td class="p-3.5">{{ $order->buyer->name ?? 'Buyer #' . $order->user_id }}</td>
                            <td class="p-3.5 text-slate-300 font-semibold">{{ $order->store->store_name ?? 'Vendor Store' }}</td>
                            <td class="p-3.5 font-heading font-bold text-white">${{ number_format($order->grand_total, 2) }}</td>
                            <td class="p-3.5">
                                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <span class="bg-sky-500/10 text-sky-400 border border-sky-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
            <i class="fa-solid fa-box-open text-2xl text-slate-500 mb-2"></i>
            <p>No recent orders recorded yet.</p>
        </div>
    @endif
</div>
@endsection
