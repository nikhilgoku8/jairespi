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
        Schema::create('orders', function (Blueprint $table) {
            
            $table->id();
            $table->string('order_ref_id', 100);
            $table->string('patient_uid');
            $table->text('patient_fname');
            $table->text('patient_mobile_no');
            $table->text('patient_alt_mobile_no')->nullable();
            $table->string('patient_delivery_address', 256);
            $table->integer('patient_delivery_state_id');
            $table->integer('patient_delivery_city_id');
            $table->string('patient_delivery_pincode', 6);
            $table->integer('patient_rx_id')->nullable();
            $table->integer('patient_pop_id');
            $table->integer('doctor_id');
            $table->string('doctor_fname', 100);
            $table->string('doctor_address', 256);
            $table->string('storage', 100)->nullable();
            $table->string('scheme', 256)->nullable();
            $table->integer('scheme_id');
            $table->integer('status')->default(0);
            $table->string('dispatch_via', 50)->nullable();
            $table->string('awb_no', 50)->nullable();
            $table->string('dispatch_date', 20)->nullable();
            $table->string('delivery_date', 20)->nullable();
            $table->string('delivery_confirmation_through', 20)->nullable();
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
        Schema::dropIfExists('orders');
    }
};
