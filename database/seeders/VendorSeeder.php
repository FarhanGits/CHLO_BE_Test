<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            ["vendor_name" => "Jaya Printing", "created_at" => now(), "updated_at" => now()],
            ["vendor_name" => "DBKlik", "created_at" => now(), "updated_at" => now()],
            ["vendor_name" => "IKEA", "created_at" => now(), "updated_at" => now()]
        ];
        DB::table('vendors')->insert($vendors);
    }
}
