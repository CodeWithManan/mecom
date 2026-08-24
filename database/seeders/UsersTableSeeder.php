<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
        	//For Admin
           [
           	  'name'  => 'Admin',
           	  'username'  => 'admin',
           	  'email'  => 'admin@gmail.com',
           	  'password'  => Hash::make('1122'),
           	  'role'  => 'admin',
           	  'status'  => 'active',

           ],
           ////For Vendor
           [
              'name'  => 'Manan Vendor',
           	  'username'  => 'vendor',
           	  'email'  => '391manan@gmail.com',
           	  'password'  => Hash::make('1122'),
           	  'role'  => 'vendor',
           	  'status'  => 'active',
           ],
           //////For User Or Customer 
           [
              'name'  => 'User',
           	  'username'  => 'user',
           	  'email'  => 'user@gmail.com',
           	  'password'  => Hash::make('1122'),
           	  'role'  => 'user',
           	  'status'  => 'active',
           ]
         
        ]);
    }
}
