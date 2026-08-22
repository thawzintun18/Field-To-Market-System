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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('gender', ['Male', 'Female']);
            $table->string('phone');
            $table->date('date_of_birth');
            $table->string('nrc')->unique();
            $table->text('address');
            $table->string('township');
            $table->string('state_region');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('license_number')->unique();
            $table->date('license_expiry');
            $table->tinyInteger('experience_year')->nullable();
            $table->string('vehicle_image');
            $table->string('vehicle_type');
            $table->string('vehicle_brand')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_number')->unique();
            $table->decimal('load_capacity', 8, 2);
            $table->string('fuel_type')->nullable();
            $table->decimal('fuel_consumption', 8, 2)->nullable();
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'suspended'
            ])->default('pending');

            $table->boolean('is_online')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
