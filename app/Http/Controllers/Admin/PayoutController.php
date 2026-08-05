<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = Payout::with(['user', 'store'])->latest()->paginate(15);
        return view('admin.payouts.index', compact('payouts'));
    }

    public function process(Request $request, Payout $payout)
    {
        $request->validate([
            'status' => 'required|in:paid,rejected',
            'notes' => 'nullable|string|max:500'
        ]);

        $payout->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'processed_at' => now()
        ]);

        return back()->with('success', 'Payout status updated to ' . ucfirst($request->status));
    }
}
