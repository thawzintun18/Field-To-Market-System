<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BuyerOrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buyer_orders')->insert([

            [
                'buyer_id' => 5,
                'broker_id' => 2,
                'crop_id' => 1,
                'quantity_required' => 5000,
                'unit' => 'kg',
                'expected_price_range' => 2500.00,
                'quality_requirement' => 'အရည်အသွေးကောင်း၊ အစိုဓာတ် ၁၄% အောက်',
                'delivery_city' => 'မန္တလေး',
                'delivery_location' => 'ချမ်းအေးသာဇံမြို့နယ်၊ ၇၈ လမ်း၊ ကုန်စည်ဒိုင်',
                'needed_by_date' => '2026-08-20',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'buyer_id' => 6,
                'broker_id' => 3,
                'crop_id' => 2,
                'quantity_required' => 3000,
                'unit' => 'kg',
                'expected_price_range' => 3200.00,
                'quality_requirement' => 'အရွယ်အစားညီ၊ အညစ်အကြေးနည်း၊ Grade A',
                'delivery_city' => 'ရန်ကုန်',
                'delivery_location' => 'အင်းစိန်မြို့နယ်၊ စက်မှုဇုန်၊ ဂိုဒေါင်အမှတ် ၅',
                'needed_by_date' => '2026-08-25',
                'status' => 'approved',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'buyer_id' => 7,
                'broker_id' => 2,
                'crop_id' => 3,
                'quantity_required' => 10000,
                'unit' => 'kg',
                'expected_price_range' => 1800.00,
                'quality_requirement' => 'လတ်ဆတ်ပြီး ပိုးမွှားကင်းစင်ရမည်',
                'delivery_city' => 'နေပြည်တော်',
                'delivery_location' => 'ပျဉ်းမနားမြို့နယ်၊ မြို့မဈေးအနီး၊ ကုန်စည်ဂိုဒေါင်',
                'needed_by_date' => '2026-08-18',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'buyer_id' => 8,
                'broker_id' => 4,
                'crop_id' => 4,
                'quantity_required' => 2000,
                'unit' => 'kg',
                'expected_price_range' => 4500.00,
                'quality_requirement' => 'Grade A၊ အရောင်ကောင်း၊ ပျက်စီးမှုမရှိ',
                'delivery_city' => 'တောင်ကြီး',
                'delivery_location' => 'တောင်ကြီးမြို့၊ ကုန်စည်ပို့ဆောင်ရေးဂိုဒေါင်',
                'needed_by_date' => '2026-08-22',
                'status' => 'confirmed',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'buyer_id' => 9,
                'broker_id' => 3,
                'crop_id' => 1,
                'quantity_required' => 7500,
                'unit' => 'kg',
                'expected_price_range' => 2600.00,
                'quality_requirement' => 'ဆန်အရည်အသွေးကောင်း၊ အစိုဓာတ် ၁၄% အောက်',
                'delivery_city' => 'မော်လမြိုင်',
                'delivery_location' => 'မော်လမြိုင်မြို့၊ ကုန်စည်ဒိုင်',
                'needed_by_date' => '2026-08-30',
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'buyer_id' => 10,
                'broker_id' => 4,
                'crop_id' => 2,
                'quantity_required' => 6000,
                'unit' => 'kg',
                'expected_price_range' => 2900.00,
                'quality_requirement' => 'အရည်အသွေး Grade A၊ အစိုဓာတ်နည်းရမည်',
                'delivery_city' => 'ပဲခူး',
                'delivery_location' => 'ပဲခူးမြို့၊ ကုန်စည်ဒိုင်အနီး ဂိုဒေါင်',
                'needed_by_date' => '2026-09-02',
                'status' => 'approved',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

        ]);
    }
}
