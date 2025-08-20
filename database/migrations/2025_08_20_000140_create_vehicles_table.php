<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('vehicles', function(Blueprint $table){
            $table->id();
            $table->string('license_plate')->unique();
            $table->string('brand');
            $table->foreignId('type_id')->constrained('vehicle_types');
            $table->foreignId('ownership_id')->constrained('vehicle_ownerships');
            $table->foreignId('location_id')->constrained('locations');
            $table->string('fuel_type');
            $table->enum('status',['available','booked','maintenance'])->default('available');
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('vehicles'); }
};
