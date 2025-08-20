<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Vehicle, Driver, BookingApproval, AuditLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(){
        $bookings = Booking::with(['user','vehicle','driver','approvals'])->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function create(){
        return view('bookings.create', [
            'vehicles'=>Vehicle::where('status','available')->get(),
            'drivers'=>Driver::all(),
        ]);
    }

    public function store(Request $request){
        $data = $request->validate([
            'vehicle_id'=>'required|exists:vehicles,id',
            'driver_id'=>'nullable|exists:drivers,id',
            'booking_date'=>'required|date',
            'start_time'=>'required',
            'end_time'=>'required',
            'purpose'=>'required',
            'destination'=>'required',
        ]);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        DB::transaction(function() use ($data) {
            $booking = Booking::create($data);

            // Example: two-level approval (can be seeded/configurable)
            $approvers = User::whereIn('role_id',[2,3])->orderBy('role_id')->get(); // assume role 2,3 are approvers
            $level = 1;
            foreach($approvers as $approver){
                BookingApproval::create([
                    'booking_id'=>$booking->id,
                    'approver_id'=>$approver->id,
                    'level'=>$level++,
                    'status'=>'pending'
                ]);
            }

            AuditLog::create(['user_id'=>auth()->id(),'action'=>'CREATE','table_name'=>'bookings','old_data'=>null,'new_data'=>json_encode($booking)]);
        });

        return redirect()->route('bookings.index')->with('success','Booking submitted');
    }

    public function show(Booking $booking){
        $booking->load(['user','vehicle','driver','approvals.approver']);
        return view('bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking){
        $old = $booking->toArray();
        $booking->delete();
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'DELETE','table_name'=>'bookings','old_data'=>json_encode($old),'new_data'=>null]);
        return back()->with('success','Booking deleted');
    }
}
