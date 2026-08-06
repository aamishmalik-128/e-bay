@extends('layouts.seller')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-heading text-2xl font-black text-white">Order #{{ $order->order_number }}</h1>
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
                <span class="px-3 py-1 rounded-full text-xs font-bold border uppercase tracking-wider {{ $statusClasses[$order->order_status] ?? 'bg-slate-800 text-slate-300' }}">
                    {{ str_replace('_', ' ', $order->order_status) }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
        </div>
        <a href="{{ route('seller.orders.index') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Orders
        </a>
    </div>

    <!-- Status Action Bar -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h3 class="font-heading font-bold text-white text-sm">Update Order Fulfillment Status</h3>
            <p class="text-xs text-slate-400 mt-0.5">Keep the buyer & rider updated on fulfillment progress.</p>
        </div>
        <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="flex items-center gap-3 w-full md:w-auto">
            @csrf
            <select name="order_status" class="bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:border-emerald-500">
                <option value="accepted" {{ $order->order_status === 'accepted' ? 'selected' : '' }}>Accept Order</option>
                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Mark Processing / Packing</option>
                <option value="ready_for_pickup" {{ $order->order_status === 'ready_for_pickup' ? 'selected' : '' }}>Mark Ready for Pickup</option>
                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancel Order</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs rounded-xl transition-all shadow-lg shadow-emerald-500/20 whitespace-nowrap">
                Update Status
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Order Items & Breakdown (Left 2 Columns) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Items Table -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-4">
                <h3 class="font-heading font-bold text-white text-base">Purchased Items</h3>

                <div class="divide-y divide-slate-800">
                    @foreach($order->items as $item)
                        <div class="py-4 flex items-center justify-between gap-4 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-4">
                                @if($item->product && $item->product->images && count($item->product->images) > 0)
                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}" alt="{{ $item->product->name }}" class="w-14 h-14 rounded-2xl object-cover border border-slate-700">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600">
                                        <i class="fa-solid fa-box text-xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-white text-sm">{{ $item->product ? $item->product->name : 'Item #' . $item->product_id }}</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">${{ number_format($item->price, 2) }} &times; {{ $item->quantity }} unit(s)</p>
                                </div>
                            </div>
                            <div class="font-bold text-emerald-400 text-sm">
                                ${{ number_format($item->price * $item->quantity, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 text-xs">
                <h3 class="font-heading font-bold text-white text-base mb-2">Financial Breakdown</h3>

                <div class="flex justify-between text-slate-300">
                    <span>Order Subtotal</span>
                    <span class="font-semibold text-white">${{ number_format($order->subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between text-slate-400">
                    <span>Admin Platform Commission</span>
                    <span class="text-rose-400 font-semibold">-${{ number_format($order->admin_commission, 2) }}</span>
                </div>

                <div class="pt-3 border-t border-slate-800 flex justify-between text-sm font-bold">
                    <span class="text-white">Your Net Seller Earnings</span>
                    <span class="text-emerald-400 text-base">${{ number_format($order->seller_earnings, 2) }}</span>
                </div>

                <div class="mt-2 bg-slate-950 border border-slate-800 rounded-xl p-3 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Escrow Payment Status:</span>
                    <span class="font-bold text-amber-400 uppercase tracking-wider">{{ str_replace('_', ' ', $order->payment_status) }}</span>
                </div>
            </div>

        </div>

        <!-- Buyer & Shipping Info (Right 1 Column) -->
        <div class="space-y-6">

            <!-- Buyer Details Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-4">
                <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Buyer Information</h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-500 uppercase tracking-wider font-semibold block text-[10px]">Customer Name</span>
                        <span class="text-slate-200 font-bold text-sm">{{ $order->buyer ? $order->buyer->name : 'Guest' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-500 uppercase tracking-wider font-semibold block text-[10px]">Email Address</span>
                        <span class="text-slate-300 font-mono">{{ $order->buyer ? $order->buyer->email : 'N/A' }}</span>
                    </div>

                    @if($order->buyer && $order->buyer->phone)
                        <div>
                            <span class="text-slate-500 uppercase tracking-wider font-semibold block text-[10px]">Contact Phone</span>
                            <span class="text-slate-300">{{ $order->buyer->phone }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Shipping Address Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3">
                <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Delivery Address</h3>
                <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">{{ $order->shipping_address }}</p>
            </div>

            <!-- Delivery Rider Card (If Assigned) -->
            @if($order->rider)
                <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3">
                    <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Assigned Rider</h3>
                    <div class="flex items-center gap-3 text-xs">
                        <div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-motorcycle"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">{{ $order->rider->name }}</h4>
                            <p class="text-[11px] text-slate-400">{{ $order->rider->phone ?? $order->rider->email }}</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
