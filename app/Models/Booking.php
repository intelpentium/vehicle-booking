<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','vehicle_id','driver_id','booking_date','start_time','end_time','purpose','destination','status'
    ];

    public function user(){ return $this->belongsTo(User::class); }
    public function vehicle(){ return $this->belongsTo(Vehicle::class); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    public function approvals(){ return $this->hasMany(BookingApproval::class); }
    public function usageLog(){ return $this->hasOne(VehicleUsageLog::class); }
}
