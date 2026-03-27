<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stocks = [
            ['item_id' => 1, "total_stocks" => 50, "created_at" => now(), "updated_at" => now()],
            ['item_id' => 2, "total_stocks" => 50, "created_at" => now(), "updated_at" => now()],
            ['item_id' => 3, "total_stocks" => 50, "created_at" => now(), "updated_at" => now()],
            ['item_id' => 4, "total_stocks" => 50, "created_at" => now(), "updated_at" => now()],
            ['item_id' => 5, "total_stocks" => 50, "created_at" => now(), "updated_at" => now()]
        ];
        DB::table('stocks')->insert($stocks);
    }
}
