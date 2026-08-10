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
                'station_name' => 'ရွှေလယ်ယာ သီးနှံဝယ်ယူရေးစခန်း',
                'owner_user_id' => 1,
                'license_no' => 'BS-MDY-2026-001',
                'address' => 'အမှတ်(၁၂၃)၊ ၇၈ လမ်း၊ ၃၂×၃၃ လမ်းကြား',
                'city' => 'မန္တလေး',
                'township' => 'ချမ်းအေးသာစံ',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'မြတ်နိုးသီးနှံ ဝယ်ယူရေးစခန်း',
                'owner_user_id' => 2,
                'license_no' => 'BS-MDY-2026-002',
                'address' => 'အမှတ်(၄၅)၊ ပြည်ကြီးမျက်ရှင်လမ်း',
                'city' => 'မန္တလေး',
                'township' => 'ပြည်ကြီးတံခွန်',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'ဧရာဝတီ စပါးဝယ်ယူရေးစခန်း',
                'owner_user_id' => 3,
                'license_no' => 'BS-AYA-2026-003',
                'address' => 'အမှတ်(၈၈)၊ ဗိုလ်ချုပ်လမ်း',
                'city' => 'ပုသိမ်',
                'township' => 'ပုသိမ်',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'ရွှေတောင် လယ်ယာထွက်ကုန်ဝယ်ယူရေးစခန်း',
                'owner_user_id' => 4,
                'license_no' => 'BS-BGO-2026-004',
                'address' => 'အမှတ်(၅၆)၊ ရန်ကုန်-မန္တလေး လမ်းမကြီး',
                'city' => 'ပဲခူး',
                'township' => 'ပဲခူး',
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'ရှမ်းမြေ သီးနှံစုဆောင်းရေးစခန်း',
                'owner_user_id' => 5,
                'license_no' => 'BS-SHN-2026-005',
                'address' => 'အမှတ်(၂၁)၊ ပြည်ထောင်စုလမ်း',
                'city' => 'တောင်ကြီး',
                'township' => 'တောင်ကြီး',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'station_name' => 'မြန်မာ့လယ်ယာ ထွက်ကုန်ဝယ်ယူရေးစခန်း',
                'owner_user_id' => 6,
                'license_no' => 'BS-SGG-2026-006',
                'address' => 'အမှတ်(၇၇)၊ ဗိုလ်ချုပ်အောင်ဆန်းလမ်း',
                'city' => 'စစ်ကိုင်း',
                'township' => 'မုံရွာ',
                'status' => 'Approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
