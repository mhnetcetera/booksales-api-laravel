<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       User::create([
        'name'=>'Imelda',
        'email'=>'imeldaamahen@gmail.com',
        'password'=> bcrypt('Imelda123'),
        'role'=>'admin'
       ]);

       User::create([
        'name'=>'Amel',
        'email'=>'amelia@example.com',
        'password'=> bcrypt('Amelia123'),
        'role'=>'customer'
       ]);

       User::create([
        'name'=>'Rendy',
        'email'=>'rendy24@example.com',
        'password'=> bcrypt('Rendy123'),
        'role'=>'customer'
       ]);

    }
}
