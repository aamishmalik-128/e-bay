<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $cart = session()->get('cart',[]);

        $subtotal =0;
        foreach($cart as $item){
            $subtotal +=$item['price']*$item['quantity'];
        }
        return view('buyer.cart.index',compact('cart','subtotal'));
    }

    public function add(Request $request){
        $request->validate([
            'product_id'=> 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);
        $product = Product::with('store')->findOrFail($request->product_id);
        $variant = $request->product_variant_id ? ProductVariant::find($request->product_variant_id) : null;

        $cartKey = $product->id . ($variant ? '-' . $variant->id : '');
        $cart = session()->get('cart', []);

        $price = $product->base_price + ($variant ? $variant->additional_price : 0);
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        }else {
            $cart[$cartKey] = [
                'cart_key' => $cartKey,
                'product_id' => $product->id,
                'store_id' => $product->store_id,
                'store_name' => $product->store->name,
                'name' => $product->name,
                'variant_id' => $variant ? $variant->id : null,
                'variant_name' => $variant ? $variant->name : null,
                'price' => $price,
                'quantity' => $request->quantity,
                'image' => !empty($product->images) ? $product->images[0] : null
            ];
        }
        session()->put('cart', $cart);
        return back()->with('success', 'Item added to your shopping cart.');
    }

     public function update(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);
        $cart = session()->get('cart', []);
        if (isset($cart[$request->cart_key])) {
            $cart[$request->cart_key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Cart updated.');
    }
     public function remove(Request $request)
    {
        $request->validate(['cart_key' => 'required|string']);
        $cart = session()->get('cart', []);
        if (isset($cart[$request->cart_key])) {
            unset($cart[$request->cart_key]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Item removed from cart.');
    }
}
