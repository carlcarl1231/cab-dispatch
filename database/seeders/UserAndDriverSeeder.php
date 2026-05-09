<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Driver;

class UserAndDriverSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@cab.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        // Customer
        User::create([
            'name' => 'John Customer',
            'email' => 'customer@cab.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);
        // Driver
        $driverUser = User::create([
            'name' => 'Mike Driver',
            'email' => 'driver@cab.com',
            'password' => bcrypt('password'),
            'role' => 'driver',
        ]);
        Driver::create([
            'user_id' => $driverUser->id,
            'phone' => '09171234567',
            'vehicle_model' => 'Toyota Vios',
            'license_plate' => 'XYZ-1234',
            'color' => 'White',
            'status' => 'online',
        ]);
    }
}
