<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('warehouses')->insert([

            [
                'buying_station_id' => 2,
                'name' => 'ရွှေလယ်ယာ အဓိကသိုလှောင်ရုံ',
                'location' => 'အမှတ်(၁၂၃)၊ ၇၈ လမ်း၊ ချမ်းအေးသာစံမြို့နယ်',
                'city' => 'မန္တလေး',
                'capacity' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'buying_station_id' => 2,
                'name' => 'မြတ်နိုးသီးနှံ သိုလှောင်ရုံ',
                'location' => 'အမှတ်(၄၅)၊ ပြည်ကြီးတံခွန် စက်မှုဇုန်အနီး',
                'city' => 'မန္တလေး',
                'capacity' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'buying_station_id' => 3,
                'name' => 'ဧရာဝတီ စပါးသိုလှောင်ရုံ',
                'location' => 'ဗိုလ်ချုပ်လမ်း၊ ပုသိမ်မြို့',
                'city' => 'ပုသိမ်',
                'capacity' => 8000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'buying_station_id' => 4,
                'name' => 'ရွှေတောင် လယ်ယာထွက်ကုန်သိုလှောင်ရုံ',
                'location' => 'ရန်ကုန်-မန္တလေး လမ်းမကြီးဘေး၊ ပဲခူးမြို့',
                'city' => 'ပဲခူး',
                'capacity' => 6000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'buying_station_id' => 5,
                'name' => 'ရှမ်းမြေ သီးနှံသိုလှောင်ရုံ',
                'location' => 'ပြည်ထောင်စုလမ်း၊ တောင်ကြီးမြို့',
                'city' => 'တောင်ကြီး',
                'capacity' => 4000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
