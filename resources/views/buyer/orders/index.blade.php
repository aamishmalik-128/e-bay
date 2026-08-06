@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">

    <!-- Header -->
    <div>
        <h1 class="font-heading font-black text-3xl text-white">Your Order History</h1>
        <p class="text-xs text-slate-400 mt-1">Track delivery progress, view receipts, and request support for past purchases.</p>
    </div>

    <!-- Orders List Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Order #</th>
                        <th class="py-3 px-4">Vendor Store</th>
                        <th class="py-3 px-4">Date Placed</th>
                        <th class="py-3 px-4">Total Paid</th>
                        <th class="py-3 px-4">Fulfillment Status</th>
                        <th class="py-3 px-4">Escrow Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="py-4 px-4 font-mono font-bold text-white">
                                #{{ $order->order_number }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-semibold text-slate-200"><i class="fa-solid fa-store text-sky-400 me-1"></i> {{ $order->store ? $order->store->name : 'Merchant' }}</span>
                            </td>
                            <td class="py-4 px-4 text-slate-400">
                                {{ $order->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="py-4 px-4 font-bold text-emerald-400">
                                ${{ number_format($order->grand_total, 2) }}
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
                            <td class="py-4 px-4">
                                @if($order->payment_status === 'escrow_held')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        <i class="fa-solid fa-shield-halved me-1"></i> Escrow Held
                                    </span>
                                @elseif($order->payment_status === 'released_to_seller')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        <i class="fa-solid fa-circle-check me-1"></i> Released
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-400">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <a href="{{ route('buyer.orders.show', $order) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                                    Details &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center text-slate-500 text-xs">
                                <i class="fa-solid fa-receipt text-4xl mb-3 block text-slate-700"></i>
                                You haven't placed any orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
