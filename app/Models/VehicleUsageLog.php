<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleUsageLog extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id','fuel_consumption','usage_notes','created_at'];
    public $timestamps = false;

    public function booking(){ return $this->belongsTo(Booking::class); }
}
