<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleOwnership extends Model
{
    use HasFactory;
    protected $fillable = ['ownership_type', 'provider_name'];

    public function vehicles(){ return $this->hasMany(Vehicle::class, 'ownership_id'); }
}
