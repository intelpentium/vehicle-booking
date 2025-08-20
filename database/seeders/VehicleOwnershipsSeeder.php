<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleOwnershipsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['ownership_type' => 'company', 'provider_name' => null],
            ['ownership_type' => 'rental', 'provider_name' => 'PT Sewa Mobil Nusantara'],
            ['ownership_type' => 'rental', 'provider_name' => 'CV Mandiri Rental'],
        ];

        foreach ($rows as $r) {
            DB::table('vehicle_ownerships')->updateOrInsert(
                ['ownership_type' => $r['ownership_type'], 'provider_name' => $r['provider_name']],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
