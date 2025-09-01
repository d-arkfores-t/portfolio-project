<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseOrderItem extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'course_order_item';
    protected $table = self::TABLE_NAME;

    protected $fillable = [];
}
