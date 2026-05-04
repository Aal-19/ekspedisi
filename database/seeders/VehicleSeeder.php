<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Vehicle::create([
            'vehicle_number' => 'VEH-001',
            'vehicle_type' => 'motorcycle',
            'plate_number' => 'B 1234 XYZ',
            'driver_name' => 'Joni Setiawan',
            'driver_phone' => '081912345678',
            'status' => 'available',
            'capacity_kg' => 50,
        ]);

        \App\Models\Vehicle::create([
            'vehicle_number' => 'VEH-002',
            'vehicle_type' => 'car',
            'plate_number' => 'B 5678 ABC',
            'driver_name' => 'Rudi Hermawan',
            'driver_phone' => '082012345678',
            'status' => 'available',
            'capacity_kg' => 500,
        ]);

        \App\Models\Vehicle::create([
            'vehicle_number' => 'VEH-003',
            'vehicle_type' => 'truck',
            'plate_number' => 'B 9012 DEF',
            'driver_name' => 'Hendra Wijaya',
            'driver_phone' => '083112345678',
            'status' => 'available',
            'capacity_kg' => 2000,
        ]);
    }
}
