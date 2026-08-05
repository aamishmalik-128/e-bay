<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('rider_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->decimal('subtotal', 10, 2);
            $table->decimal('admin_commission', 10, 2);
            $table->decimal('seller_earnings', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0.00);
            $table->decimal('grand_total', 10, 2);
            
            $table->enum('order_status', [
                'pending', 'accepted', 'processing', 'ready_for_pickup', 
                'picked_up', 'on_the_way', 'delivered', 'cancelled'
            ])->default('pending');
            
            $table->enum('payment_status', ['unpaid', 'escrow_held', 'released_to_seller', 'refunded'])->default('unpaid');
            $table->string('payment_intent_id')->nullable();
            
            $table->text('shipping_address');
            $table->string('proof_of_delivery_photo')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
