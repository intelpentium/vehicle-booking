<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('vehicle_usage_logs', function(Blueprint $table){
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->float('fuel_consumption')->default(0);
            $table->string('usage_notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }
    public function down(){ Schema::dropIfExists('vehicle_usage_logs'); }
};
