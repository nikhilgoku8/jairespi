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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('fname', 100);
            $table->string('mobile', 100)->nullable();
            $table->string('speciality', 100)->nullable();
            $table->string('clinic_name', 100)->nullable();
            $table->string('clinic_address', 256)->nullable();
            $table->integer('clinic_state_id');
            $table->integer('clinic_city_id');
            $table->string('clinic_pincode')->nullable();
            $table->integer('abm_id');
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
        Schema::dropIfExists('doctors');
    }
};
