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
        Schema::create('tasks_appointment_reminders', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id');
            $table->integer('appointment_id');
            $table->string('appointment_type', 50);
            $table->string('task_date', 20);
            $table->string('remark', 500)->nullable();
            $table->string('status', 10)->default('completed');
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
        Schema::dropIfExists('tasks_appointment_reminders');
    }
};
