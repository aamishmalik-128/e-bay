<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'buyer_id', 'store_id', 'rider_id',
        'subtotal', 'admin_commission', 'seller_earnings', 
        'delivery_fee', 'grand_total', 'order_status', 
        'payment_status', 'payment_intent_id', 'shipping_address',
        'proof_of_delivery_photo', 'delivered_at'
    ];
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function rider()
    {
        return $this->belongsTo(User::class, 'rider_id');
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }
}
