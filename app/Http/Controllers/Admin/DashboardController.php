<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Store;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $totalSales = Order::where('payment_status', '!=','unpaid')->sum('grand_total');

        $activeVendorsCount = Store::where('status','approved')->count();
        $pendingVendorsCount = Store::where('status', 'pending')->count();
        $pendingPayoutsAmount = Payout::where('status', 'pending')->sum('amount');
        $openDisputesCount = Dispute::where('status', 'open')->count();

        $recentOrders = Order::with(['buyer','store'])->latest()->take(5)->get();
        $pendingVendors = Store::with('seller')->where('status', 'pending')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSales', 'activeVendorsCount', 'pendingVendorsCount',
            'pendingPayoutsAmount', 'openDisputesCount', 'recentOrders', 'pendingVendors'
        ));
    }   
}
