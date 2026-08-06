<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Your shopping cart is empty.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 5.00;
        $grandTotal = $subtotal + $deliveryFee;

        return view('buyer.checkout.index', compact('cart', 'subtotal', 'deliveryFee', 'grandTotal'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:1000',
            'phone' => 'required|string|max:50',
            'payment_method' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Your shopping cart is empty.');
        }

        // Group cart items by store
        $itemsByStore = [];
        foreach ($cart as $item) {
            $itemsByStore[$item['store_id']][] = $item;
        }

        foreach ($itemsByStore as $storeId => $items) {
            $store = Store::find($storeId);
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $commissionRate = $store ? ($store->commission_rate ?? 10.00) : 10.00;
            $adminCommission = round(($subtotal * $commissionRate) / 100, 2);
            $sellerEarnings = $subtotal - $adminCommission;
            $deliveryFee = 5.00;
            $grandTotal = $subtotal + $deliveryFee;

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'buyer_id' => Auth::id(),
                'store_id' => $storeId,
                'subtotal' => $subtotal,
                'admin_commission' => $adminCommission,
                'seller_earnings' => $sellerEarnings,
                'delivery_fee' => $deliveryFee,
                'grand_total' => $grandTotal,
                'order_status' => 'pending',
                'payment_status' => 'escrow_held',
                'shipping_address' => "Address: " . $request->shipping_address . "\nPhone: " . $request->phone,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['name'],
                    'variant_name' => $item['variant_name'] ?? null,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total_price' => $item['price'] * $item['quantity'],
                ]);
            }
        }

        session()->forget('cart');
        return redirect()->route('buyer.orders.index')->with('success', 'Your order has been placed successfully! Funds are safely held in escrow.');
    }
}
