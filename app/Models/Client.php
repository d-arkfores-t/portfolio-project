<?php

namespace App\Models;

use App\Events\ClientUpdatedEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class Client extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'client';
    protected $table = self::TABLE_NAME;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'email',
        'name',
        'web_address',
        'created_at',
        'tier',
        'notes'
    ];

    protected $dispatchesEvents = [
        'updated' => ClientUpdatedEvent::class,
    ];

    /**
     * Get all courses that belong to the client
     *
     * @return \Illuminate\Support\Collection
     */
    public function getCourses(): \Illuminate\Support\Collection
    {
        $clientId = $this->id;
        if (!empty($clientId)) {
            return Course::select(['id', 'name', 'reference_code', 'scorm_package'])
                ->whereHas('orderItems', function ($query) use ($clientId) {
                    $query->where('client_id', $clientId);
                })
                ->orWhereHas('bundles.orderItems', function ($query) use ($clientId) {
                    $query->where('client_id', $clientId);
                })
                ->distinct()
                ->get();
        }

        return new Collection();
    }

    public function getOrderItemsWithCourses(int $bundleId = null): Collection
    {
        $query = $this->orderItems()
            ->with(['courses:name', 'orderType'])
            ->withCount([
                'licences as available_licences_count' => function ($query) {
                    $query->whereNull('activated');
                },
                'licences as used_licences_count' => function ($query) {
                    $query->whereNotNull('activated');
                }
            ]);

        if ($bundleId) {
            $query->where('bundle_id', $bundleId);
        }

        return $query->get();
    }

    public function getLicencedUsersForCourse(int $courseId): array
    {
        //Get all licences that belong to: Order-items which relate to the course-id
        //Return all 'platform_user_id' values from Licences distinctly, where not null
        $platformUserIds = Licence::whereHas('orderItem', function ($query) use ($courseId) {
                $query->whereHas('courses', function ($query) use ($courseId) {
                    $query->where('id', $courseId);
                });
            })
            ->whereNotNull('platform_user_id')
            ->distinct()
            ->pluck('platform_user_name', 'platform_user_id')
            ->toArray();

        return $platformUserIds;
    }

    /**
     * @param int $orderItemId
     * @return bool
     */
    public function isOrderItemChild(int $orderItemId): bool
    {
        return $this->orderItems()->find($orderItemId)->exists();
    }

    /**
     * @return HasMany
     */
    public function platforms(): HasMany
    {
        return $this->hasMany(Platform::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function connectors(): HasMany
    {
        return $this->hasMany(Connector::class);
    }
}
