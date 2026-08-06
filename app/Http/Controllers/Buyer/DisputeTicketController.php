<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisputeTicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'subject' => 'required|string|max:255',
            'reason' => 'required|string|max:2000'
        ]);

        $order = Order::findOrFail($request->order_id);
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        Dispute::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'reason' => $request->reason,
            'status' => 'open'
        ]);

        return back()->with('success', 'Dispute complaint submitted to platform administrator for review.');
    }
}