<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FarmerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('farmers')->insert([

            [
                'user_id' => 2,
                'latitude' => 21.9588,
                'longitude' => 96.0891,
                'address' => 'အမှတ်(၁၂၃)၊ ၇၈လမ်း၊ ချမ်းအေးသာစံမြို့နယ်',
                'region' => 'မန္တလေးတိုင်း',
                'farm_size_acre' => 12.50,
                'image' => 'farmer1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'latitude' => 20.7866,
                'longitude' => 97.0378,
                'address' => 'အမှတ်(၅၆)၊ ဗိုလ်ချုပ်လမ်း၊ တောင်ကြီးမြို့',
                'region' => 'ရှမ်းပြည်နယ်',
                'farm_size_acre' => 8.00,
                'image' => 'farmer2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'latitude' => 16.8409,
                'longitude' => 96.1735,
                'address' => 'အမှတ်(၈၈)၊ ကမ်းနားလမ်း၊ လှိုင်မြို့နယ်',
                'region' => 'ရန်ကုန်တိုင်း',
                'farm_size_acre' => 15.75,
                'image' => 'farmer3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'latitude' => 16.7792,
                'longitude' => 94.7321,
                'address' => 'အမှတ်(၂၅)၊ ဗိုလ်ချုပ်လမ်း၊ ပုသိမ်မြို့',
                'region' => 'ဧရာဝတီတိုင်း',
                'farm_size_acre' => 20.00,
                'image' => 'farmer4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'latitude' => 22.1086,
                'longitude' => 95.1358,
                'address' => 'အမှတ်(၄၅)၊ ပြည်ထောင်စုလမ်း၊ မုံရွာမြို့',
                'region' => 'စစ်ကိုင်းတိုင်း',
                'farm_size_acre' => 10.25,
                'image' => 'farmer5.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
