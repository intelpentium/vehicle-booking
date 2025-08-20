<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingApprovalsSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = DB::table('bookings')->pluck('id')->toArray();

        foreach ($bookings as $i => $bookingId) {
            // 2 level approval
            $levels = [
                ['approver_id' => 1, 'level' => 1, 'status' => 'approved', 'note' => 'OK'],
                ['approver_id' => 2, 'level' => 2, 'status' => $i % 2 ? 'approved' : 'rejected', 'note' => $i % 2 ? 'Approved' : 'Budget issue'],
            ];
            foreach ($levels as $lvl) {
                DB::table('booking_approvals')->updateOrInsert(
                    ['booking_id' => $bookingId, 'level' => $lvl['level']],
                    [
                        'approver_id' => $lvl['approver_id'],
                        'status' => $lvl['status'],
                        'decision_time' => now(),
                        'note' => $lvl['note'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
