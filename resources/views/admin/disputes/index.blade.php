@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div>
        <h2 class="font-heading font-black text-2xl text-white">Disputes & Order Arbitration</h2>
        <p class="text-xs text-slate-400 mt-1">Review buyer dispute claims, examine buyer-seller chat logs, and issue refunds or payout releases</p>
    </div>

    <!-- Disputes Table Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
        @if($disputes->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="p-3.5 rounded-l-xl">Dispute ID</th>
                            <th class="p-3.5">Order Number</th>
                            <th class="p-3.5">Complainant</th>
                            <th class="p-3.5">Reason</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5">Opened Date</th>
                            <th class="p-3.5 text-right rounded-r-xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @foreach($disputes as $dispute)
                            <tr class="hover:bg-slate-800/40 transition-all">
                                <td class="p-3.5 font-bold text-rose-400">#DIS-{{ $dispute->id }}</td>
                                <td class="p-3.5 font-semibold text-sky-400">#{{ $dispute->order->order_number ?? $dispute->order_id }}</td>
                                <td class="p-3.5 text-white font-medium">{{ $dispute->user->name ?? 'Buyer #' . $dispute->user_id }}</td>
                                <td class="p-3.5 text-slate-300 font-semibold max-w-xs truncate">{{ $dispute->reason ?? 'Item not received / defective' }}</td>
                                <td class="p-3.5">
                                    @if($dispute->status === 'open')
                                        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Open</span>
                                    @else
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Resolved</span>
                                    @endif
                                </td>
                                <td class="p-3.5 text-slate-400">{{ $dispute->created_at->format('M d, Y') }}</td>
                                <td class="p-3.5 text-right">
                                    <a href="{{ route('admin.disputes.show', $dispute) }}" class="bg-sky-500/15 border border-sky-500/30 text-sky-400 hover:bg-sky-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all inline-flex items-center gap-1">
                                        <i class="fa-solid fa-gavel"></i> Arbitrate
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-800">
                {{ $disputes->links() }}
            </div>
        @else
            <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-scale-balanced text-2xl text-emerald-400 mb-2"></i>
                <p>No active disputes currently logged.</p>
            </div>
        @endif
    </div>

</div>
@endsection
