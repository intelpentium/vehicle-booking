<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Vehicle};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\{BookingsExport, VehiclesExport};

class ReportController extends Controller
{
    public function exportBookings(){
        return Excel::download(new BookingsExport, 'bookings.xlsx');
    }
    public function exportVehicles(){
        return Excel::download(new VehiclesExport, 'vehicles.xlsx');
    }
}
