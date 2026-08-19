<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(5)->get();

        // foreach ($users as $user) {
        //     Driver::create([
        //         'user_id'          => $user->id,
        //         'gender'           => fake()->randomElement(['Male', 'Female']),
        //         'phone'            => fake()->numerify('09#########'),
        //         'date_of_birth'    => fake()->date('Y-m-d', '-25 years'),
        //         'nrc'              => fake()->unique()->numerify('12/ABC(N)#######'),
        //         'address'          => fake()->address(),
        //         'township'         => fake()->randomElement([
        //             'Chanayethazan',
        //             'Amarapura',
        //             'Pyigyitagon',
        //             'Aungmyaythazan',
        //             'Chanmyathazi',
        //         ]),
        //         'state_region'     => 'Mandalay',
        //         'license_number'   => fake()->unique()->bothify('DL-#######'),
        //         'license_expiry'   => fake()->dateTimeBetween('+1 year', '+5 years')
        //             ->format('Y-m-d'),
        //         'experience_year'  => fake()->numberBetween(1, 15),
        //         'vehicle_image'   => 'default_vehicle.jpg',
        //         'vehicle_type'    => fake()->randomElement([
        //             'Truck',
        //             'Pickup',
        //             'Van',
        //         ]),
        //         'vehicle_brand'   => fake()->randomElement([
        //             'Toyota',
        //             'Isuzu',
        //             'Mitsubishi',
        //             'Hino',
        //         ]),
        //         'vehicle_model'   => fake()->bothify('Model-##'),
        //         'vehicle_number'  => fake()->unique()->bothify('MDY-####'),
        //         'load_capacity'   => fake()->randomFloat(2, 1, 20),
        //         'status'          => 'active',
        //     ]);
        // }


//     1,
//     'Male',
//     '09123456789',
//     '1995-05-15',
//     '9/MAKANA(N)123456',
//     'အမှတ် ၁၂၃၊ ၇၈ လမ်း',
//     'ချမ်းအေးသာစံ',
//     'မန္တလေးတိုင်းဒေသကြီး',
//     21.9747,
//     96.0836,
//     'MDY-L-12345',
//     '2028-05-15',
//     8,
//     'default-driver.jpg',
//     'Truck',
//     'Isuzu',
//     'NPR',
//     'MDY-1234',
//     5.00,
//     'Diesel',
//     8.50,
//     'approved',
//     NOW(),
//     NOW()
// ),
// (
//     2,
//     'Male',
//     '09876543210',
//     '1992-10-20',
//     '9/AMATA(N)654321',
//     'အမှတ် ၄၅၆၊ ၃၅ လမ်း',
//     'အောင်မြေသာစံ',
//     'မန္တလေးတိုင်းဒေသကြီး',
//     21.9900,
//     96.1000,
//     'MDY-L-67890',
//     '2029-10-20',
//     10,
//     'default-driver.jpg',
//     'Truck',
//     'Hino',
//     '300 Series',
//     'MDY-5678',
//     10.00,
//     'Diesel',
//     7.50,
//     'approved',
//     NOW(),
//     NOW()
    }
}
