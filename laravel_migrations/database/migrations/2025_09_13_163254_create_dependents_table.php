<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dependents', function (Blueprint $table) {
            $table->id('dependent_id');
            $table->string('first_name', 50)->nullable(false);
            $table->string('last_name', 50)->nullable(false);
            $table->string('relationship', 25)->nullable(false);
            $table->unsignedBigInteger('employee_id')->nullable(false);

            $table->foreign('employee_id')->references('employee_id')->on('employees');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dependents');
    }
};
