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
        Schema::create('shipment_payments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            // Shipment ထဲက တွက်ပြီးသား Delivery Fee
            $table->decimal('amount', 15, 2);

            // Driver Payment Method
            $table->string('payment_method');

            // ငွေလွှဲသူ / Account Holder
            $table->string('account_name');

            // Account Number
            $table->string('account_number');

            // ငွေလွှဲအထောက်အထား
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_payments');
    }
};
