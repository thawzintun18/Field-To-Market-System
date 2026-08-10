<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FarmerPaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('farmer_payment_methods')->insert([

            [
                'user_id' => 2,
                'method_type' => 'KBZPay',
                'account_name' => 'ဦးအောင်မင်း',
                'account_number' => '09781234567',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'method_type' => 'Wave Pay',
                'account_name' => 'ဒေါ်ခင်မာ',
                'account_number' => '09421234567',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'method_type' => 'AYA Pay',
                'account_name' => 'ဦးလှဝင်း',
                'account_number' => '09961234567',
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 3,
                'method_type' => 'CB Pay',
                'account_name' => 'ဒေါ်မိုးမိုး',
                'account_number' => '09791234567',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 3,
                'method_type' => 'UAB Pay',
                'account_name' => 'ဦးမျိုးနိုင်',
                'account_number' => '09451234567',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 4,
                'method_type' => 'KBZ Bank',
                'account_name' => 'ဦးဇော်လင်း',
                'account_number' => '001234567890',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 4,
                'method_type' => 'AYA Bank',
                'account_name' => 'ဒေါ်ဖြူဖြူ',
                'account_number' => '100987654321',
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
