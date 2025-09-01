<?php
namespace App\Models;

use App\Services\AnalyticsService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Statistic extends Model
{
    use HasFactory;

    // Specify the custom table name
    protected $table = 'lms_instance_statistics';
    protected $fillable = [
        'lms_url',
        'year_month',
        'active_users',
        'total_logged_in_users',
        'suspended_users',
        'total_recent_access',
        'total_cohorts',
        'total_positions',
        'total_programs',
        'total_courses',
        'total_certifications',
        'total_certificates',
        'db_type',
        'site_theme',
        'module_average',
        'primary_auth_type',
        'plugins_summary',
        'total_certificate_issues',
        'no_of_role_assignments',
        'total_departments',
        'department_frameworks',
        'departments',
        'position_frameworks',
        'total_positions',
        'jobs',
        'dynamic_rules',
        'custom_reports',
        'user_name',
        'epoch_time'
    ];


    public static function clearTable($username)
    {
        DB::table('lms_instance_statistics')->where('user_name', $username)->delete();
    }

    public static function getStatAvg($fieldname, $incrementstart, $incrementend)
    {
        return DB::table('lms_instance_statistics')
            ->whereBetween('epoch_time', [$incrementstart, $incrementend])
            ->max($fieldname);
    }

    public static function processQueryItems($queryItems, $userName): array
    {
        $graphData = [];
        $latestEpochTime = 0;

        foreach ($queryItems as $dataItem) {
            if (!empty($dataItem["tenancyidnumber"])) {
                $statistic = Statistic::createStatisticObject($dataItem);
                Statistic::storeStatisticInDatabase($statistic, $userName);
                $graphData[] = $statistic;

                if ($statistic->epochTime > $latestEpochTime) {
                    $latestEpochTime = $statistic->epochTime;
                }
            }
        }
        return $graphData;
    }

    public static function createStatisticObject($dataItem): object
    {
        return (object) [
            'lms_url' => $dataItem["lmsloghash"]["S"],
            'yearMonth' => $dataItem["yearmonth"]["S"],
            'activeUsers' => $dataItem["activeusers"]["S"] ?? 0,
            'totalLoggedInUsers' => $dataItem["totalloggedinusers"]["S"] ?? 0,
            'suspendedUsers' => $dataItem["suspendedusers"]["S"] ?? 0,
            'totalRecentAccess' => $dataItem["totalrecentaccess"]["S"] ?? 0,
            'totalCohorts' => $dataItem["totalcohorts"]["S"] ?? 0,
            'totalPositions' => $dataItem["totalpositions"]["S"] ?? 0,
            'totalPrograms' => $dataItem["totalprograms"]["S"] ?? 0,
            'totalCourses' => $dataItem["totalcourses"]["S"] ?? 0,
            'totalCertifications' => $dataItem["totalcertifications"]["S"] ?? 0,
            'totalCertificates' => $dataItem["totalcertificates"]["S"] ?? 0,
            'totalCertificateIssues' => $dataItem["totalcertificateissues"]["S"] ?? 0,
            'dbtype' => $dataItem["dbtype"]["S"] ?? 0,
            'sitetheme' => $dataItem["sitetheme"]["S"] ?? 0,
            'moduleaverage' => $dataItem["moduleaverage"]["S"] ?? 0,
            'primaryauthtype' => $dataItem["primaryauthtype"]["S"] ?? 0,
            'pluginssummary' => $dataItem["pluginssummary"]["S"] ?? 0,
            'noofroleassignments' => $dataItem["noofroleassignments"]["S"] ?? 0,
            'departmentframeworks' => $dataItem["departmentframeworks"]["N"] ?? 0,
            'departments' => $dataItem["departments"]["N"] ?? 0,
            'positionframeworks' => $dataItem["positionframeworks"]["N"] ?? 0,
            'jobs' => $dataItem["jobs"]["N"] ?? 0,
            'dynamicrules' => $dataItem["dynamicrules"]["N"] ?? 0,
            'customreports' => $dataItem["customreports"]["N"] ?? 0,
            'epochTime' => $dataItem["epochtime"]["N"] ?? 0
        ];
    }

    public static function storeStatisticInDatabase($statistic, $userName)
    {
        Statistic::Create([
            'lms_url' => $statistic->lms_url,
            'year_month' => $statistic->yearMonth,
            'active_users' => $statistic->activeUsers,
            'total_logged_in_users' => $statistic->totalLoggedInUsers,
            'suspended_users' => $statistic->suspendedUsers,
            'total_recent_access' => $statistic->totalRecentAccess,
            'total_cohorts' => $statistic->totalCohorts,
            'total_positions' => $statistic->totalPositions,
            'total_programs' => $statistic->totalPrograms,
            'total_courses' => $statistic->totalCourses,
            'total_certifications' => $statistic->totalCertifications,
            'total_certificates' => $statistic->totalCertificates,
            'db_type' => $statistic->dbtype,
            'site_theme' => $statistic->sitetheme,
            'module_average' => $statistic->moduleaverage,
            'primary_auth_type' => $statistic->primaryauthtype,
            'plugins_summary' => 'TODO',
            'total_certificate_issues'  => $statistic->totalCertificateIssues,
            'no_of_role_assignments' => $statistic->noofroleassignments,
            'department_frameworks' => $statistic->departmentframeworks,
            'total_departments' => $statistic->departments,
            'position_frameworks' => $statistic->positionframeworks,
            'jobs' => $statistic->jobs,
            'dynamic_rules' => $statistic->dynamicrules,
            'custom_reports' => $statistic->customreports,
            'user_name' => $userName,
            'epoch_time' => $statistic->epochTime,
        ]);
    }
}
