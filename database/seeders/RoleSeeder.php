<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(){
        foreach (['User','ApproverLv1','ApproverLv2','Admin'] as $name){
            Role::firstOrCreate(['name'=>$name]);
        }
    }
}
