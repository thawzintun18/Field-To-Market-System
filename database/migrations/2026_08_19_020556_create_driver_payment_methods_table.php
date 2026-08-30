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
        Schema::create('driver_payment_methods', function (Blueprint $table) {

            $table->id();

            // Driver
            $table->foreignId('driver_id')
                ->constrained('drivers')
                ->cascadeOnDelete();

            // Payment Type
            $table->string('method_type');

            // Account Information
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();

            // Admin approval status
            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_payment_methods');
    }
};
