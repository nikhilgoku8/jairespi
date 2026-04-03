<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_offers', function (Blueprint $table) {
            $table->id();
            $table->integer('buy_product_id');
            $table->integer('buy_product_qty')->unsigned()->default(0);
            $table->integer('get_product_1_id');
            $table->integer('get_product_1_qty')->unsigned()->default(0);
            $table->integer('get_product_2_id');
            $table->integer('get_product_2_qty')->unsigned()->default(0);
            $table->integer('get_product_3_id');
            $table->integer('get_product_3_qty')->unsigned()->default(0);
            $table->string('created_by', 50)->nullable();
            $table->string('updated_by', 50)->nullable();
            $table->string('created_at', 20)->nullable();
            $table->string('updated_at', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('offers');
    }
};
