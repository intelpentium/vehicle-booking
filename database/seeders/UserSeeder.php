<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Role};

class UserSeeder extends Seeder
{
    public function run(){
        $adminRole = Role::where('name','Admin')->first();
        $lv1 = Role::where('name','ApproverLv1')->first();
        $lv2 = Role::where('name','ApproverLv2')->first();
        $userRole = Role::where('name','User')->first();

        User::firstOrCreate(['email'=>'admin@example.com'],[
            'name'=>'Admin',
            'password'=>Hash::make('password'),
            'role_id'=>$adminRole->id
        ]);
        User::firstOrCreate(['email'=>'approver1@example.com'],[
            'name'=>'Approver 1',
            'password'=>Hash::make('password'),
            'role_id'=>$lv1->id
        ]);
        User::firstOrCreate(['email'=>'approver2@example.com'],[
            'name'=>'Approver 2',
            'password'=>Hash::make('password'),
            'role_id'=>$lv2->id
        ]);
        User::firstOrCreate(['email'=>'user@example.com'],[
            'name'=>'User',
            'password'=>Hash::make('password'),
            'role_id'=>$userRole->id
        ]);
    }
}
