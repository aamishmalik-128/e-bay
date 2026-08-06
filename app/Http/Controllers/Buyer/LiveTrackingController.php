<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DeliveryTracking;
use Illuminate\Support\Facades\Auth;

class LiveTrackingController extends Controller
{
    public function show(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $latestLocation = DeliveryTracking::where('order_id', $order->id)
            ->latest()
            ->first();

        return view('buyer.tracking.show', compact('order', 'latestLocation'));
    }
}