<?php

namespace App\Models;

use App\Exceptions\ApiException;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Traversable;

class OrderItem extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'order_item';
    protected $table = self::TABLE_NAME;

    protected $fillable = [
        'order_id',
        'client_id',
        'name',
        'contract_start_date',
        'platform_web_address',
        'order_item_type',
        'course_type',
        'bundle_id',
        'total_licences',
        'connector_ids',
    ];

    public function getAllWithRelations(): Collection
    {
        return $this->addRelationsToBuilder($this::query())->get();
    }

    public function getWithRelations(): Model
    {
        return $this->addRelationsToBuilder($this::query())
                    ->findOrFail($this->getAttribute('id'));
    }

    protected function addRelationsToBuilder(Builder $builder): Builder
    {
        return $builder->with(['courses', 'client', 'licences', 'licences.course', 'courseType', 'bundle', 'connectors'])
            ->withCount([
                'licences as available_licences_count' => function ($query) {
                    $query->whereNull('activated');
                },
                'licences as used_licences_count' => function ($query) {
                    $query->whereNotNull('activated');
                }
            ])
            ->join(
                OrderItemType::TABLE_NAME,
                OrderItem::TABLE_NAME . '.order_item_type',
                '=',
                OrderItemType::TABLE_NAME . '.' . OrderItemType::PRIMARY
            );
    }

    /**
     * Links referenced courses to the order-item
     *
     * @param Traversable $courseIds
     * @return void
     * @throws ApiException
     */
    public function linkCourses(Traversable $courseIds): void
    {
        if (!$courseIds->every(fn($value) => is_numeric($value))) {
            throw new ApiException('Course IDs must be integers.', 400);
        }

        try {
            $this->courses()->attach($courseIds);
        } catch (Exception $exception) {
            throw new ApiException('One of the courses does not exist in the system.', 404);
        }
    }

    /**
     * Links referenced connectors to the order-item
     *
     * @param Traversable $connectorIds
     * @return void
     * @throws ApiException
     */
    public function linkConnectors(Traversable $connectorIds): void
    {
        if (!$connectorIds->every(fn($value) => is_numeric($value))) {
            throw new ApiException('Connector IDs must be integers.', 400);
        }

        try {
            $this->connectors()->attach($connectorIds);
        } catch (Exception $exception) {
            throw new ApiException('One of the connectors does not exist in the system.', 404);
        }
    }

    public function getCurrentlyEnrolledLicences(string $userId): Collection
    {
        return $this->licences()
            ->where('platform_user_id', $userId)
            ->where('end_date', '>', now())
            ->get();
    }

    public function getUsersLicences(string $userId): Collection
    {
        return $this->licences()->where('platform_user_id', $userId)->get();
    }

    public function getAvailableLicencesCount(): int
    {
        return $this->licences()
            ->where('activated', null)
            ->count();
    }

    public function getFirstAvailableLicence(): Licence|null
    {
        return $this->licences()
            ->where('activated', null)
            ->first();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, CourseOrderItem::TABLE_NAME);
    }

    public function connectors(): BelongsToMany
    {
        return $this->belongsToMany(Connector::class, ConnectorOrderItem::TABLE_NAME);
    }

    public function licences(): HasMany
    {
        return $this->hasMany(Licence::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderItemType::class, 'order_item_type', 'id');
    }

    public function courseType(): BelongsTo
    {
        return $this->belongsTo(CourseType::class, 'course_type');
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Bundle::class);
    }
}
