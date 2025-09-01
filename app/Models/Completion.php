<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Completion extends Model
{
    use HasFactory;

    // Specify the custom table name
    protected $table = 'lms_instance_completions';
    protected $fillable = ['lmsurl', 'eventcategory', 'eventname', 'eventcourse', 'eventuser', 'username'];

    public static function clearTable($username)
    {
        DB::table('lms_instance_completions')->where('username', $username)->delete();
    }

    public static function getDistinctCertificationNames($cliname, $category, $username)
    {
        $courses1 = Participation::select('eventcourse as certif')
            ->distinct();

        $courses2 = Completion::select('eventcourse as certif')
            ->distinct()
            ->where('lmsurl', $cliname)
            ->where('eventcategory', $category)
            ->where('username', $username);

        $courses = $courses1->union($courses2)
            ->orderBy('certif')
            ->get();


        $courses = $courses->pluck('certif')->toArray();
        return $courses;
    }

}
