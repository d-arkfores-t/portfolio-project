<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLmsInstanceCompletionsTable extends Migration
{
    public function up()
    {
        Schema::create('lms_instance_completions', function (Blueprint $table) {

            $table->id();
            $table->string('lmsurl');
            $table->string('eventcategory');
            $table->string('eventname');
            $table->string('eventcourse');
            $table->string('eventuser');
            $table->string('username');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('lms_instance_completions');
    }
}
