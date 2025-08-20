<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BookingsSeeder extends Seeder
{
    public function run(): void
    {
        // NOTE: Mengasumsikan terdapat user id 1..3 di tabel users.
        $vehicles = DB::table('vehicles')->pluck('id')->take(3)->toArray();
        $drivers  = DB::table('drivers')->pluck('id')->take(3)->toArray();

        $rows = [
            ['user_id' => 1, 'vehicle_id' => $vehicles[0] ?? null, 'driver_id' => $drivers[0] ?? null, 'booking_date' => now()->toDateString(), 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'purpose' => 'Meeting klien', 'destination' => 'Head Office', 'status' => 'pending'],
            ['user_id' => 2, 'vehicle_id' => $vehicles[1] ?? null, 'driver_id' => $drivers[1] ?? null, 'booking_date' => now()->addDay()->toDateString(), 'start_time' => '09:00:00', 'end_time' => '17:00:00', 'purpose' => 'Kunjungan site', 'destination' => 'Mine A', 'status' => 'approved'],
            ['user_id' => 3, 'vehicle_id' => $vehicles[2] ?? null, 'driver_id' => null,              'booking_date' => now()->addDays(2)->toDateString(), 'start_time' => '07:30:00', 'end_time' => '15:30:00', 'purpose' => 'Distribusi barang', 'destination' => 'Mine C', 'status' => 'rejected'],
        ];

        foreach ($rows as $r) {
            if (!$r['vehicle_id']) continue;
            DB::table('bookings')->updateOrInsert(
                ['user_id' => $r['user_id'], 'vehicle_id' => $r['vehicle_id'], 'booking_date' => $r['booking_date'], 'start_time' => $r['start_time']],
                [
                    'driver_id' => $r['driver_id'],
                    'end_time' => $r['end_time'],
                    'purpose' => $r['purpose'],
                    'destination' => $r['destination'],
                    'status' => $r['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
