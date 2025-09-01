<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserCourseProgressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_course_progress', function (Blueprint $table) {
            //TODO: Review whether to use a composite key here - currently not in-case of foreign key references
            $table->id();
            $table->string('platform_user_id');
            $table->string('platform_user_name');
            $table->string('client_id');
            $table->unsignedBigInteger('course_id');
            $table->string('lesson_id');
            $table->mediumText('progress_data');
            $table->timestamps();

            $table->unique(['platform_user_id', 'client_id', 'course_id', 'lesson_id'], 'user_course_lesson_unique');
            $table->index(['platform_user_id', 'client_id', 'course_id', 'lesson_id'], 'user_course_progress_index');
            $table->index(['platform_user_id', 'client_id', 'course_id'], 'user_client_course_index');
            $table->index(['client_id', 'course_id'], 'client_course_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_course_progress');
    }
}
