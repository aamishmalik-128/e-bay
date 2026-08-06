<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('seller.store.edit')->with('warning', 'Please complete your store profile settings first.');
        }

        // Fetch recent chat conversations for this store
        $conversations = ChatMessage::whereHas('order', function ($query) use ($store) {
            $query->where('store_id', $store->id);
        })
        ->with(['sender', 'receiver', 'order'])
        ->latest()
        ->get()
        ->groupBy('order_id');

        $activeOrder = null;
        $messages = collect();

        if ($request->has('order_id')) {
            $activeOrder = Order::with(['buyer'])->findOrFail($request->order_id);
            $messages = ChatMessage::where('order_id', $activeOrder->id)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('seller.chat.index', compact('conversations', 'activeOrder', 'messages'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        $chat = ChatMessage::create([
            'order_id' => $request->order_id,
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // Dispatch real-time WebSocket event via Reverb
        broadcast(new \App\Events\ChatMessageSent($chat))->toOthers();

        return back()->with('success', 'Message sent.');
    }
}