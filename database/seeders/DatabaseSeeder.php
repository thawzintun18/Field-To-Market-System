<?php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\User_Role;
use App\Models\User;
use Database\Seeders\FarmerSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Role::insert([
            ['name' => 'Farmer'],
            ['name' => 'ProcurementStaff'],
            ['name' => 'Buyer'],
            ['name' => 'Admin'],
            ['name' => 'Driver'],
        ]);

        User::insert([
            'name'     => 'Admin',
            'email'    => 'admin123@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

        User_Role::insert([
            'user_id' => 1,
            'role_id' => 4,
        ]);

        $this->call([
            // FarmerSeeder::class,
            CropSeeder::class,
        ]);
    }
}
