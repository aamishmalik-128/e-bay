<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = Payout::with(['user.store', 'store'])->latest()->paginate(15);
        return view('admin.payouts.index', compact('payouts'));
    }

    public function process(Request $request, Payout $payout)
    {
        $request->validate([
            'status' => 'required|in:paid,processed,rejected',
            'notes' => 'nullable|string|max:500'
        ]);

        $status = in_array($request->status, ['paid', 'processed']) ? 'processed' : $request->status;

        $payout->update([
            'status' => $status,
            'notes' => $request->notes,
            'processed_at' => now()
        ]);

        return back()->with('success', 'Payout status updated to ' . ucfirst($status));
    }
}
