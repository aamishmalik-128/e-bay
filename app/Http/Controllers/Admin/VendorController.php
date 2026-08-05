<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request){
        $status=$request->get('status','all');

        $query = Store::with('seller');
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $stores = $query->latest()->paginate(15);
        return view('admin.vendors.index', compact('stores', 'status'));
    }

     public function updateStatus(Request $request, Store $store)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,suspended'
        ]);
        $store->status = $request->status;
        $store->save();
        // Sync vendor user status
        if ($request->status === 'suspended') {
            $store->seller->update(['status' => 'suspended']);
        } elseif ($request->status === 'approved') {
            $store->seller->update(['status' => 'active']);
        }
        return back()->with('success', 'Vendor store status updated to ' . ucfirst($request->status));
    }
}
