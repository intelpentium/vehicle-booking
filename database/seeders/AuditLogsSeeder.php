<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuditLogsSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['user_id' => 1, 'action' => 'create', 'table_name' => 'vehicles', 'old_data' => null, 'new_data' => json_encode(['license_plate' => 'B 1234 XX'])],
            ['user_id' => 2, 'action' => 'update', 'table_name' => 'bookings', 'old_data' => json_encode(['status' => 'pending']), 'new_data' => json_encode(['status' => 'approved'])],
        ];

        foreach ($samples as $s) {
            DB::table('audit_logs')->insert([
                'user_id' => $s['user_id'],
                'action' => $s['action'],
                'table_name' => $s['table_name'],
                'old_data' => $s['old_data'],
                'new_data' => $s['new_data'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
