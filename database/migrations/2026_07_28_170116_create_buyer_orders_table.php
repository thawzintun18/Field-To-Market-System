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
        Schema::create('buyer_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('buyer_id')->nullable();
            $table->integer('broker_id')->nullable();
            $table->integer('crop_id')->nullable();
            $table->decimal('quantity_required')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('expected_price_range', 15, 2)->nullable();
            $table->string('quality_requirement')->nullable();
            // $table->text('delivery_location')->nullable();
            $table->text('address');
            $table->string('township');
            $table->string('state_region');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->date('needed_by_date')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyer_orders');
    }
};
