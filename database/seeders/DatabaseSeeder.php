<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            VehicleTypesSeeder::class,
            VehicleOwnershipsSeeder::class,
            LocationsSeeder::class,
            DriversSeeder::class,
            VehiclesSeeder::class,
            BookingsSeeder::class,
            BookingApprovalsSeeder::class,
            VehicleUsageLogsSeeder::class,
            AuditLogsSeeder::class,
        ]);
    }
}
