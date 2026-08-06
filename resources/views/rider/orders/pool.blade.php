@extends('layouts.rider')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Available Delivery Pool</h1>
            <p class="text-xs text-slate-400 mt-1">Claim orders ready for merchant store pickup and earn delivery fees.</p>
        </div>

        <a href="{{ route('rider.dashboard') }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Dashboard
        </a>
    </div>

    <!-- Available Pool Orders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($availableOrders as $order)
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 flex flex-col justify-between space-y-6 shadow-xl hover:border-amber-500/40 transition-all">
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="font-heading font-black text-lg text-white">#{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                Ready For Pickup
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Delivery Fee</span>
                            <span class="font-heading font-black text-lg text-emerald-400">${{ number_format($order->delivery_fee, 2) }}</span>
                        </div>
                    </div>

                    <!-- Pickup & Dropoff Locations -->
                    <div class="space-y-3">
                        <div class="bg-slate-950 border border-slate-800/80 rounded-2xl p-3.5 space-y-1">
                            <span class="text-[10px] font-bold uppercase text-sky-400 block"><i class="fa-solid fa-store me-1"></i> Pickup Merchant Store:</span>
                            <h4 class="font-bold text-white text-xs">{{ $order->store ? $order->store->name : 'Merchant Store' }}</h4>
                            <p class="text-[11px] text-slate-400">{{ $order->store->address ?? 'Store Operating Hours Active' }}</p>
                        </div>

                        <div class="bg-slate-950 border border-slate-800/80 rounded-2xl p-3.5 space-y-1">
                            <span class="text-[10px] font-bold uppercase text-emerald-400 block"><i class="fa-solid fa-location-dot me-1"></i> Customer Dropoff Address:</span>
                            <h4 class="font-bold text-white text-xs">{{ $order->buyer ? $order->buyer->name : 'Customer' }}</h4>
                            <p class="text-[11px] text-slate-300 whitespace-pre-line leading-relaxed">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                </div>

                <!-- Claim Task Form -->
                <form action="{{ route('rider.pool.accept', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-slate-950 font-black text-xs uppercase tracking-wider rounded-2xl transition-all shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-hand-holding-box"></i> Accept & Claim Delivery Task
                    </button>
                </form>

            </div>
        @empty
            <div class="col-span-full bg-slate-900/90 border border-slate-800 rounded-3xl p-16 text-center space-y-3 shadow-xl">
                <i class="fa-solid fa-boxes-stacked text-5xl text-slate-700 block mb-2"></i>
                <h3 class="font-heading font-black text-xl text-white">No Available Pool Orders</h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">There are no orders ready for rider pickup at this time. Check back shortly!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $availableOrders->links() }}
    </div>

</div>
@endsection
