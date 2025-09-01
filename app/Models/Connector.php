<?php

namespace App\Models;

use App\Enums\LicenceTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Connector extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'connector';
    protected $table = self::TABLE_NAME;

    protected $fillable = [
        'name',
        'type',
        'suspended',
        'bundle_id',
        'course_id',
        'client_id',
    ];

    public static function getLmsBundleConnector(Client $client, Bundle $bundle): Connector|null
    {
        return Connector::whereHas('client', function ($query) use ($client) {
            $query->where('id', $client->id);
        })->whereHas('bundle', function ($query) use ($bundle) {
            $query->where('id', $bundle->id);
        })->whereHas('orderItems', function ($query) use ($bundle, $client) {
            $query->whereHas('bundle', function ($q) use ($bundle) {
                $q->where('id', $bundle->id);
            })->whereHas('client', function ($q) use ($client) {
                $q->where('id', $client->id);
            });
        })->first();
    }

    /**
     * Depending on whether the connector stores a course or a bundle, return the corresponding model
     *
     * @return Bundle|Course|null
     */
    public function getCourseOrBundle(): Bundle|Course|null
    {
        if ($this?->bundle_id) {
            return $this?->bundle;
        } else {
            return $this?->course;
        }
    }

    /**
     * Get the first active licence for the current Connector and LmsUser
     *
     * @param  string  $lmsUserId
     * @return Licence|null
     */
    public function getActiveLicenceForLmsUser(string $lmsUserId): Licence|null
    {
        $id = $this->id;
        return Licence::whereHas('orderItem.connectors', function ($query) use ($id) {
                $query->where('id', $id)
                    ->where('suspended', false);
            })
            ->where('activated', '!=', null)
            ->where('activated', '<', now())
            ->where('platform_user_id', $lmsUserId)
            ->where('end_date', '>', now())
            ->where(function ($query) {
                $query
                    ->where(function ($q) {
                        $q->where('type', LicenceTypeEnum::BUNDLE->value);
                    })
                    ->orWhere(function ($q) {
                        $q->where('type', LicenceTypeEnum::ACCESS->value)
                            ->where('course_id', $this->course()?->first()?->id)
                            ->where('start_date', '>', now()->subYear());
                    });
            })
            ->first();
    }

    public function getFirstUnactivatedLicence(): Licence|null
    {
        $id = $this->id;

        return Licence::whereHas('orderItem.connectors', function ($query) use ($id) {
                $query->where('id', $id)
                    ->where('suspended', false);
            })
            ->where('activated', null)
            ->where('start_date', '<=', now())
            ->where(function ($query) {
                $query
                    ->where(function ($q) {
                        $q->where('type', LicenceTypeEnum::BUNDLE->value)
                            ->where('end_date', '>', now());
                    })
                    ->orWhere(function ($q) {
                        $q->where('type', LicenceTypeEnum::ACCESS->value)
                            ->where('start_date', '>', now()->subYear());
                    });
            })
            ->first();
    }

    public static function getConnectorsRelatedCourses(Collection $connectorIds): Collection
    {
        return Connector::whereIn('id', $connectorIds) // query for multiple connectors
            ->with('course') // eager load the course relationship
            ->get()
            ->pluck('course.id');
    }

    public function getRelatedOrders(): Collection
    {
        return $this->orderItems()->withCount([
            'licences as available_licences_count' => function ($query) {
                $query->whereNull('activated');
            },
            'licences as used_licences_count' => function ($query) {
                $query->whereNotNull('activated');
            }
        ])->get();
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Bundle::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function orderItems(): BelongsToMany
    {
        return $this->belongsToMany(OrderItem::class, ConnectorOrderItem::TABLE_NAME);
    }
}
