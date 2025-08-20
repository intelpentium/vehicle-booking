<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $year = Carbon::now()->year;

        // Hitung booking per bulan di tahun berjalan
        $monthlyRaw = Booking::selectRaw('MONTH(booking_date) as month, COUNT(*) as total')
            ->whereYear('booking_date', $year)
            ->groupBy('month')
            ->pluck('total', 'month');

        // Buat array lengkap bulan 1–12
        $monthly = collect(range(1, 12))->mapWithKeys(function($month) use ($monthlyRaw) {
            return [$month => $monthlyRaw[$month] ?? 0];
        });

        // Hitung status kendaraan
        $statusCounts = Vehicle::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard.index', compact('monthly', 'statusCounts'));
    }
}
