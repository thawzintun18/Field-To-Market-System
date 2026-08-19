<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuyerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buyers')->insert([

            [
                'user_id' => 5,
                'business_name' => 'ရွှေမြန်မာ ကုန်သွယ်ရေး',
                'license_no' => 'BUY-001',
                'phone' => '09-421234567',
                'address' => 'အမှတ်(၁၂၃)၊ ဗိုလ်ချုပ်လမ်း',
                'city' => 'တောင်ကြီး',
                'township' => 'တောင်ကြီးမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 6,
                'business_name' => 'ရှမ်းပြည်သီးနှံကုန်သွယ်ရေး',
                'license_no' => 'BUY-002',
                'phone' => '09-425678901',
                'address' => 'အမှတ်(၄၅)၊ စျေးကြီးလမ်း',
                'city' => 'တောင်ကြီး',
                'township' => 'တောင်ကြီးမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 7,
                'business_name' => 'မြတ်နိုးသီးနှံဝယ်ယူရေး',
                'license_no' => 'BUY-003',
                'phone' => '09-429876543',
                'address' => 'အမှတ်(၈၈)၊ မြို့မလမ်း',
                'city' => 'ကလော',
                'township' => 'ကလောမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 8,
                'business_name' => 'အောင်မြင့်ကုန်စည်ဝယ်ယူရေး',
                'license_no' => 'BUY-004',
                'phone' => '09-421112233',
                'address' => 'အမှတ်(၂၁)၊ စက်မှုဇုန်လမ်း',
                'city' => 'မန္တလေး',
                'township' => 'အမရပူရမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 9,
                'business_name' => 'တောင်တန်းထွက်ကုန်ကုန်သွယ်ရေး',
                'license_no' => 'BUY-005',
                'phone' => '09-427778899',
                'address' => 'အမှတ်(၅၆)၊ ဈေးလမ်း',
                'city' => 'လားရှိုး',
                'township' => 'လားရှိုးမြို့နယ်',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
