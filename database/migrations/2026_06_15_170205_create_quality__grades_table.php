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
        Schema::create('quality__grades', function (Blueprint $table) {
            $table->id();
            $table->integer('crop_id')->nullable();
            $table->string('grade_name')->nullable();
            $table->decimal('max_moisture', 5, 2)->nullable();
            $table->decimal('max_impurity', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality__grades');
    }
};
