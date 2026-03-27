<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('procurement_orders', function (Blueprint $table) {
            $table->id()->primary()->autoIncrement();
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('request_item_id');
            $table->unsignedBigInteger('vendor_id');
            $table->integer('procurement_cost');
            $table->timestamps();
            
            $table->foreign('request_id')->references('id')->on('requests');
            $table->foreign('request_item_id')->references('id')->on('request_items');
            $table->foreign('vendor_id')->references('id')->on('vendors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_orders');
    }
};
