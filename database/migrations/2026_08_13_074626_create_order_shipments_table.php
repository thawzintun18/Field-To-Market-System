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
        Schema::create('order_shipments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('buyer_order_id')
                ->constrained('buyer_orders')
                ->cascadeOnDelete();

            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->decimal('quantity_allocated', 15, 3);

            $table->enum('status', [
                'allocated',
                'shipped',
                'delivered',
            ])->default('allocated');

            $table->timestamps();

            $table->unique([
                'buyer_order_id',
                'shipment_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_shipments');
    }
};
