<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            
            [
                'name'              => 'Admin User',
                'email'             => 'admin@gmail.com',
                'username'          => 'admin',
                'photo'             => null,
                'phone'             => '01711000000',
                'address'           => 'Dhanmondi, Dhaka, Bangladesh',
                'role'              => 'admin',
                'status'            => 'active',
                'email_verified_at' => now(),
                'password'          => Hash::make('12345678'), // পাসওয়ার্ড: 12345678
                'remember_token'    => Str::random(10),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
           
            [
                'name'              => 'Rahim Uddin',
                'email'             => 'user@gmail.com',
                'username'          => 'rahim_uddin',
                'photo'             => null,
                'phone'             => '01811000000',
                'address'           => 'Uttara, Dhaka, Bangladesh',
                'role'              => 'user',
                'status'            => 'active',
                'email_verified_at' => now(),
                'password'          => Hash::make('12345678'), // পাসওয়ার্ড: 12345678
                'remember_token'    => Str::random(10),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
