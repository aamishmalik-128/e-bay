@extends('layouts.seller')

@section('content')
<div class="space-y-6">

    <!-- Store Status Banner -->
    @if($store->status === 'pending')
        <div class="bg-gradient-to-r from-amber-500/20 to-orange-500/10 border border-amber-500/30 rounded-3xl p-6 text-slate-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-white text-base">Store Verification in Progress</h3>
                    <p class="text-xs text-slate-400 mt-1">Your store <strong>"{{ $store->name }}"</strong> is under review by our admin team. You can still set up products and edit store details!</p>
                </div>
            </div>
            <a href="{{ route('seller.store.edit') }}" class="whitespace-nowrap px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition-all">
                Update Store Profile
            </a>
        </div>
    @elseif($store->status === 'suspended')
        <div class="bg-rose-500/10 border border-rose-500/30 rounded-3xl p-6 text-slate-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-500/20 text-rose-400 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <h3 class="font-heading font-bold text-white text-base">Store Account Suspended</h3>
                <p class="text-xs text-slate-400 mt-1">Your store account has been suspended by administration. Please contact marketplace support for assistance.</p>
            </div>
        </div>
    @endif

    <!-- Welcome & Header Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Welcome back, {{ Auth::user()->name }} 👋</h1>
            <p class="text-xs text-slate-400 mt-1">Here is a real-time overview of your store's performance & earnings.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.products.create') }}" class="px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
            <a href="{{ route('seller.financials.index') }}" class="px-4 py-2.5 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-200 text-xs font-semibold rounded-xl transition-all flex items-center gap-2">
                <i class="fa-solid fa-wallet text-emerald-400"></i> Withdraw
            </a>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Released Earnings -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 relative overflow-hidden group hover:border-slate-700 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Released Earnings</span>
                    <h3 class="font-heading text-2xl font-black text-white mt-2">${{ number_format($totalEarnings, 2) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-dollar-sign text-lg"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-emerald-400 font-semibold gap-1">
                <i class="fa-solid fa-circle-check"></i> Available for withdrawal
            </div>
        </div>

        <!-- Pending Escrow Balance -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 relative overflow-hidden group hover:border-slate-700 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Held in Escrow</span>
                    <h3 class="font-heading text-2xl font-black text-amber-400 mt-2">${{ number_format($pendingEscrow, 2) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-shield-halved text-lg"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-slate-400 gap-1">
                <i class="fa-solid fa-clock text-amber-400"></i> Released upon delivery completion
            </div>
        </div>

        <!-- Total Active Products -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 relative overflow-hidden group hover:border-slate-700 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Store Products</span>
                    <h3 class="font-heading text-2xl font-black text-white mt-2">{{ $totalProducts }}</h3>
                </div>
                <div class="w-10 h-10 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-box-open text-lg"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-sky-400 font-semibold gap-1">
                <a href="{{ route('seller.products.index') }}" class="hover:underline">Manage catalog &rarr;</a>
            </div>
        </div>

        <!-- Active / Pending Orders -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5 relative overflow-hidden group hover:border-slate-700 transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Orders</span>
                    <h3 class="font-heading text-2xl font-black text-indigo-400 mt-2">{{ $pendingOrdersCount }}</h3>
                </div>
                <div class="w-10 h-10 rounded-2xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-truck-ramp-box text-lg"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-indigo-400 font-semibold gap-1">
                <a href="{{ route('seller.orders.index') }}" class="hover:underline">View customer orders &rarr;</a>
            </div>
        </div>

    </div>

    <!-- Recent Orders Section -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-heading font-bold text-lg text-white">Recent Customer Orders</h3>
                <p class="text-xs text-slate-400">Latest transactions requiring fulfillment or tracking.</p>
            </div>
            <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-emerald-400 hover:text-emerald-300">
                View All Orders &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Order #</th>
                        <th class="py-3 px-4">Buyer</th>
                        <th class="py-3 px-4">Items</th>
                        <th class="py-3 px-4">Earnings</th>
                        <th class="py-3 px-4">Fulfillment Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="py-4 px-4 font-mono font-bold text-white">
                                #{{ $order->order_number }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-semibold text-slate-200">{{ $order->buyer ? $order->buyer->name : 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                            </td>
                            <td class="py-4 px-4 text-slate-300">
                                {{ $order->items->count() }} item(s)
                            </td>
                            <td class="py-4 px-4 font-semibold text-emerald-400">
                                ${{ number_format($order->seller_earnings, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                        'accepted' => 'bg-sky-500/10 text-sky-400 border-sky-500/20',
                                        'processing' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                                        'ready_for_pickup' => 'bg-teal-500/10 text-teal-400 border-teal-500/20',
                                        'delivered' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                        'cancelled' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase tracking-wider {{ $statusClasses[$order->order_status] ?? 'bg-slate-800 text-slate-300' }}">
                                    {{ str_replace('_', ' ', $order->order_status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <a href="{{ route('seller.orders.show', $order) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500 text-xs">
                                <i class="fa-solid fa-inbox text-3xl mb-2 block text-slate-600"></i>
                                No orders received yet for your store.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
