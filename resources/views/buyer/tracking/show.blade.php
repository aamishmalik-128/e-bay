@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 space-y-8" x-data="buyerLiveTracking({{ $order->id }}, '{{ $latestLocation->latitude ?? 37.7749 }}', '{{ $latestLocation->longitude ?? -122.4194 }}')">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></span>
                <h1 class="font-heading font-black text-3xl text-white">Live Delivery Tracking</h1>
            </div>
            <p class="text-xs text-slate-400 mt-1">Real-time GPS tracking for Order #{{ $order->order_number }}.</p>
        </div>

        <a href="{{ route('buyer.orders.show', $order) }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Order Details
        </a>
    </div>

    <!-- Assigned Rider Info Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-motorcycle"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400">Assigned Delivery Rider</span>
                <h3 class="font-heading font-bold text-white text-base">{{ $order->rider ? $order->rider->name : 'Express Fulfillment Rider' }}</h3>
                <p class="text-xs text-slate-400">Status: <strong class="text-emerald-400 font-semibold uppercase">{{ str_replace('_', ' ', $order->order_status) }}</strong></p>
            </div>
        </div>

        @if($order->rider)
            <div class="px-4 py-2 bg-slate-950 border border-slate-800 rounded-2xl text-xs text-slate-300">
                Contact: <strong class="text-white">{{ $order->rider->phone ?? $order->rider->email }}</strong>
            </div>
        @endif
    </div>

    <!-- Live GPS Coordinates & Radar Panel -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-radar text-sky-400 text-lg animate-spin"></i>
                <h3 class="font-heading font-bold text-white text-base">Live Radar GPS Feed</h3>
            </div>
            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-sky-500/10 text-sky-400 border border-sky-500/20">
                Auto-Updating
            </span>
        </div>

        <!-- Radar Visual Simulation Box -->
        <div class="h-64 bg-slate-950 border border-slate-800 rounded-2xl p-6 flex flex-col items-center justify-center relative overflow-hidden text-center space-y-3">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-sky-500/10 via-transparent to-transparent pointer-events-none"></div>
            
            <div class="w-20 h-20 rounded-full bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-400 text-3xl animate-bounce">
                <i class="fa-solid fa-location-crosshairs"></i>
            </div>

            <div class="space-y-1 relative z-10">
                <h4 class="font-heading font-bold text-white text-base">Package En Route to Destination</h4>
                <div class="flex items-center justify-center gap-3 font-mono text-xs text-sky-400">
                    <span>Lat: <strong x-text="lat">37.7749</strong></span>
                    <span>&bull;</span>
                    <span>Lng: <strong x-text="lng">-122.4194</strong></span>
                </div>
            </div>
        </div>

        <!-- Delivery Address Footer -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 flex items-center justify-between text-xs text-slate-300">
            <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold block">Delivery Address</span>
                <span class="font-semibold text-white whitespace-pre-line">{{ $order->shipping_address }}</span>
            </div>
            <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full text-[10px] font-bold uppercase me-1">
                Escrow Secured
            </span>
        </div>
    </div>

</div>

<script>
    function buyerLiveTracking(orderId, initialLat, initialLng) {
        return {
            orderId: orderId,
            lat: initialLat,
            lng: initialLng,
            init() {
                // Listen for Echo WebSocket events if window.Echo is configured
                if (window.Echo) {
                    window.Echo.private('order-tracking.' + this.orderId)
                        .listen('.location.updated', (e) => {
                            this.lat = e.latitude;
                            this.lng = e.longitude;
                        });
                }
            }
        }
    }
</script>
@endsection
