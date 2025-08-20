<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('roles', function(Blueprint $table){
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        // Add role_id to users (assumes users table exists from Breeze)
        Schema::table('users', function(Blueprint $table){
            $table->foreignId('role_id')->default(1)->constrained('roles');
        });
    }
    public function down(){
        Schema::table('users', function(Blueprint $table){
            $table->dropConstrainedForeignId('role_id');
        });
        Schema::dropIfExists('roles');
    }
};
