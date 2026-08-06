<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DeliveryTracking;
use App\Events\RiderLocationUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GpsBroadcasterController extends Controller
{
    public function showBroadcaster(Order $order)
    {
        if ($order->rider_id !== Auth::id()) {
            abort(403);
        }

        return view('rider.gps_broadcaster', compact('order'));
    }

    public function broadcast(Request $request, Order $order)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        if ($order->rider_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Store latest tracking point in database
        DeliveryTracking::create([
            'order_id' => $order->id,
            'rider_id' => Auth::id(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        // Broadcast to buyer via Laravel Reverb WebSockets
        broadcast(new RiderLocationUpdated($order->id, $request->latitude, $request->longitude))->toOthers();

        return response()->json(['status' => 'Coordinates broadcasted successfully']);
    }
}