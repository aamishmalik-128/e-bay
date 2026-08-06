<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('order-tracking.{orderId}', function ($user, $orderId) {
    $order = \App\Models\Order::find($orderId);
    return $order && ($user->id === $order->buyer_id || $user->id === $order->rider_id);
});

Broadcast::channel('chat.{orderId}', function ($user, $orderId) {
    $order = \App\Models\Order::find($orderId);
    return $order && ($user->id === $order->buyer_id || ($order->store && $user->id === $order->store->user_id) || $user->hasRole('Super Admin'));
});
