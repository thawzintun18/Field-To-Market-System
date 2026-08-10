<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CropSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('crops')->insert([

            [
                'name' => 'စပါး',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'ပြောင်း',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'နှမ်း',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'မြေပဲ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'ပဲတီစိမ်း',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'မတ်ပဲ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'ပဲစင်းငုံ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'နေကြာ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'ဝါ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'ကြံ',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
