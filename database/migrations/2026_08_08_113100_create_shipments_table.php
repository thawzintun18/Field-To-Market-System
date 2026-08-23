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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('driver_id')
                ->nullable()
                ->constrained('drivers')
                ->nullOnDelete();

            $table->foreignId('buyer_order_id')
                ->nullable()
                ->constrained('buyer_orders')
                ->nullOnDelete();

            // This shipment quantity is stored in Buyer Order Unit
            $table->decimal('quantity_shipped', 15, 3)->nullable();

            $table->decimal('distance_km', 10, 2)->nullable();

            $table->text('from_location')->nullable();
            $table->text('to_location')->nullable();

            $table->decimal('delivery_fee', 15, 2)->nullable();
            $table->enum('delivery_fee_status', [
                'unpaid',
                'paid',
            ])->default('unpaid');

            $table->enum('status', [
                'pending',
                'shipped',
                'inTransit',
                'delivered',
                'rejected',
                'cancelled',
            ])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
