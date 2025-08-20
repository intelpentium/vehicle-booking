<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehiclesSeeder extends Seeder
{
    public function run(): void
    {
        // Helper: get ids by name
        $type = function ($name) { return DB::table('vehicle_types')->where('name', $name)->value('id'); };
        $own  = function ($type, $provider = null) { 
            return DB::table('vehicle_ownerships')->where('ownership_type', $type)->where('provider_name', $provider)->value('id'); 
        };
        $loc  = function ($name) { return DB::table('locations')->where('name', $name)->value('id'); };

        $rows = [
            ['license_plate' => 'B 1234 XX', 'brand' => 'Toyota Avanza', 'type' => 'Passenger Car', 'ownership' => ['company', null], 'location' => 'Head Office', 'fuel_type' => 'Gasoline', 'status' => 'available'],
            ['license_plate' => 'DD 9090 ZZ', 'brand' => 'Mitsubishi Triton', 'type' => 'Pickup', 'ownership' => ['company', null], 'location' => 'Mine A', 'fuel_type' => 'Diesel', 'status' => 'available'],
            ['license_plate' => 'DD 8080 YY', 'brand' => 'Hino 500', 'type' => 'Truck', 'ownership' => ['company', null], 'location' => 'Mine B', 'fuel_type' => 'Diesel', 'status' => 'maintenance'],
            ['license_plate' => 'B 7788 AB', 'brand' => 'Isuzu Elf', 'type' => 'Bus', 'ownership' => ['rental', 'PT Sewa Mobil Nusantara'], 'location' => 'Branch Office', 'fuel_type' => 'Diesel', 'status' => 'booked'],
            ['license_plate' => 'DN 4567 CD', 'brand' => 'Toyota Fortuner', 'type' => 'SUV', 'ownership' => ['company', null], 'location' => 'Mine C', 'fuel_type' => 'Diesel', 'status' => 'available'],
            ['license_plate' => 'DG 1122 EF', 'brand' => 'Nissan Navara', 'type' => 'Pickup', 'ownership' => ['rental', 'CV Mandiri Rental'], 'location' => 'Mine D', 'fuel_type' => 'Diesel', 'status' => 'available'],
        ];

        foreach ($rows as $r) {
            DB::table('vehicles')->updateOrInsert(
                ['license_plate' => $r['license_plate']],
                [
                    'brand' => $r['brand'],
                    'type_id' => $type($r['type']),
                    'ownership_id' => $own($r['ownership'][0], $r['ownership'][1]),
                    'location_id' => $loc($r['location']),
                    'fuel_type' => $r['fuel_type'],
                    'status' => $r['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
