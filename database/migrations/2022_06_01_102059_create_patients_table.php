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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique();
            $table->string('uid_suffix', 20)->unique();
            $table->string('enrolment_date', 20)->nullable();
            $table->text('fname');
            $table->text('mname')->nullable();
            $table->text('lname')->nullable();
            $table->string('guardian_name', 100)->nullable();
            $table->string('preferred_language', 100)->nullable();
            $table->string('dob', 100)->nullable();
            $table->string('age', 3)->nullable();
            $table->string('gender', 10);
            $table->text('mobile_no');
            $table->text('mobile_alt_no')->nullable();
            $table->text('email')->nullable();
            $table->string('comm_address', 256)->nullable();
            $table->integer('comm_state_id');
            $table->integer('comm_city_id');
            $table->string('comm_pincode', 6);
            $table->string('same_address', 3)->nullable();
            $table->string('delivery_address', 256)->nullable();
            $table->integer('delivery_state_id')->nullable();
            $table->integer('delivery_city_id')->nullable();
            $table->string('delivery_pincode', 6)->nullable();
            $table->integer('doctor_id');            
            $table->string('docs_status', 30)->default('pending')->comment('pending,completed');
            $table->string('rx_status', 30)->default('pending')->comment('pending,completed');
            $table->string('for_approval', 20)->nullable()->comment('sent');
            $table->string('for_approval_date', 20)->nullable();
            $table->string('approval_status', 10)->default('no')->comment('yes,no');
            $table->string('approval_status_date', 20)->nullable();
            $table->string('reject_status', 10)->default('no')->comment('yes,no');
            $table->string('reject_reason', 256)->nullable();
            $table->string('dropout_approval', 10)->nullable()->comment('null,waiting,approved,rejected');
            $table->string('dropout_status', 10)->default('no')->comment('yes,no');
            $table->integer('dropout_reason_id')->default('0');
            $table->string('dropout_remark', 256)->nullable();
            $table->string('dropout_date', 20)->nullable();
            $table->string('dropout_reject_remark', 256)->nullable();
            $table->string('non_enrolment_reason', 100)->nullable();
            $table->string('no_demo_reason', 100)->nullable();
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
        Schema::dropIfExists('patients');
    }
};
