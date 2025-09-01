<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseBundle extends Model
{
    public const TABLE_NAME = 'course_bundle';
    protected $table = self::TABLE_NAME;

    protected $fillable = [];
}
