<?php

use App\Enums\CourseScormType;
use App\Models\Course;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(Course::TABLE_NAME, function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('name');
            $table->string('short_name');
            $table->enum('scorm_type', CourseScormType::values());
            $table->string('scorm_package')->nullable();
            $table->string('scorm_assessment')->nullable();
            $table->string('course_type')->default('wdt');
            $table->timestamps();

            $table->index('course_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(Course::TABLE_NAME);
    }
}
