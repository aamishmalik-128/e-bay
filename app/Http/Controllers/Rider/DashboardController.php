<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Active delivery task assigned to this rider
        $activeTask = Order::where('rider_id', $user->id)
            ->whereIn('order_status', ['picked_up', 'on_the_way'])
            ->with(['store', 'buyer'])
            ->first();

        // Total delivery fees earned
        $totalEarnings = Order::where('rider_id', $user->id)
            ->where('order_status', 'delivered')
            ->sum('delivery_fee');

        $completedDeliveriesCount = Order::where('rider_id', $user->id)
            ->where('order_status', 'delivered')
            ->count();

        $availableOrdersCount = Order::whereNull('rider_id')
            ->where('order_status', 'ready_for_pickup')
            ->count();

        return view('rider.dashboard', compact(
            'activeTask', 'totalEarnings', 
            'completedDeliveriesCount', 'availableOrdersCount'
        ));
    }
}