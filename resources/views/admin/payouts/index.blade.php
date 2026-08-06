@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div>
        <h2 class="font-heading font-black text-2xl text-white">Escrow Payout Requests</h2>
        <p class="text-xs text-slate-400 mt-1">Manage vendor earnings withdrawal payouts and process escrow transfers</p>
    </div>

    <!-- Payouts Table Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
        @if($payouts->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="p-3.5 rounded-l-xl">Payout ID</th>
                            <th class="p-3.5">Vendor / User</th>
                            <th class="p-3.5">Requested Amount</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5">Requested Date</th>
                            <th class="p-3.5 text-right rounded-r-xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @foreach($payouts as $payout)
                            <tr class="hover:bg-slate-800/40 transition-all">
                                <td class="p-3.5 font-bold text-sky-400">#PAY-{{ $payout->id }}</td>
                                <td class="p-3.5">
                                    <div class="font-semibold text-white">{{ $payout->user->name ?? 'Vendor User' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $payout->store->name ?? ($payout->user && $payout->user->store ? $payout->user->store->name : 'Merchant') }}</div>
                                </td>
                                <td class="p-3.5 font-heading font-extrabold text-emerald-400 text-sm">
                                    ${{ number_format($payout->amount, 2) }}
                                </td>
                                <td class="p-3.5">
                                    @if($payout->status === 'pending')
                                        <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Pending</span>
                                    @elseif(in_array($payout->status, ['paid', 'processed', 'approved']))
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Processed</span>
                                    @else
                                        <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">{{ $payout->status }}</span>
                                    @endif
                                </td>
                                <td class="p-3.5 text-slate-400">{{ $payout->created_at->format('M d, Y') }}</td>
                                <td class="p-3.5 text-right">
                                    @if($payout->status === 'pending')
                                        <form method="POST" action="{{ route('admin.payouts.process', $payout) }}" class="inline-flex gap-2">
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit" class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                                Mark as Paid
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payouts.process', $payout) }}" class="inline-flex gap-2">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="bg-rose-500/15 border border-rose-500/30 text-rose-400 hover:bg-rose-500/25 px-3 py-1.5 rounded-xl font-semibold transition-all">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-500 text-[11px] font-semibold">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-800">
                {{ $payouts->links() }}
            </div>
        @else
            <div class="bg-slate-950/60 rounded-2xl p-8 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-wallet text-2xl text-slate-500 mb-2"></i>
                <p>No payout requests recorded.</p>
            </div>
        @endif
    </div>

</div>
@endsection
