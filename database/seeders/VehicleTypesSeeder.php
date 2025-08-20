<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Passenger Car', 'description' => 'Mobil penumpang untuk operasional'],
            ['name' => 'Pickup', 'description' => 'Angkutan barang ringan'],
            ['name' => 'Truck', 'description' => 'Truk angkutan material'],
            ['name' => 'Bus', 'description' => 'Bus karyawan'],
            ['name' => 'SUV', 'description' => 'Kendaraan medan berat'],
        ];

        foreach ($types as $t) {
            DB::table('vehicle_types')->updateOrInsert(
                ['name' => $t['name']],
                ['description' => $t['description'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
