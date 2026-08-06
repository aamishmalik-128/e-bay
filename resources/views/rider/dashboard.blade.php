@extends('layouts.rider')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Rider Fulfillment Portal</h1>
            <p class="text-xs text-slate-400 mt-1">Accept delivery tasks, update doorstep progress, and broadcast live GPS location.</p>
        </div>

        <a href="{{ route('rider.pool.index') }}" class="px-5 py-3 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-slate-950 font-black text-xs uppercase tracking-wider rounded-2xl transition-all shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-boxes-stacked"></i> Browse Available Pool ({{ $availableOrdersCount }})
        </a>
    </div>

    <!-- Earnings & Performance Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

        <!-- Active Duty Earnings Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden shadow-xl">
            <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-emerald-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Delivery Payouts</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <span class="font-heading font-black text-3xl text-emerald-400">${{ number_format($totalEarnings, 2) }}</span>
            <p class="text-[11px] text-slate-400 mt-2">Earned from completed doorstep fulfillments.</p>
        </div>

        <!-- Completed Deliveries Count Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden shadow-xl">
            <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-sky-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Completed Orders</span>
                <div class="w-10 h-10 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <span class="font-heading font-black text-3xl text-white">{{ $completedDeliveriesCount }}</span>
            <p class="text-[11px] text-slate-400 mt-2">Successful doorstep deliveries logged.</p>
        </div>

        <!-- Available Pool Tasks Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden shadow-xl">
            <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-amber-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Available Pool Tasks</span>
                <div class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
            </div>
            <span class="font-heading font-black text-3xl text-amber-400">{{ $availableOrdersCount }}</span>
            <p class="text-[11px] text-slate-400 mt-2">Ready for instant rider claim.</p>
        </div>

    </div>

    <!-- Active Delivery Task Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-emerald-400 animate-ping me-1"></div>
                <h2 class="font-heading font-black text-xl text-white">Active Delivery Duty</h2>
            </div>

            @if($activeTask)
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/20">
                    Status: {{ str_replace('_', ' ', $activeTask->order_status) }}
                </span>
            @endif
        </div>

        @if($activeTask)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 bg-slate-950/80 border border-slate-800 rounded-2xl p-6">
                
                <!-- Order & Store Pickup -->
                <div class="space-y-3">
                    <span class="text-[10px] uppercase font-bold text-sky-400 tracking-wider">Step 1: Store Pickup</span>
                    <h3 class="font-heading font-bold text-lg text-white">#{{ $activeTask->order_number }}</h3>
                    
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-3 space-y-1">
                        <div class="flex items-center gap-2 text-xs font-bold text-white">
                            <i class="fa-solid fa-store text-sky-400"></i> {{ $activeTask->store ? $activeTask->store->name : 'Store Merchant' }}
                        </div>
                        <p class="text-[11px] text-slate-400">Store Contact: {{ $activeTask->store->phone ?? 'Registered Seller' }}</p>
                    </div>
                </div>

                <!-- Buyer Dropoff Details -->
                <div class="space-y-3">
                    <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider">Step 2: Doorstep Dropoff</span>
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-3 space-y-1">
                        <div class="flex items-center gap-2 text-xs font-bold text-white">
                            <i class="fa-solid fa-user-check text-emerald-400"></i> {{ $activeTask->buyer->name ?? 'Customer' }}
                        </div>
                        <p class="text-[11px] text-slate-300 whitespace-pre-line leading-relaxed">{{ $activeTask->shipping_address }}</p>
                    </div>
                </div>

                <!-- Actions & GPS Broadcaster -->
                <div class="flex flex-col justify-between space-y-3">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Rider Delivery Fee Payout</span>
                        <div class="font-heading font-black text-2xl text-emerald-400 mt-1">${{ number_format($activeTask->delivery_fee, 2) }}</div>
                    </div>

                    <div class="space-y-2">
                        <a href="{{ route('rider.delivery.show', $activeTask) }}" class="w-full py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-slate-950 font-black text-xs uppercase tracking-wider rounded-xl transition-all shadow-md shadow-amber-500/20 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-clipboard-check"></i> Update Progress & Photo Proof
                        </a>
                        <a href="{{ route('rider.broadcast.view', $activeTask) }}" class="w-full py-2.5 bg-slate-900 border border-sky-500/40 hover:bg-sky-500/10 text-sky-400 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-location-crosshairs animate-spin"></i> Broadcast Live GPS Location
                        </a>
                    </div>
                </div>

            </div>
        @else
            <div class="py-12 text-center text-slate-500 text-xs space-y-3">
                <div class="w-16 h-16 rounded-full bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 text-2xl mx-auto">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <h3 class="font-heading font-bold text-base text-white">No Active Delivery Task</h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">You currently don't have an in-progress delivery task. Check the available pool to claim one!</p>
                <a href="{{ route('rider.pool.index') }}" class="inline-block px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition-all shadow-lg shadow-amber-500/20">
                    Browse Order Pickup Pool &rarr;
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
