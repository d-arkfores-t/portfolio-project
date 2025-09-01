<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ExtendFieldsInLmsInstanceStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_instance_statistics', function (Blueprint $table) {
            // after totalpositions
            $table->integer('totalcertificates')->nullable();
            $table->integer('totalcertificateissues')->nullable();
            $table->integer('noofroleassignments')->nullable();
            $table->string('dbtype')->nullable();
            $table->string('sitetheme')->nullable();
            $table->string('moduleaverage')->nullable();
            $table->string('primaryauthtype')->nullable();
            $table->string('pluginssummary')->nullable();
            $table->integer('departmentframeworks')->nullable();
            $table->integer('departments')->nullable();
            $table->integer('positionframeworks')->nullable();
            $table->integer('jobs')->nullable();
            $table->integer('dynamicrules')->nullable();
            $table->integer('customreports')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_instance_statistics', function (Blueprint $table) {
            //
            $table->dropColumn('totalcertificates');
            $table->dropColumn('totalcertificateissues');
            $table->dropColumn('noofroleassignments');
            $table->dropColumn('dbtype');
            $table->dropColumn('sitetheme');
            $table->dropColumn('moduleaverage');
            $table->dropColumn('primaryauthtype');
            $table->dropColumn('pluginssummary');
            $table->dropColumn('departmentframeworks');
            $table->dropColumn('departments');
            $table->dropColumn('positionframesworks');
            $table->dropColumn('jobs');
            $table->dropColumn('dynamicrules');
            $table->dropColumn('customreports');
        });
    }
}
