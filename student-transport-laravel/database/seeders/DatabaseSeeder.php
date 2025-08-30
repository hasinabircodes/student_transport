<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin Users
        User::create([
            'name' => 'John Admin',
            'email' => 'admin1@transport.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Jane Admin',
            'email' => 'admin2@transport.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Regular Users
        User::create([
            'name' => 'Alice Student',
            'email' => 'user1@student.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Bob Student',
            'email' => 'user2@student.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Charlie Student',
            'email' => 'user3@student.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Create Sample Vehicles
        Vehicle::create([
            'van_no' => 'VAN-001',
            'route' => 'Dhaka - Uttara Express',
            'driver_name' => 'Abdul Rahman',
            'latitude' => 23.8103,
            'longitude' => 90.4125,
        ]);

        Vehicle::create([
            'van_no' => 'VAN-002',
            'route' => 'Dhaka - Gulshan Circle',
            'driver_name' => 'Mohammad Ali',
            'latitude' => 23.7809,
            'longitude' => 90.4153,
        ]);

        Vehicle::create([
            'van_no' => 'VAN-003',
            'route' => 'Dhaka - Dhanmondi Route',
            'driver_name' => 'Karim Uddin',
            'latitude' => 23.7461,
            'longitude' => 90.3742,
        ]);

        Vehicle::create([
            'van_no' => 'VAN-004',
            'route' => 'Dhaka - Mirpur Link',
            'driver_name' => 'Rahim Miah',
            'latitude' => 23.8223,
            'longitude' => 90.3654,
        ]);

        Vehicle::create([
            'van_no' => 'VAN-005',
            'route' => 'Dhaka - Banani Connection',
            'driver_name' => 'Nasir Ahmed',
            'latitude' => 23.7938,
            'longitude' => 90.4047,
        ]);

        $this->command->info('Sample data seeded successfully!');
        $this->command->info('Admin Users: admin1@transport.com / admin123, admin2@transport.com / admin123');
        $this->command->info('Regular Users: user1@student.com / user123, user2@student.com / user123, user3@student.com / user123');
    }
}
