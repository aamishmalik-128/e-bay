<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index(Request $request){
        $categories= Category::all();
        $stores=Store::where('status','approved')->get();
         return view('admin.commissions.index', compact('categories', 'stores'));
    }

     public function updateCategoryCommission(Request $request, Category $category)
    {
        $request->validate(['commission_rate' => 'required|numeric|min:0|max:100']);
        $category->update(['commission_rate' => $request->commission_rate]);
        return back()->with('success', 'Category commission rate updated successfully.');
    }

     public function updateStoreCommission(Request $request, Store $store)
    {
        $request->validate(['commission_rate' => 'nullable|numeric|min:0|max:100']);
        $store->update(['commission_rate' => $request->commission_rate]);
        return back()->with('success', 'Vendor-specific commission rate updated successfully.');
    }
}
