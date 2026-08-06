<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderPoolController extends Controller
{
    public function index()
    {
        // Available orders ready for pickup that have not been claimed by any rider yet
        $availableOrders = Order::whereNull('rider_id')
            ->where('order_status', 'ready_for_pickup')
            ->with(['store', 'buyer', 'items'])
            ->latest()
            ->paginate(10);

        return view('rider.orders.pool', compact('availableOrders'));
    }

    public function acceptTask(Request $request, Order $order)
    {
        $user = Auth::user();

        // Check if rider already has an active task
        $existingActiveTask = Order::where('rider_id', $user->id)
            ->whereIn('order_status', ['picked_up', 'on_the_way'])
            ->exists();

        if ($existingActiveTask) {
            return back()->with('error', 'You already have an active delivery task in progress.');
        }

        if ($order->rider_id !== null || $order->order_status !== 'ready_for_pickup') {
            return back()->with('error', 'This order has already been claimed by another rider.');
        }

        $order->update([
            'rider_id' => $user->id,
            'order_status' => 'picked_up'
        ]);

        return redirect()->route('rider.dashboard')->with('success', 'Delivery task accepted! Proceed to store for pickup.');
    }
}