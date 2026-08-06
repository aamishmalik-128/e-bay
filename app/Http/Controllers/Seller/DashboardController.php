<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('seller.store.edit')->with('warning', 'Please complete your store setup to start selling.');
        }

        // Financial & Performance metrics
        $totalEarnings = Order::where('store_id', $store->id)
            ->where('payment_status', 'released_to_seller')
            ->sum('seller_earnings');

        $pendingEscrow = Order::where('store_id', $store->id)
            ->where('payment_status', 'escrow_held')
            ->sum('seller_earnings');

        $totalProducts = Product::where('store_id', $store->id)->count();

        $pendingOrdersCount = Order::where('store_id', $store->id)
            ->whereIn('order_status', ['pending', 'accepted', 'processing', 'ready_for_pickup'])
            ->count();

        $recentOrders = Order::where('store_id', $store->id)
            ->with(['buyer', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'store', 
            'totalEarnings', 
            'pendingEscrow', 
            'totalProducts', 
            'pendingOrdersCount', 
            'recentOrders'
        ));
    }
}

