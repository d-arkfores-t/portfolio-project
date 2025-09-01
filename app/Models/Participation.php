<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Participation extends Model
{
use HasFactory;
    // Specify the custom table name
    protected $table = 'lms_instance_participation';

    protected $fillable = [ 'lmsurl',
                            'eventcategory',
                            'eventname',
                            'eventcourse',
                            'eventuser',
                            'username'];

    public static function clearTable($username)
    {
        DB::table('lms_instance_participation')->where('username', $username)->delete();
    }

    public static function getDistinctEventCategories($cliname, $username)
    {
        $participationQuery = DB::table('lms_instance_participation')
            ->select('eventcategory as lmscategory')
            ->where('lmsurl', $cliname)
            ->where('username', $username)
            ->distinct();

        $completionQuery = DB::table('lms_instance_completions')
            ->select('eventcategory as lmscategory')
            ->where('lmsurl', $cliname)
            ->where('username', $username)
            ->distinct();

        return $participationQuery
            ->union($completionQuery)
            ->orderBy('lmscategory')
            ->get()
            ->pluck('lmscategory');
    }
}

