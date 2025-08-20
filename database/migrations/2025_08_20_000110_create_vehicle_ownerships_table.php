<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('vehicle_ownerships', function(Blueprint $table){
            $table->id();
            $table->string('ownership_type');
            $table->string('provider_name')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('vehicle_ownerships'); }
};
