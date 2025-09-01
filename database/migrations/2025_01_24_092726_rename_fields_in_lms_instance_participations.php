<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameFieldsInLmsInstanceParticipations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_instance_participation', function (Blueprint $table) {
            $table->renameColumn('lmsurl', 'lms_url');
            $table->renameColumn('eventcategory', 'event_category');
            $table->renameColumn('eventname', 'event_name');
            $table->renameColumn('eventcourse', 'event_course');
            $table->renameColumn('eventuser', 'event_user');
            $table->renameColumn('username', 'user_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_instance_participation', function (Blueprint $table) {
            $table->renameColumn('lms_url', 'lmsurl');
            $table->renameColumn('event_category', 'eventcategory');
            $table->renameColumn('event_name', 'eventname');
            $table->renameColumn('event_course', 'eventcourse');
            $table->renameColumn('event_user', 'eventuser');
            $table->renameColumn('event_name', 'eventname');
            $table->renameColumn('user_name', 'username');
        });
    }
}
