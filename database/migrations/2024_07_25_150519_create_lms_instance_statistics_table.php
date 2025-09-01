<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLmsInstanceStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_instance_statistics', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lmsurl', 255)->collation('utf8mb4_unicode_ci');
            $table->string('yearmonth', 255)->collation('utf8mb4_unicode_ci');
            $table->integer('activeusers');
            $table->integer('totalloggedinusers');
            $table->integer('suspendedusers');
            $table->integer('totalrecentaccess');
            $table->integer('totalcohorts');
            $table->integer('totalpositions');
            $table->integer('totalprograms');
            $table->integer('totalcourses');
            $table->integer('totalcertifications');
            $table->string('username');
            $table->integer('epochtime');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lms_instance_statistics');
    }
}

