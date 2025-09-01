<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Course extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'course';
    protected $table = self::TABLE_NAME;

    protected $fillable = [
        'name',
        'short_name',
        'course_type',
        'reference_code',
        'scorm_package',
        'scorm_assessment',
    ];

    public static function getByReferenceCode(string $refCode): Builder|Model
    {
        return Course::query()
            ->where('reference_code', $refCode)
            ->first();
    }

    public function orderItems(): BelongsToMany
    {
        return $this->belongsToMany(OrderItem::class, CourseOrderItem::TABLE_NAME);
    }

    public function bundles(): BelongsToMany
    {
        return $this->belongsToMany(Bundle::class, CourseBundle::TABLE_NAME);
    }

    public function courseType(): BelongsTo
    {
        return $this->belongsTo(CourseType::class);
    }
}
