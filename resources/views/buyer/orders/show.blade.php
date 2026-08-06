@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-8" x-data="{ openDispute: false, activeReviewProduct: null }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-heading font-black text-3xl text-white">Order #{{ $order->order_number }}</h1>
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

        <a href="{{ route('buyer.orders.index') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Orders
        </a>
    </div>

    <!-- Escrow Protection Banner -->
    <div class="bg-gradient-to-r from-emerald-950/40 via-slate-900 to-slate-900 border border-emerald-500/30 rounded-3xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h3 class="font-heading font-bold text-white text-sm">eBay Escrow Payment Status: <span class="text-amber-400 font-mono uppercase">{{ str_replace('_', ' ', $order->payment_status) }}</span></h3>
                <p class="text-xs text-slate-400 mt-0.5">Your payment is held safely in escrow and released to the vendor only when delivery is completed.</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('buyer.chat.show', $order) }}" class="px-4 py-2 bg-sky-500/10 hover:bg-sky-500/20 text-sky-400 border border-sky-500/30 font-bold text-xs rounded-xl transition-all whitespace-nowrap flex items-center gap-1.5">
                <i class="fa-solid fa-comments me-1"></i> Chat with Vendor
            </a>
            @if(!$order->dispute)
                <button @click="openDispute = !openDispute" class="px-4 py-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 font-bold text-xs rounded-xl transition-all whitespace-nowrap">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> File Complaint / Dispute
                </button>
            @else
                <div class="px-4 py-2 bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-xl text-xs font-bold">
                    Dispute Status: {{ ucfirst($order->dispute->status) }}
                </div>
            @endif
        </div>
    </div>

    <!-- Dispute Submission Modal / Box -->
    <div x-show="openDispute" x-transition class="bg-slate-900 border border-rose-500/30 rounded-3xl p-6 space-y-4">
        <h3 class="font-heading font-bold text-rose-400 text-base">Submit Dispute Complaint</h3>
        <p class="text-xs text-slate-400">File a formal dispute ticket for admin arbitration regarding damaged items, non-delivery, or incorrect products.</p>

        <form action="{{ route('buyer.disputes.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Dispute Subject</label>
                <input type="text" name="subject" required placeholder="e.g. Item not delivered or Damaged package" 
                       class="w-full bg-slate-950 border border-slate-800 text-white text-xs rounded-xl px-4 py-2.5 focus:outline-none focus:border-rose-500">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Detailed Reason / Complaint</label>
                <textarea name="reason" rows="3" required placeholder="Describe the issue with your order..." 
                          class="w-full bg-slate-950 border border-slate-800 text-white text-xs rounded-xl p-3 focus:outline-none focus:border-rose-500"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="openDispute = false" class="px-4 py-2 bg-slate-800 text-slate-300 text-xs font-semibold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-400 text-white text-xs font-bold rounded-xl shadow-lg shadow-rose-500/20">Submit Ticket</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Purchased Items (Left 2 Columns) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-4 shadow-xl">
                <h3 class="font-heading font-bold text-white text-lg border-b border-slate-800 pb-3">Purchased Items</h3>

                <div class="divide-y divide-slate-800">
                    @foreach($order->items as $item)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 first:pt-0 last:pb-0">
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

                            <div class="flex items-center gap-3">
                                <span class="font-bold text-emerald-400 text-sm me-2">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                @if($item->product)
                                    <a href="{{ route('catalog.show', $item->product->slug) }}#reviews" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                                        Review Product
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 text-xs shadow-xl">
                <h3 class="font-heading font-bold text-white text-base mb-2">Payment Summary</h3>

                <div class="flex justify-between text-slate-300">
                    <span>Items Subtotal</span>
                    <span class="font-semibold text-white">${{ number_format($order->subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between text-slate-400">
                    <span>Express Delivery Fee</span>
                    <span class="font-semibold text-slate-200">${{ number_format($order->delivery_fee, 2) }}</span>
                </div>

                <div class="pt-3 border-t border-slate-800 flex justify-between text-sm font-bold">
                    <span class="text-white">Total Amount Paid</span>
                    <span class="text-emerald-400 text-base">${{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Vendor & Delivery Details (Right 1 Column) -->
        <div class="space-y-6">

            <!-- Vendor Store Details -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 shadow-xl">
                <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Vendor Store</h3>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-sm">{{ $order->store ? $order->store->name : 'Independent Merchant' }}</h4>
                        <span class="text-[10px] text-emerald-400 font-semibold uppercase">Verified Seller</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 shadow-xl">
                <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Shipping Address</h3>
                <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">{{ $order->shipping_address }}</p>
            </div>

            <!-- Assigned Delivery Rider -->
            @if($order->rider)
                <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-3 shadow-xl">
                    <h3 class="font-heading font-bold text-white text-base border-b border-slate-800 pb-3">Assigned Delivery Rider</h3>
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
