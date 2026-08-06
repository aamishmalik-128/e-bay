@extends('layouts.seller')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-black text-white">Financials & Earnings</h1>
            <p class="text-xs text-slate-400 mt-1">Real-time revenue tracking, held escrow funds, and bank withdrawal requests.</p>
        </div>
    </div>

    <!-- Balance Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Available Balance -->
        <div class="bg-gradient-to-br from-emerald-950/60 to-slate-900 border border-emerald-500/30 rounded-3xl p-5 relative overflow-hidden">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider">Available for Withdrawal</span>
            <h3 class="font-heading text-2xl font-black text-white mt-2">${{ number_format($availableBalance, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Released earnings minus withdrawals.</p>
        </div>

        <!-- Held in Escrow -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Held in Escrow</span>
            <h3 class="font-heading text-2xl font-black text-amber-400 mt-2">${{ number_format($pendingEscrow, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Pending customer delivery clearance.</p>
        </div>

        <!-- Lifetime Released Earnings -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Cleared Earnings</span>
            <h3 class="font-heading text-2xl font-black text-white mt-2">${{ number_format($releasedEarnings, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Cleared revenue from delivered orders.</p>
        </div>

        <!-- Total Withdrawn -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Withdrawn</span>
            <h3 class="font-heading text-2xl font-black text-sky-400 mt-2">${{ number_format($totalWithdrawn, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Processed bank transfers.</p>
        </div>

    </div>

    <!-- Payout Request Form & History Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Request Payout Form (Left Column) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 h-fit">
            <div>
                <h3 class="font-heading font-bold text-lg text-white">Withdraw Funds</h3>
                <p class="text-xs text-slate-400 mt-0.5">Request a payout to your registered bank account.</p>
            </div>

            @if($availableBalance < 10)
                <div class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 text-amber-400 text-xs font-medium">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Minimum withdrawal threshold is $10.00.
                </div>
            @endif

            <form action="{{ route('seller.financials.payout') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Withdrawal Amount ($)</label>
                    <input type="number" step="0.01" min="10" max="{{ $availableBalance }}" name="amount" value="{{ old('amount') }}" required {{ $availableBalance < 10 ? 'disabled' : '' }} placeholder="Enter amount (Min $10)" 
                           class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Bank & Account Details</label>
                    <textarea name="bank_account_info" rows="3" required {{ $availableBalance < 10 ? 'disabled' : '' }} placeholder="Bank Name, Account Holder, Routing/IBAN..." 
                              class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50">{{ old('bank_account_info') }}</textarea>
                </div>

                <button type="submit" {{ $availableBalance < 10 ? 'disabled' : '' }} 
                        class="w-full py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-emerald-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
                    Submit Withdrawal Request
                </button>
            </form>
        </div>

        <!-- Past Payout History (Right 2 Columns) -->
        <div class="lg:col-span-2 bg-slate-900/90 border border-slate-800 rounded-3xl p-6 space-y-4">
            <h3 class="font-heading font-bold text-lg text-white">Payout History</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">Request Date</th>
                            <th class="py-3 px-4">Amount</th>
                            <th class="py-3 px-4">Bank Details</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        @forelse($payouts as $payout)
                            <tr class="hover:bg-slate-800/40 transition-all">
                                <td class="py-4 px-4 text-slate-300">
                                    {{ $payout->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="py-4 px-4 font-bold text-emerald-400">
                                    ${{ number_format($payout->amount, 2) }}
                                </td>
                                <td class="py-4 px-4 text-slate-400 max-w-xs truncate">
                                    {{ $payout->bank_account_info }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($payout->status === 'processed')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase">
                                            Processed
                                        </span>
                                    @elseif($payout->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-500/10 text-sky-400 border border-sky-500/20 uppercase">
                                            Approved
                                        </span>
                                    @elseif($payout->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 uppercase">
                                            Pending Review
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20 uppercase">
                                            {{ ucfirst($payout->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-500 text-xs">
                                    <i class="fa-solid fa-wallet text-4xl mb-3 block text-slate-600"></i>
                                    No payout requests submitted yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $payouts->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
