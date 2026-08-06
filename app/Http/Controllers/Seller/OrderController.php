<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $store = Auth::user()->store;
        $status = $request->get('status', 'all');

        $query = Order::where('store_id', $store->id)->with(['buyer', 'items']);
        if ($status !== 'all') {
            $query->where('order_status', $status);
        }

        $orders = $query->latest()->paginate(15);
        return view('seller.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $store = Auth::user()->store;
        if ($order->store_id !== $store->id) {
            abort(403);
        }

        $order->load(['buyer', 'rider', 'items.product']);
        return view('seller.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $store = Auth::user()->store;
        if ($order->store_id !== $store->id) {
            abort(403);
        }

        $request->validate([
            'order_status' => 'required|in:accepted,processing,ready_for_pickup,cancelled'
        ]);

        $order->update(['order_status' => $request->order_status]);

        return back()->with('success', 'Order status updated to ' . str_replace('_', ' ', ucfirst($request->order_status)));
    }
}