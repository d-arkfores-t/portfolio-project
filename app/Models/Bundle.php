<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bundle extends Model
{
    use HasFactory;

    const TABLE_NAME = 'bundle';
    protected $table = self::TABLE_NAME;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description'
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, CourseBundle::TABLE_NAME);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'bundle_id');
    }
}
