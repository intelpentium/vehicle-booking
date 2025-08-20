<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'license_plate','brand','type_id','ownership_id','location_id','fuel_type','status'
    ];

    public function type(){ return $this->belongsTo(VehicleType::class, 'type_id'); }
    public function ownership(){ return $this->belongsTo(VehicleOwnership::class, 'ownership_id'); }
    public function location(){ return $this->belongsTo(Location::class); }
    public function bookings(){ return $this->hasMany(Booking::class); }
}
