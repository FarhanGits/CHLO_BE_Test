<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                "department_id" => 4,
                "name" => "Siti",
                "email" => "siti@gmail.com",
                "password" => Hash::make("usersiti"),
                "role" => "employee",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "department_id" => 4,
                "name" => "Santoso",
                "email" => "santoso@gmail.com",
                "password" => Hash::make("usersantoso"),
                "role" => "manager",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "department_id" => 2,
                "name" => "Farhan",
                "email" => "farhan@gmail.com",
                "password" => Hash::make("userfarhan"),
                "role" => "employee",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "department_id" => 6,
                "name" => "Asep",
                "email" => "asep@gmail.com",
                "password" => Hash::make("userasep"),
                "role" => "employee",
                "created_at" => now(),
                "updated_at" => now()
            ]
        ];
        DB::table('users')->insert($users);
    }
}
