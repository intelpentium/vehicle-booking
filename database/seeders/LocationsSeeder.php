<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Head Office', 'region' => 'Jakarta', 'address' => 'Jl. Gatot Subroto No. 1'],
            ['name' => 'Branch Office', 'region' => 'Makassar', 'address' => 'Jl. Urip Sumoharjo No. 88'],
            ['name' => 'Mine A', 'region' => 'Sulawesi Tenggara', 'address' => 'Site A'],
            ['name' => 'Mine B', 'region' => 'Sulawesi Tenggara', 'address' => 'Site B'],
            ['name' => 'Mine C', 'region' => 'Sulawesi Tengah', 'address' => 'Site C'],
            ['name' => 'Mine D', 'region' => 'Sulawesi Tengah', 'address' => 'Site D'],
            ['name' => 'Mine E', 'region' => 'Maluku Utara', 'address' => 'Site E'],
            ['name' => 'Mine F', 'region' => 'Maluku Utara', 'address' => 'Site F'],
        ];

        foreach ($rows as $r) {
            DB::table('locations')->updateOrInsert(
                ['name' => $r['name']],
                ['region' => $r['region'], 'address' => $r['address'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
