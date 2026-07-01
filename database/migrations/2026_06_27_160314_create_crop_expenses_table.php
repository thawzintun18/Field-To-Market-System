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
        Schema::create('crop_expenses', function (Blueprint $table) {
            $table->id();
            // ဘယ်စိုက်ခင်းအတွက် ကုန်ကျစရိတ်လဲ
            $table->foreignId('farmer_crop_id')->constrained('farmer__crops')->onDelete('cascade');

            // ကုန်ကျစရိတ် အမျိုးအစား
            $table->string('expense_type')->nullable();
            // ဥပမာ - မျိုးစေ့, ဓာတ်မြေဩဇာ, ပိုးသတ်ဆေး, အလုပ်သမားခ, စက်ငှားခ

            // အသေးစိတ်
            $table->text('description')->nullable();

            // ကုန်ကျငွေ
            $table->decimal('amount', 12, 2)->default(0);

            // ကုန်ကျသည့်နေ့
            $table->date('expense_date')->nullable();

            // ဘောက်ချာ/ဓာတ်ပုံ
            $table->string('receipt_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_expenses');
    }
};
