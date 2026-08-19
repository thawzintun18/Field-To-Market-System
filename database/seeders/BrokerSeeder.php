<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuyingStationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buying__stations')->insert([

            [
                'station_name' => 'တောင်ကြီးသီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 10,
                'license_no' => 'BS-001',
                'address' => 'အမှတ်(၁၂)၊ ဗိုလ်ချုပ်လမ်း',
                'city' => 'တောင်ကြီး',
                'township' => 'တောင်ကြီးမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'ကလောသီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 11,
                'license_no' => 'BS-002',
                'address' => 'အမှတ်(၂၅)၊ မြို့မလမ်း',
                'city' => 'ကလော',
                'township' => 'ကလောမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'ဟဲဟိုးသီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 12,
                'license_no' => 'BS-003',
                'address' => 'လေဆိပ်အနီး၊ ဟဲဟိုးလမ်း',
                'city' => 'ညောင်ရွှေ',
                'township' => 'ညောင်ရွှေမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'လားရှိုးသီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 13,
                'license_no' => 'BS-004',
                'address' => 'အမှတ်(၄၈)၊ စက်မှုဇုန်လမ်း',
                'city' => 'လားရှိုး',
                'township' => 'လားရှိုးမြို့နယ်',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'မန္တလေးသီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 14,
                'license_no' => 'BS-005',
                'address' => 'အမှတ်(၈၈)၊ စက်မှုလမ်း',
                'city' => 'မန္တလေး',
                'township' => 'အမရပူရမြို့နယ်',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
