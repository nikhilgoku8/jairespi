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
        Schema::create('adverse_events', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id');
            $table->string('patient_name', 100)->nullable();
            $table->string('event_awareness_date', 20);
            $table->string('event_reporting_date', 20);
            $table->string('event_narrative', 1000)->nullable();
            $table->string('pdf_file1', 256)->nullable();
            $table->string('for_approval', 20)->nullable()->comment('sent');
            $table->string('for_approval_date', 20)->nullable();
            $table->string('approval_status', 10)->default('no')->comment('yes,no');
            $table->string('approval_status_date', 20)->nullable();
            $table->string('reject_status', 10)->default('no')->comment('yes,no');
            $table->string('reject_reason', 256)->nullable();
            $table->string('acknowledgement_id', 100)->nullable();
            $table->string('acknowledgement_file', 256)->nullable();
            $table->string('acknowledgement_date', 20)->nullable();
            $table->string('executive_name', 50)->nullable();
            $table->string('interaction_step', 10)->default('initial')->comment('initial,followup');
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
        Schema::dropIfExists('adverse_events');
    }
};
