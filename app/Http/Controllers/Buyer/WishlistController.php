<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('product.store')
            ->latest()
            ->get();
        return view('buyer.wishlist.index', compact('wishlists'));
    }
     public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();
        if ($exists) {
            $exists->delete();
            $msg = 'Item removed from wishlist.';
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id
            ]);
            $msg = 'Item saved to wishlist.';
        }
        return back()->with('success', $msg);
    }
}
