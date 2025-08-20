<?php

namespace App\Http\Controllers;

use App\Models\{Vehicle, VehicleType, VehicleOwnership, Location};
use Illuminate\Http\Request;
use App\Models\AuditLog;

class VehicleController extends Controller
{
    public function index(){ 
        $vehicles = Vehicle::with(['type','ownership','location'])->latest()->paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    public function create(){
        return view('vehicles.create', [
            'types'=>VehicleType::all(),
            'owners'=>VehicleOwnership::all(),
            'locations'=>Location::all(),
        ]);
    }

    public function store(Request $request){
        $data = $request->validate([
            'license_plate'=>'required|unique:vehicles',
            'brand'=>'required',
            'type_id'=>'required|exists:vehicle_types,id',
            'ownership_id'=>'required|exists:vehicle_ownerships,id',
            'location_id'=>'required|exists:locations,id',
            'fuel_type'=>'required',
            'status'=>'required|in:available,booked,maintenance',
        ]);
        $vehicle = Vehicle::create($data);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'CREATE','table_name'=>'vehicles','old_data'=>null,'new_data'=>json_encode($vehicle)]);
        return redirect()->route('vehicles.index')->with('success','Vehicle created');
    }

    public function edit(Vehicle $vehicle){
        return view('vehicles.edit', [
            'vehicle'=>$vehicle,
            'types'=>VehicleType::all(),
            'owners'=>VehicleOwnership::all(),
            'locations'=>Location::all(),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle){
        $data = $request->validate([
            'brand'=>'required',
            'type_id'=>'required|exists:vehicle_types,id',
            'ownership_id'=>'required|exists:vehicle_ownerships,id',
            'location_id'=>'required|exists:locations,id',
            'fuel_type'=>'required',
            'status'=>'required|in:available,booked,maintenance',
        ]);
        $old = $vehicle->toArray();
        $vehicle->update($data);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'UPDATE','table_name'=>'vehicles','old_data'=>json_encode($old),'new_data'=>json_encode($vehicle)]);
        return redirect()->route('vehicles.index')->with('success','Vehicle updated');
    }

    public function destroy(Vehicle $vehicle){
        $old = $vehicle->toArray();
        $vehicle->delete();
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'DELETE','table_name'=>'vehicles','old_data'=>json_encode($old),'new_data'=>null]);
        return back()->with('success','Vehicle deleted');
    }
}
