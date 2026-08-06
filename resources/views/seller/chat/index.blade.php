@extends('layouts.seller')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Buyer & Customer Messages</h1>
            <p class="text-xs text-slate-400 mt-1">Communicate directly with buyers regarding active store orders and inquiries.</p>
        </div>
    </div>

    <!-- Main Chat Interface -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 min-h-[500px]">

        <!-- Sidebar: Active Conversations List -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-4 flex flex-col space-y-4">
            <h3 class="font-heading font-bold text-sm text-white px-2">Order Conversations</h3>

            <div class="flex-1 overflow-y-auto space-y-2 pr-1">
                @forelse($conversations as $orderId => $orderMessages)
                    @php
                        $firstMsg = $orderMessages->first();
                        $order = $firstMsg->order;
                        $isCurrent = $activeOrder && $activeOrder->id == $orderId;
                    @endphp
                    <a href="{{ route('seller.chat.index', ['order_id' => $orderId]) }}" 
                       class="p-3.5 rounded-2xl block border transition-all {{ $isCurrent ? 'bg-emerald-500/15 border-emerald-500/30' : 'bg-slate-950/60 border-slate-800/80 hover:bg-slate-800/60' }}">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-mono font-bold text-xs text-white">Order #{{ $order->order_number ?? $orderId }}</span>
                            <span class="text-[10px] text-slate-500">{{ $firstMsg->created_at->format('M d') }}</span>
                        </div>
                        <p class="text-xs text-slate-300 font-medium truncate">
                            {{ $firstMsg->sender_id === Auth::id() ? 'You: ' : '' }}{{ $firstMsg->message }}
                        </p>
                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
                            <span>Buyer: {{ $order->buyer->name ?? 'Customer' }}</span>
                            <span class="capitalize text-emerald-400 font-semibold">{{ str_replace('_', ' ', $order->order_status ?? 'Active') }}</span>
                        </div>
                    </a>
                @empty
                    <div class="py-12 text-center text-slate-500 text-xs">
                        <i class="fa-solid fa-comments text-3xl mb-2 block text-slate-600"></i>
                        No chat conversations available yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Chat Conversation Area -->
        <div class="lg:col-span-2 bg-slate-900/90 border border-slate-800 rounded-3xl p-6 flex flex-col justify-between space-y-4">
            
            @if($activeOrder)
                <!-- Chat Header -->
                <div class="pb-4 border-b border-slate-800 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-bold text-white text-base">Conversation for Order #{{ $activeOrder->order_number }}</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Buyer: <span class="text-slate-200 font-semibold">{{ $activeOrder->buyer->name ?? 'Customer' }}</span> ({{ $activeOrder->buyer->email ?? '' }})</p>
                    </div>
                    <a href="{{ route('seller.orders.show', $activeOrder) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold">
                        View Order &rarr;
                    </a>
                </div>

                <!-- Chat Messages Thread Box -->
                <div class="flex-1 overflow-y-auto space-y-4 min-h-[320px] max-h-[420px] p-2 pr-4">
                    @forelse($messages as $msg)
                        @php
                            $isMe = $msg->sender_id === Auth::id();
                        @endphp
                        <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] text-slate-400 font-semibold">{{ $msg->sender->name ?? ($isMe ? 'You' : 'Buyer') }}</span>
                                <span class="text-[10px] text-slate-500">{{ $msg->created_at->format('h:i A') }}</span>
                            </div>
                            <div class="max-w-md p-3.5 rounded-2xl text-xs leading-relaxed shadow-md {{ $isMe ? 'bg-emerald-500 text-slate-950 font-medium rounded-tr-none' : 'bg-slate-950 border border-slate-800 text-slate-100 rounded-tl-none' }}">
                                {{ $msg->message }}
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-500 text-xs">
                            No messages in this conversation yet. Send a message below to start chatting!
                        </div>
                    @endforelse
                </div>

                <!-- Send Message Form -->
                <form action="{{ route('seller.chat.send') }}" method="POST" class="pt-4 border-t border-slate-800 flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $activeOrder->id }}">
                    <input type="hidden" name="receiver_id" value="{{ $activeOrder->buyer_id }}">

                    <input type="text" name="message" required placeholder="Type your response to the buyer..." 
                           class="flex-1 bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-emerald-500">
                    <button type="submit" class="px-5 py-3 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs rounded-xl transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                        <span>Send</span> <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>

            @else
                <div class="flex-1 flex flex-col items-center justify-center text-slate-500 text-xs py-20">
                    <i class="fa-solid fa-comments text-5xl mb-4 text-slate-700"></i>
                    <p class="font-bold text-slate-300 text-sm">Select an order conversation</p>
                    <p class="text-slate-500 mt-1">Choose a conversation from the left menu to view messages or reply to a buyer.</p>
                </div>
            @endif

        </div>

    </div>

</div>

@if($activeOrder)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderId = {{ $activeOrder->id }};
    const currentUserId = {{ Auth::id() }};
    const chatContainer = document.querySelector('.overflow-y-auto.min-h-\\[320px\\]');

    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    if (window.Echo) {
        window.Echo.private('chat.' + orderId)
            .listen('.message.sent', (e) => {
                const isMe = e.message.sender_id === currentUserId;
                const senderName = e.message.sender ? e.message.sender.name : 'Buyer';
                
                const msgHtml = `
                    <div class="flex flex-col ${isMe ? 'items-end' : 'items-start'}">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] text-slate-400 font-semibold">${senderName}</span>
                            <span class="text-[10px] text-slate-500">Just now</span>
                        </div>
                        <div class="max-w-md p-3.5 rounded-2xl text-xs leading-relaxed shadow-md ${isMe ? 'bg-emerald-500 text-slate-950 font-medium rounded-tr-none' : 'bg-slate-950 border border-slate-800 text-slate-100 rounded-tl-none'}">
                            ${e.message.message}
                        </div>
                    </div>
                `;
                if (chatContainer) {
                    chatContainer.insertAdjacentHTML('beforeend', msgHtml);
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            });
    }
});
</script>
@endif
@endsection
