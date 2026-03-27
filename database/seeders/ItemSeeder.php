<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $items = [
            ['item_name' => "Alat Tulis", "created_at" => now(), "updated_at" => now()],
            ['item_name' => "Meja", "created_at" => now(), "updated_at" => now()],
            ['item_name' => "Kursi", "created_at" => now(), "updated_at" => now()],
            ['item_name' => "Laptop", "created_at" => now(), "updated_at" => now()],
            ['item_name' => "Monitor", "created_at" => now(), "updated_at" => now()]
        ];
        DB::table('items')->insert($items);
    }
}
