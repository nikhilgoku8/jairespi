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
        Schema::create('patients_pop', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id');
            $table->integer('rx_id');
            $table->string('pop_date', 20);
            $table->string('pop_file1', 256)->nullable();
            $table->integer('pop_qty');
            $table->integer('order_qty');
            $table->integer('offer_id');
            $table->string('for_approval', 20)->nullable()->comment('sent');
            $table->string('for_approval_date', 20)->nullable();
            $table->string('approval_status', 10)->default('no')->comment('yes,no');
            $table->string('approval_status_date', 20)->nullable();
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
        Schema::dropIfExists('patients_pop');
    }
};
