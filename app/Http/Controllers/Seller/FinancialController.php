<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancialController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $store = $user->store;

        $releasedEarnings = Order::where('store_id', $store->id)
            ->where('payment_status', 'released_to_seller')
            ->sum('seller_earnings');

        $pendingEscrow = Order::where('store_id', $store->id)
            ->where('payment_status', 'escrow_held')
            ->sum('seller_earnings');

        $totalWithdrawn = Payout::where('user_id', $user->id)
            ->where('status', 'processed')
            ->sum('amount');

        $availableBalance = max(0, $releasedEarnings - $totalWithdrawn);
        $payouts = Payout::where('user_id', $user->id)->latest()->paginate(10);

        return view('seller.financials.index', compact(
            'releasedEarnings', 'pendingEscrow', 'totalWithdrawn', 
            'availableBalance', 'payouts'
        ));
    }

    public function requestPayout(Request $request)
    {
        $user = Auth::user();
        $store = $user->store;

        $releasedEarnings = Order::where('store_id', $store->id)
            ->where('payment_status', 'released_to_seller')
            ->sum('seller_earnings');

        $totalWithdrawnOrPending = Payout::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processed'])
            ->sum('amount');

        $availableBalance = max(0, $releasedEarnings - $totalWithdrawnOrPending);

        $request->validate([
            'amount' => 'required|numeric|min:10|max:' . $availableBalance,
            'bank_account_info' => 'required|string|max:500',
        ]);

        Payout::create([
            'user_id' => $user->id,
            'user_type' => 'seller',
            'amount' => $request->amount,
            'status' => 'pending',
            'bank_account_info' => $request->bank_account_info,
        ]);

        return back()->with('success', 'Payout withdrawal request submitted to admin.');
    }
}