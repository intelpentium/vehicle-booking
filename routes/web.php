<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

//Route::get('/', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('vehicles', VehicleController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('bookings', BookingController::class)->only(['index','create','store','show','destroy']);

    Route::post('bookings/{booking}/approve', [ApprovalController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [ApprovalController::class, 'reject'])->name('bookings.reject');

    Route::get('reports/bookings/export', [ReportController::class, 'exportBookings'])->name('reports.bookings.export');
    Route::get('reports/vehicles/export', [ReportController::class, 'exportVehicles'])->name('reports.vehicles.export');
});

require __DIR__.'/auth.php';
