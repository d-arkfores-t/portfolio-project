<?php

namespace App\Helpers;


use App\Models\Course;
use App\Models\Statistic;
use DateTime;
use Illuminate\Support\Facades\DB;
use stdClass;

class AnalyticsHelper
{
    public static function getResult($query)
    {
        return $query->get()->toArray();
    }

    public static function typeToDescription(string $datafield): string
    {
        $descriptions = [
            'activeusers' => 'Total Active Learners',
            'totalloggedinusers' => 'Total Logged In Learners',
            'suspendedusers' => 'Total Suspended Learners',
            'totalrecentaccess' => 'Recent Accesses',
            'totalcohorts' => 'Total Cohorts',
            'totalpositions' => 'Total Positions',
            'totalprograms' => 'Total Programs',
            'totalcourses' => 'Total Courses',
            'totalcertifications' => 'Total Certifications',
            'totalcertificates' => 'Total Certificates',
            'totalcertificatesissued' => 'Total Certificates Issued',
            'totalroleassignments' => 'Total Role Assignments',
            'totaldeptframeworks' => 'Total Department Frameworks',
            'totalposframeworks' => 'Total Position Frameworks',
            'totaljobs' => 'Total Jobs',
            'totaldynamicrules' => 'Total Dynamic Rules',
            'total customreports' => 'Custom Reports',
        ];

        return $descriptions[$datafield] ?? '';
    }

    public static function generateData($fieldname, $rangestart, $rangeend, $reportinterval): array
    {
        $rptint = '+1 days';
        switch ($reportinterval) {
            case '3months':
                $rptint = '+1 weeks';
                break;
            case '6months':
                $rptint = '+2 weeks';
                break;
            case '1year':
                $rptint = '+4 weeks';
                break;
        }

        $datarange = [];
        $incrementstart = $rangestart;

        for ($datetograph = (int)$rangestart; $datetograph <= strtotime($rptint, (int)$rangeend); $datetograph = strtotime($rptint, $datetograph)) {
            $incrementend = $datetograph;

            $date = new DateTime();
            $date->setTimestamp($datetograph);

            // For periods less than 6 months show Y-m-d label otherwise show Y-m
            $datetoshow = $date->format('Y-m-d');
            $datetoshowdisp = ($reportinterval == '1year') ? $date->format('Y-m') : $datetoshow;

            $daydata = new stdClass();
            $daydata->date = $datetoshowdisp;

            $avgStat = Statistic::getStatAvg($fieldname, $incrementstart, $incrementend);
            $daydata->value = $avgStat ?? 0;

            $datarange[] = $daydata;
            $incrementstart = $datetograph;
        }

        // loose the last day from the range
        array_pop($datarange);

        return $datarange;
    }

    public static function graphRender($barChart,$dataelement, $graphtype, $rangestart, $rangeend, $searchurl): string
    {
        $datarender = [];
        $datalegend = [];

        foreach ($dataelement as $dataitem) {
            $datarender[] = $dataitem->value;
            $datalegend[] = $dataitem->date;
        }

        $barChart->set('data', $datarender);
        $barChart->set('legend',$datalegend);

        // We don't to use the x-axis for the legend so we specify the name of each datase
        $barChart->set('legendData', array('LMS Statistics', 'Date'));

        $barChart->set('displayLegend', false);
        return $barChart->returnFullHTML();
    }

    public static function getCourseNameFromIdNumber(string $idnumber): string
    {
        $course = Course::getByReferenceCode($idnumber);

        return $course->name ?? '';
    }

    public static function generateRangeOffsets($range): \stdClass
    {
        $rangeEnd = time();
        switch ($range) {
            case '1month':
                $rangeStart = strtotime('-1 month', $rangeEnd);
                break;
            case '3months':
                $rangeStart = strtotime('-3 month', $rangeEnd);
                break;
            case '6months':
                $rangeStart = strtotime('-6 month', $rangeEnd);
                break;
            case '1year':
                $rangeStart = strtotime('-12 month', $rangeEnd);
                break;
            default:
                // Handle default case
        }

        $rangeoffsets = new \stdClass();
        $rangeoffsets->rangeStart = $rangeStart;
        $rangeoffsets->rangeEnd = $rangeEnd;
        return $rangeoffsets;
    }
}
