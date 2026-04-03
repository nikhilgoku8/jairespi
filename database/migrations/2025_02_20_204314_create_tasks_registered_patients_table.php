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
        Schema::create('tasks_registered_patients', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id');
            $table->string('task_date', 20);
            $table->integer('attempts_done')->default(1);
            $table->string('remark', 500)->nullable();
            $table->string('status', 10)->default('follow_up')->comment('follow_up/completed/no_call');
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
        Schema::dropIfExists('tasks_registered_patients');
    }
};
