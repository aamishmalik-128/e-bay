@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.disputes.index') }}" class="text-xs text-sky-400 hover:text-sky-300 font-semibold">&larr; Back to Disputes</a>
                <span class="text-slate-600">/</span>
                <span class="text-xs text-rose-400 font-bold">#DIS-{{ $dispute->id }}</span>
            </div>
            <h2 class="font-heading font-black text-2xl text-white mt-1">Dispute Arbitration & Resolution</h2>
        </div>

        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 text-xs font-extrabold px-3.5 py-1.5 rounded-full uppercase">
            Status: {{ $dispute->status }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left 8 Cols: Dispute Details & Chat Log Timeline -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Dispute Details Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-3">
                <h3 class="font-heading font-bold text-lg text-white">Dispute Reason</h3>
                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 text-xs text-slate-300">
                    <p class="font-bold text-rose-400 mb-1">{{ $dispute->reason ?? 'Item Complaint' }}</p>
                    <p class="text-slate-400 leading-relaxed">{{ $dispute->description ?? 'The buyer submitted a dispute claim for this order.' }}</p>
                </div>
            </div>

            <!-- Buyer-Seller Chat Log History -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-heading font-bold text-lg text-white">Order Chat History Log</h3>
                    <span class="text-xs text-slate-400">{{ $chatLogs->count() }} messages logged</span>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 max-h-[400px] overflow-y-auto space-y-3 text-xs">
                    @forelse($chatLogs as $message)
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 space-y-1">
                            <div class="flex justify-between items-center text-[10px]">
                                <span class="font-bold text-sky-400">{{ $message->sender->name ?? 'User #' . $message->sender_id }}</span>
                                <span class="text-slate-500">{{ $message->created_at->format('M d, H:i') }}</span>
                            </div>
                            <p class="text-slate-300 leading-relaxed">{{ $message->message }}</p>
                        </div>
                    @empty
                        <div class="text-center text-slate-500 py-6">
                            <i class="fa-regular fa-comments text-2xl mb-1"></i>
                            <p>No chat history available for this order.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right 4 Cols: Order Summary & Official Resolution Form -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Order Info Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-4">
                <h3 class="font-heading font-bold text-lg text-white">Order Info</h3>
                
                <div class="space-y-2 text-xs text-slate-300 border-b border-slate-800 pb-4">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Order Number:</span>
                        <span class="font-bold text-sky-400">#{{ $dispute->order->order_number ?? $dispute->order_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Buyer:</span>
                        <span class="font-semibold text-white">{{ $dispute->order->buyer->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Vendor Store:</span>
                        <span class="font-semibold text-white">{{ $dispute->order->store->store_name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Grand Total:</span>
                        <span class="font-heading font-black text-emerald-400 text-sm">${{ number_format($dispute->order->grand_total ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Official Arbitration Resolution Form -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-4">
                <h3 class="font-heading font-bold text-lg text-white">Issue Final Ruling</h3>

                @if($dispute->status !== 'resolved')
                    <form method="POST" action="{{ route('admin.disputes.resolve', $dispute) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Arbitration Ruling</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 bg-slate-950 border border-slate-800 p-3 rounded-xl cursor-pointer hover:border-sky-500/50">
                                    <input type="radio" name="resolution" value="refund_buyer" required class="text-sky-500">
                                    <div>
                                        <div class="font-bold text-xs text-rose-400">Refund Buyer</div>
                                        <div class="text-[10px] text-slate-400">Return escrow funds to buyer account</div>
                                    </div>
                                </label>

                                <label class="flex items-center gap-2 bg-slate-950 border border-slate-800 p-3 rounded-xl cursor-pointer hover:border-sky-500/50">
                                    <input type="radio" name="resolution" value="release_to_seller" required class="text-sky-500">
                                    <div>
                                        <div class="font-bold text-xs text-emerald-400">Release to Vendor</div>
                                        <div class="text-[10px] text-slate-400">Release escrow payment to seller balance</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Admin Findings & Notes</label>
                            <textarea name="admin_notes" rows="4" placeholder="Explain the rationale for this decision..." required
                                      class="w-full bg-slate-950 border border-slate-800 text-slate-100 text-xs rounded-xl p-3 focus:outline-none focus:border-sky-500"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs py-3 rounded-xl transition-all shadow-lg shadow-sky-500/20 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-gavel"></i> Confirm & Resolve Dispute
                        </button>
                    </form>
                @else
                    <div class="bg-slate-950 border border-emerald-500/30 text-emerald-400 p-4 rounded-2xl text-xs space-y-2">
                        <div class="font-bold uppercase"><i class="fa-solid fa-circle-check"></i> Dispute Resolved</div>
                        <p class="text-slate-300">Resolution: <strong class="text-white">{{ $dispute->resolution }}</strong></p>
                        <p class="text-slate-400 italic">"{{ $dispute->admin_notes }}"</p>
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection
