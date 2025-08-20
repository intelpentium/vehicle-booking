<?php

namespace App\Http\Controllers;

use App\Models\{Booking, BookingApproval, AuditLog};
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function approve(Request $request, Booking $booking){
        $approval = BookingApproval::where('booking_id',$booking->id)
            ->where('approver_id', auth()->id())->firstOrFail();

        $approval->update(['status'=>'approved','decision_time'=>now(),'note'=>$request->note]);

        if (!BookingApproval::where('booking_id',$booking->id)->where('status','pending')->exists()){
            $booking->update(['status'=>'approved']);
        }
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'APPROVE','table_name'=>'booking_approvals','old_data'=>null,'new_data'=>json_encode($approval)]);
        return back()->with('success','Approved');
    }

    public function reject(Request $request, Booking $booking){
        $approval = BookingApproval::where('booking_id',$booking->id)
            ->where('approver_id', auth()->id())->firstOrFail();

        $approval->update(['status'=>'rejected','decision_time'=>now(),'note'=>$request->note]);
        $booking->update(['status'=>'rejected']);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'REJECT','table_name'=>'booking_approvals','old_data'=>null,'new_data'=>json_encode($approval)]);

        return back()->with('success','Rejected');
    }
}
