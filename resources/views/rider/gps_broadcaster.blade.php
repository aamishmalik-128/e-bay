@extends('layouts.rider')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="gpsBroadcaster({{ $order->id }})">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading font-black text-3xl text-white">Live GPS Location Broadcaster</h1>
            <p class="text-xs text-slate-400 mt-1">Broadcast real-time coordinates to buyer for Order #{{ $order->order_number }}.</p>
        </div>

        <a href="{{ route('rider.delivery.show', $order) }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Delivery Task
        </a>
    </div>

    <!-- Live GPS Control Panel -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-sky-400 animate-ping"></div>
                <h3 class="font-heading font-bold text-white text-lg">GPS Coordinates Broadcast Hub</h3>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider" 
                  :class="isBroadcasting ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-400'">
                <span x-text="isBroadcasting ? '● LIVE BROADCASTING' : 'OFFLINE'"></span>
            </span>
        </div>

        <!-- Coordinates Status Display -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-950 border border-slate-800 rounded-2xl p-5">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-500 block">Latitude</span>
                <span class="font-mono font-bold text-sky-400 text-base" x-text="lat || '37.7749'">37.7749</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-500 block">Longitude</span>
                <span class="font-mono font-bold text-sky-400 text-base" x-text="lng || '-122.4194'">-122.4194</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-500 block">Last Broadcast Log</span>
                <span class="font-mono text-xs text-slate-300" x-text="lastBroadcastTime || 'Waiting...'">Waiting...</span>
            </div>
        </div>

        <!-- Broadcast Control Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <button type="button" @click="toggleBroadcasting()" 
                    :class="isBroadcasting ? 'bg-rose-500 hover:bg-rose-400 text-white' : 'bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white'"
                    class="flex-1 py-4 font-black text-xs uppercase tracking-wider rounded-2xl transition-all shadow-xl flex items-center justify-center gap-2">
                <i class="fa-solid" :class="isBroadcasting ? 'fa-stop' : 'fa-play'"></i>
                <span x-text="isBroadcasting ? 'Stop GPS Broadcast' : 'Start Auto GPS Broadcaster (Geolocation API)'"></span>
            </button>

            <button type="button" @click="sendManualBroadcast()" 
                    class="px-6 py-4 bg-slate-950 border border-slate-800 hover:bg-slate-800 text-slate-200 font-bold text-xs rounded-2xl transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-paper-plane text-amber-400"></i> Send Test Signal
            </button>
        </div>

        <!-- Success Log Banner -->
        <div x-show="statusMsg" x-transition class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-xl p-3 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> <span x-text="statusMsg"></span>
        </div>
    </div>

</div>

<script>
    function gpsBroadcaster(orderId) {
        return {
            orderId: orderId,
            lat: 37.7749,
            lng: -122.4194,
            isBroadcasting: false,
            watchId: null,
            lastBroadcastTime: null,
            statusMsg: '',

            toggleBroadcasting() {
                if (this.isBroadcasting) {
                    if (this.watchId) navigator.geolocation.clearWatch(this.watchId);
                    this.isBroadcasting = false;
                    this.statusMsg = 'Broadcaster stopped.';
                } else {
                    this.isBroadcasting = true;
                    if (navigator.geolocation) {
                        this.watchId = navigator.geolocation.watchPosition(
                            (pos) => {
                                this.lat = pos.coords.latitude;
                                this.lng = pos.coords.longitude;
                                this.sendBroadcast(this.lat, this.lng);
                            },
                            (err) => {
                                // Fallback simulation if browser geolocation denied
                                this.sendManualBroadcast();
                            },
                            { enableHighAccuracy: true, timeout: 5000 }
                        );
                    } else {
                        this.sendManualBroadcast();
                    }
                }
            },

            sendManualBroadcast() {
                // Slightly randomize coordinates for simulation
                this.lat = (37.7749 + (Math.random() - 0.5) * 0.01).toFixed(6);
                this.lng = (-122.4194 + (Math.random() - 0.5) * 0.01).toFixed(6);
                this.sendBroadcast(this.lat, this.lng);
            },

            sendBroadcast(lat, lng) {
                fetch('/rider/broadcast/' + this.orderId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ latitude: lat, longitude: lng })
                })
                .then(res => res.json())
                .then(data => {
                    this.lastBroadcastTime = new Date().toLocaleTimeString();
                    this.statusMsg = data.status || 'GPS Signal Sent!';
                })
                .catch(err => {
                    console.error('GPS Broadcast Error:', err);
                });
            }
        }
    }
</script>
@endsection
