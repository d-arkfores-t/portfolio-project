<?php

use App\Enums\ScormLessonStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompleteFieldToUserProgress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_course_progress', function (Blueprint $table) {
            $table->enum('lesson_status', ScormLessonStatusEnum::values())
                ->default(ScormLessonStatusEnum::INCOMPLETE->value)
                ->after('progress_data');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_course_progress', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
