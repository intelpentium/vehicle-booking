<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleUsageLogsSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = DB::table('bookings')->pluck('id')->toArray();

        foreach ($bookings as $bookingId) {
            DB::table('vehicle_usage_logs')->updateOrInsert(
                ['booking_id' => $bookingId, 'created_at' => now()],
                [
                    'fuel_consumption' => rand(5, 30),
                    'usage_notes' => 'Operasional harian',
                    'updated_at' => now(),
                ]
            );
        }
    }
}
