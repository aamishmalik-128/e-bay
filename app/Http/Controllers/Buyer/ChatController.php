<?php

namespace App\Http\Controllers\Buyer;
use App\Events\ChatMessageSent;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show(Order $order)
    {
        $user = Auth::user();

        // Spam Prevention Rule: Buyer can only chat if they own this order
        if ($order->buyer_id !== $user->id) {
            abort(403, 'You can only message vendors for your own orders.');
        }

        $order->load(['store.seller']);

        // Retrieve existing conversation history
        $messages = ChatMessage::where('order_id', $order->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('buyer.chat.show', compact('order', 'messages'));
    }



public function sendMessage(Request $request, Order $order)
{
    $user = Auth::user();

    if ($order->buyer_id !== $user->id) {
        abort(403);
    }

    $request->validate([
        'message' => 'required|string|max:1000'
    ]);

    $chat = ChatMessage::create([
        'order_id' => $order->id,
        'sender_id' => $user->id,
        'receiver_id' => $order->store->user_id,
        'message' => $request->message,
    ]);

    // Dispatch real-time WebSocket event via Reverb
    broadcast(new ChatMessageSent($chat))->toOthers();

    return back()->with('success', 'Message sent.');
}
}