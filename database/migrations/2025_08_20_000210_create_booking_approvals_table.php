<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('booking_approvals', function(Blueprint $table){
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('approver_id')->constrained('users');
            $table->integer('level');
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->timestamp('decision_time')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('booking_approvals'); }
};
