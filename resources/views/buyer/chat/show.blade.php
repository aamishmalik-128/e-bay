@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/20 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <h1 class="font-heading font-black text-2xl text-white">Vendor Direct Chat</h1>
                <p class="text-xs text-slate-400">Order #{{ $order->order_number }} &bull; Store: <strong class="text-slate-200">{{ $order->store->name ?? 'Merchant' }}</strong></p>
            </div>
        </div>

        <a href="{{ route('buyer.orders.show', $order) }}" class="px-4 py-2 bg-slate-900 border border-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-semibold self-start sm:self-auto">
            &larr; Back to Order Details
        </a>
    </div>

    <!-- Chat Box Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl flex flex-col h-[550px]">
        
        <!-- Chat Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-xs font-bold text-slate-200">Store Vendor Support</span>
            </div>
            <span class="text-[11px] text-slate-400 font-mono">Order #{{ $order->order_number }}</span>
        </div>

        <!-- Chat Container (Scrollable Messages Area) -->
        <div class="chat-container flex-1 overflow-y-auto py-6 px-2 space-y-4 no-scrollbar">
            @forelse($messages as $msg)
                @php $isMe = ($msg->sender_id === Auth::id()); @endphp
                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] rounded-2xl p-4 space-y-1 shadow-md {{ $isMe ? 'bg-gradient-to-r from-sky-500 to-indigo-600 text-white rounded-br-none' : 'bg-slate-950 border border-slate-800 text-slate-200 rounded-bl-none' }}">
                        <div class="text-[10px] font-bold opacity-80 flex items-center justify-between gap-4">
                            <span>{{ $msg->sender->name ?? 'User' }}</span>
                            <span class="text-[9px] opacity-60 font-mono">{{ $msg->created_at->format('h:i A') }}</span>
                        </div>
                        <p class="text-xs leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-center text-slate-500 text-xs py-12 space-y-2">
                    <i class="fa-solid fa-comments text-4xl text-slate-700"></i>
                    <p>No messages exchanged yet. Send a message to start direct chat with vendor!</p>
                </div>
            @endforelse
        </div>

        <!-- Chat Input Form -->
        <div class="pt-4 border-t border-slate-800">
            <form action="{{ route('buyer.chat.send', $order) }}" method="POST" class="flex gap-3">
                @csrf
                <input type="text" name="message" required placeholder="Type your message to vendor..." 
                       class="flex-1 bg-slate-950 border border-slate-800 text-white text-xs rounded-2xl px-4 py-3 focus:outline-none focus:border-sky-500 shadow-inner">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs rounded-2xl transition-all shadow-lg shadow-sky-500/20 flex items-center gap-2">
                    <span>Send</span> <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>

    </div>

</div>

<!-- Real-time Echo Listener -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderId = {{ $order->id }};
    const currentUserId = {{ Auth::id() }};
    const chatContainer = document.querySelector('.chat-container');
    
    // Auto scroll chat to bottom
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    if (window.Echo) {
        window.Echo.private('chat.' + orderId)
            .listen('.message.sent', (e) => {
                const isMe = e.message.sender_id === currentUserId;
                const senderName = e.message.sender ? e.message.sender.name : 'Vendor';
                
                const msgHtml = `
                    <div class="flex ${isMe ? 'justify-end' : 'justify-start'}">
                        <div class="max-w-[75%] rounded-2xl p-4 space-y-1 shadow-md ${isMe ? 'bg-gradient-to-r from-sky-500 to-indigo-600 text-white rounded-br-none' : 'bg-slate-950 border border-slate-800 text-slate-200 rounded-bl-none'}">
                            <div class="text-[10px] font-bold opacity-80 flex items-center justify-between gap-4">
                                <span>${senderName}</span>
                                <span class="text-[9px] opacity-60 font-mono">Just now</span>
                            </div>
                            <p class="text-xs leading-relaxed whitespace-pre-line">${e.message.message}</p>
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
@endsection
