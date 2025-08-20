<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::latest()->paginate(10);
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'phone' => 'nullable', 'license_number' => 'required']);
        $drivers = Driver::create($data);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'CREATE','table_name'=>'vehicles','old_data'=>null,'new_data'=>json_encode($drivers)]);
        return redirect()->route('drivers.index')->with('success', 'Driver created');
    }

    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate(['name' => 'required', 'phone' => 'nullable', 'license_number' => 'required']);
        $driver->update($data);
        return redirect()->route('drivers.index')->with('success', 'Driver updated');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return back()->with('success', 'Driver deleted');
    }
}
