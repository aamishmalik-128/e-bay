<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Dispute;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index()
    {
        $disputes = Dispute::with(['order', 'user'])->latest()->paginate(15);
        return view('admin.disputes.index', compact('disputes'));
    }
     public function show(Dispute $dispute)
    {
        $dispute->load(['order.buyer', 'order.store.seller', 'order.items', 'user']);
        
        // Fetch order chat log between buyer and seller for arbitration
        $chatLogs = ChatMessage::where('order_id', $dispute->order_id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();
        return view('admin.disputes.show', compact('dispute', 'chatLogs'));
    }

     public function resolve(Request $request, Dispute $dispute)
    {
        $request->validate([
            'resolution' => 'required|in:refund_buyer,release_to_seller',
            'admin_notes' => 'required|string|max:1000'
        ]);
        $dispute->update([
            'status' => 'resolved',
            'resolution' => $request->resolution,
            'admin_notes' => $request->admin_notes
        ]);
        if ($request->resolution === 'refund_buyer') {
            $dispute->order->update(['payment_status' => 'refunded', 'order_status' => 'cancelled']);
        } else {
            $dispute->order->update(['payment_status' => 'released_to_seller']);
        }
        return back()->with('success', 'Dispute has been officially resolved.');
    }
}
