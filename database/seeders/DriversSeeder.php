<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriversSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Ahmad S', 'phone' => '08120000001', 'license_number' => 'SIM-B1-001'],
            ['name' => 'Budi P', 'phone' => '08120000002', 'license_number' => 'SIM-B1-002'],
            ['name' => 'Citra L', 'phone' => '08120000003', 'license_number' => 'SIM-A-003'],
            ['name' => 'Dewi K', 'phone' => '08120000004', 'license_number' => 'SIM-B2-004'],
            ['name' => 'Eko R', 'phone' => '08120000005', 'license_number' => 'SIM-A-005'],
        ];

        foreach ($rows as $r) {
            DB::table('drivers')->updateOrInsert(
                ['license_number' => $r['license_number']],
                ['name' => $r['name'], 'phone' => $r['phone'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
