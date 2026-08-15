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
        Schema::create('purchase_payments', function (Blueprint $table) {

            $table->id();

            // Purchase
            $table->foreignId('purchase_id')
                ->constrained('purchases')
                ->cascadeOnDelete();

            // Payment Amount
            $table->decimal('paid_amount', 15, 2);

            // Payment Method
            $table->foreignId('farmer_payment_method_id')
                ->constrained('farmer_payment_methods')
                ->restrictOnDelete();

            // Sender Information
            $table->string('sender_name');
            $table->string('sender_account_number');

            // Payment Screenshot
            $table->string('payment_image')->nullable();

            // Transaction Information
            $table->date('payment_date');

            // Payment Status
            $table->enum('status', [
                'partial',
                'complete',
            ])->default('partial');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_payments');
    }
};
