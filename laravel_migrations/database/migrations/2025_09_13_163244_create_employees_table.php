<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('first_name', 20);
            $table->string('last_name', 25)->nullable(false);
            $table->string('email', 100)->nullable(false);
            $table->string('phone_number', 20)->nullable();
            $table->date('hire_date')->nullable(false);
            $table->unsignedBigInteger('job_id');
            $table->decimal('salary', 8, 2)->nullable(false);
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();

            $table->foreign('job_id')->references('job_id')->on('jobs');
            $table->foreign('manager_id')->references('employee_id')->on('employees');
            $table->foreign('department_id')->references('department_id')->on('departments');

            $table->unique('email');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
