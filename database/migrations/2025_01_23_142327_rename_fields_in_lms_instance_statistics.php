<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameFieldsInLmsInstanceStatistics extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_instance_statistics', function (Blueprint $table) {
            // Rename a field
            $table->renameColumn('lmsurl', 'lms_url');
            $table->renameColumn('yearmonth', 'year_month');
            $table->renameColumn('activeusers', 'active_users');
            $table->renameColumn('totalloggedinusers', 'total_logged_in_users');
            $table->renameColumn('suspendedusers', 'suspended_users');
            $table->renameColumn('totalrecentaccess', 'total_recent_access');
            $table->renameColumn('totalcohorts', 'total_cohorts');
            $table->renameColumn('totalpositions', 'total_positions');
            $table->renameColumn('totalprograms', 'total_programs');
            $table->renameColumn('totalcourses', 'total_courses');
            $table->renameColumn('totalcertifications', 'total_certifications');
            $table->renameColumn('username', 'user_name');
            $table->renameColumn('epochtime', 'epoch_time');
            $table->renameColumn('totalcertificates', 'total_certificates');
            $table->renameColumn('totalcertificateissues', 'total_certificate_issues');
            $table->renameColumn('noofroleassignments', 'no_of_role_assignments');
            $table->renameColumn('dbtype', 'db_type');
            $table->renameColumn('sitetheme', 'site_theme');
            $table->renameColumn('moduleaverage', 'module_average');
            $table->renameColumn('primaryauthtype', 'primary_auth_type');
            $table->renameColumn('pluginssummary', 'plugins_summary');
            $table->renameColumn('departmentframeworks', 'department_frameworks');
            $table->renameColumn('departments', 'total_departments');
            $table->renameColumn('positionframeworks', 'position_frameworks');
            $table->renameColumn('dynamicrules', 'dynamic_rules');
            $table->renameColumn('customreports', 'custom_reports');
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
            // Rename a field
            $table->renameColumn('lms_url','lmsurl' );
            $table->renameColumn('year_month','yearmonth' );
            $table->renameColumn('active_users','activeusers' );
            $table->renameColumn('total_logged_in_users','totalloggedinusers' );
            $table->renameColumn('suspended_users','suspendedusers' );
            $table->renameColumn('total_recent_access','totalrecentaccess' );
            $table->renameColumn('total_cohorts','totalcohorts' );
            $table->renameColumn('total_positions','totalpositions' );
            $table->renameColumn('total_programs','totalprograms' );
            $table->renameColumn('total_courses','totalcourses' );
            $table->renameColumn('total_certifications','totalcertifications' );
            $table->renameColumn('total_certificates', 'totalcertificates');
            $table->renameColumn('total_certificate_issues', 'totalcertificateissues');
            $table->renameColumn('no_of_role_assignments', 'noofroleassignments');
            $table->renameColumn('db_type', 'dbtype');
            $table->renameColumn('site_theme', 'sitetheme');
            $table->renameColumn('module_average', 'moduleaverage');
            $table->renameColumn('primary_auth_type', 'primaryauthtype');
            $table->renameColumn('plugins_summary', 'pluginssummary');
            $table->renameColumn('department_frameworks', 'departmentframeworks');
            $table->renameColumn('total_departments', 'departments');
            $table->renameColumn('position_frameworks', 'positionframeworks');
            $table->renameColumn('dynamic_rules', 'dynamicrules');
            $table->renameColumn('custom_reports', 'customreports');
            $table->renameColumn('user_name','username' );
            $table->renameColumn('epoch_time','epochtime' );
        });
    }
}
