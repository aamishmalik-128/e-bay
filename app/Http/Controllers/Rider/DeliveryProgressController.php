<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryProgressController extends Controller
{
    public function show(Order $order)
    {
        $user = Auth::user();

        if ($order->rider_id !== $user->id) {
            abort(403, 'Unauthorized access to this delivery task.');
        }

        $order->load(['store', 'buyer', 'items']);
        return view('rider.delivery.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        if ($order->rider_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'order_status' => 'required|in:on_the_way,delivered',
            'proof_photo' => 'required_if:order_status,delivered|nullable|image|mimes:jpeg,png,jpg,webp|max:4096'
        ]);

        $data = ['order_status' => $request->order_status];

        if ($request->order_status === 'delivered') {
            if ($request->hasFile('proof_photo')) {
                $data['proof_of_delivery_photo'] = $request->file('proof_photo')->store('deliveries/proofs', 'public');
            }
            $data['delivered_at'] = now();
            // Release funds from escrow to seller automatically upon verified delivery
            $data['payment_status'] = 'released_to_seller';
        }

        $order->update($data);

        $msg = $request->order_status === 'delivered' 
            ? 'Order marked as Delivered with photo proof! Delivery fee added to your balance.'
            : 'Delivery status updated to On The Way!';

        return redirect()->route('rider.dashboard')->with('success', $msg);
    }
}