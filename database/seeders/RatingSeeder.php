<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        // Find or create a driver (choose first driver or create if none)
        $driver = Driver::first();

        if (!$driver) {
            // Create a driver user
            $user = User::create([
                'name' => 'Sample Driver',
                'email' => 'sample.driver@example.com',
                'password' => bcrypt('password'),
                'role' => 'driver',
            ]);

            $driver = Driver::create([
                'user_id' => $user->id,
                'phone' => '09123456789',
                'vehicle_model' => 'Toyota Vios',
                'license_plate' => 'SMPL-123',
                'color' => 'White',
                'status' => 'online',
                'rating' => 4.8, // initial default
            ]);
        }

        // Ensure there are at least 3 completed rides with ratings for this driver
        $completedRides = Ride::where('driver_id', $driver->id)
                              ->where('status', 'completed')
                              ->whereNotNull('driver_rating')
                              ->get();

        if ($completedRides->count() < 3) {
            // Create some customers if needed
            $customer = User::first();
            if (!$customer) {
                $customer = User::create([
                    'name' => 'Sample Customer',
                    'email' => 'sample.customer@example.com',
                    'password' => bcrypt('password'),
                    'role' => 'customer',
                ]);
            }

            // Define sample addresses
            $pickups = ['123 Main St', '456 Oak Ave', '789 Pine Rd'];
            $dropoffs = ['Downtown Terminal', 'Airport', 'Mall Entrance'];

            // Create 3 completed rides with ratings
            for ($i = 1; $i <= 3; $i++) {
                $rating = [5, 4, 5][$i-1]; // 5,4,5
                $ride = Ride::create([
                    'customer_id' => $customer->id,
                    'driver_id' => $driver->id,
                    'pickup_address' => $pickups[array_rand($pickups)],
                    'dropoff_address' => $dropoffs[array_rand($dropoffs)],
                    'fare' => rand(150, 500),
                    'status' => 'completed',
                    'driver_rating' => $rating,
                    'customer_review' => 'Great ride!',
                    'completed_at' => now()->subDays($i),
                    'created_at' => now()->subDays($i),
                ]);
            }
        }

        // Recalculate driver's average rating from all rated rides
        $avg = Ride::where('driver_id', $driver->id)
                   ->whereNotNull('driver_rating')
                   ->avg('driver_rating');

        $driver->rating = round($avg, 1);
        $driver->save();

        $this->command->info("Driver ID {$driver->id} rating updated to {$driver->rating} based on " . Ride::where('driver_id', $driver->id)->whereNotNull('driver_rating')->count() . " ratings.");
    }
}