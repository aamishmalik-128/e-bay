@extends('layouts.seller')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Customer Orders</h1>
            <p class="text-xs text-slate-400 mt-1">Manage fulfillment status, track earnings, and process incoming buyer orders.</p>
        </div>
    </div>

    <!-- Status Tabs & Filter -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-4 space-y-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs font-semibold no-scrollbar">
            @php
                $statuses = [
                    'all' => 'All Orders',
                    'pending' => 'Pending',
                    'accepted' => 'Accepted',
                    'processing' => 'Processing',
                    'ready_for_pickup' => 'Ready for Pickup',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ];
            @endphp
            @foreach($statuses as $key => $label)
                <a href="{{ route('seller.orders.index', ['status' => $key]) }}" 
                   class="px-4 py-2 rounded-xl whitespace-nowrap transition-all {{ $status === $key ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-slate-950 text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('seller.orders.index') }}" method="GET" class="flex gap-4">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass text-slate-500 absolute left-4 top-3.5 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Order #..." 
                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl pl-10 pr-4 py-2.5 text-xs focus:outline-none focus:border-emerald-500">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs rounded-xl transition-all">
                Search
            </button>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Order #</th>
                        <th class="py-3 px-4">Buyer Info</th>
                        <th class="py-3 px-4">Items Count</th>
                        <th class="py-3 px-4">Net Earnings</th>
                        <th class="py-3 px-4">Escrow / Payment</th>
                        <th class="py-3 px-4">Order Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="py-4 px-4 font-mono font-bold text-white">
                                #{{ $order->order_number }}
                                <span class="block text-[10px] text-slate-400 font-sans font-normal">{{ $order->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-semibold text-slate-200">{{ $order->buyer ? $order->buyer->name : 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->buyer ? $order->buyer->email : '' }}</div>
                            </td>
                            <td class="py-4 px-4 text-slate-300">
                                {{ $order->items->count() }} item(s)
                            </td>
                            <td class="py-4 px-4 font-bold text-emerald-400">
                                ${{ number_format($order->seller_earnings, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                @if($order->payment_status === 'released_to_seller')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Released
                                    </span>
                                @elseif($order->payment_status === 'escrow_held')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Held in Escrow
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-800 text-slate-400">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                @endif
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
                                    View Details &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500 text-xs">
                                <i class="fa-solid fa-receipt text-4xl mb-3 block text-slate-600"></i>
                                No orders matching the selected status.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>

</div>
@endsection
