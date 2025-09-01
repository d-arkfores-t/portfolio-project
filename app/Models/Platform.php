<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use LaravelIdea\Helper\App\Models\_IH_Platform_C;
use LaravelIdea\Helper\App\Models\_IH_Platform_QB;

class Platform extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'platform';
    protected $table = self::TABLE_NAME;
    public $timestamps = false;

    protected $fillable = [
        'client_id',
        'name',
        'web_address',
        'notes',
    ];

    /**
     * Get all Platforms which have a related course of specific ID
     *
     * client > orderItems > courses
     *
     * @param int $courseId
     * @return \Illuminate\Support\Collection
     */
    public static function getByCourse(int $courseId): \Illuminate\Support\Collection
    {
        //Get all clients who have the course on their platform
        $clients = Client::whereHas('orderItems.courses', function ($query) use ($courseId) {
                $query->where('course.id', $courseId);
            })
            ->with('platforms')
            ->get();

        //Map to list of platforms
        $platforms = $clients->map(function(Client $client) {
            $platform = $client->platforms()->first();
            if (!empty($platform)) {
                return $platform;
            }
            return null;
        });

        return $platforms->filter();
    }

    /**
     * @return HasMany
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
