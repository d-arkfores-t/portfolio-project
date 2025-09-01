<?php

namespace App\Models;

use App\Enums\LicenceTypeEnum;
use App\Events\LicenceActivatedEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Licence extends Model
{
    use HasFactory, SoftDeletes;

    public const TABLE_NAME = 'licence';
    protected $table = self::TABLE_NAME;
    public $timestamps = false;

    protected $fillable = [];

    /**
     * Overriding base method to return the correct model based on the licence-type
     *
     * @param $attributes
     * @param $connection
     * @return Licence
     */
    public function newFromBuilder($attributes = [], $connection = null): Licence
    {
        if ($attributes->type == LicenceTypeEnum::ACCESS->value) {
            $model = AccessLicence::make()->newInstance([], true);
        } elseif ($attributes->type == LicenceTypeEnum::BUNDLE->value) {
            $model = BundleLicence::make()->newInstance([], true);
        }

        $model->setRawAttributes((array)$attributes, true);
        $model->setConnection($connection ?: $this->getConnectionName());
        $model->fireModelEvent('retrieved', false);
        return $model;
    }

    public static function getActiveFromDetails(int $courseId, string $platformUserId, string $token): Licence|null
    {
        return Licence::where('access_token', $token)
            ->where('platform_user_id', $platformUserId)
            ->where('activated', '<=', now())
            ->where('end_date', '>', now())
            ->where(function ($query) use ($courseId) {
                $query->whereNull('course_id')
                    ->orWhere('course_id', $courseId);
            })
            ->whereHas('orderItem', function ($query) use ($courseId) {
                $query->whereHas('courses', function ($query) use ($courseId) {
                        $query->where('id', $courseId);
                    })
                    ->orWhereHas('bundle', function ($query) use ($courseId) {
                        $query->whereHas('courses', function ($query) use ($courseId) {
                            $query->where('id', $courseId);
                        });
                    });
            })
            ->first();
    }

    public function updateWithToken(): string
    {
        $this->access_token = Str::random(20);
        $this->save();

        return $this->access_token;
    }

    public function reset(): bool
    {
        $this->access_token = null;
        $this->activated = null;
        $this->course_id = null;
        $this->platform_user_id = null;
        $this->platform_user_name = null;

        if ($this->type === LicenceTypeEnum::ACCESS->value) {
            $this->end_date = null;
        }

        return $this->save();
    }

    public function activate(string $userId, array $params = []): bool
    {
        $this->setAttribute('activated', Carbon::now()->toDateTimeString());
        $this->setAttribute('platform_user_id', $userId);

        if (Arr::has($params, 'user_name')) {
            $this->setAttribute('platform_user_name', $params['user_name']);
        }

        $saved = $this->save();

        LicenceActivatedEvent::dispatch(
            $this,
            null,
            [
                'user_id' => $userId,
                'user_name' => $params['user_name'] ?? null,
                'licence_type' => $this->type,
                'order_item_id' => $this->orderItem->id,
                'client_id' => $this->orderItem->client_id,
            ]
        );

        return $saved;
    }

    /**
     * Assign a licence to a user
     *
     * This method assigns a licence to a user and sets the access-token.
     *
     * @param string $userId
     * @param array $params
     * @return string
     */
    public function assign(string $userId, array $params = []): string
    {
        $this->access_token = Str::random(20);
        $this->activate($userId, $params);

        return $this->access_token;
    }

    public function getClient()
    {
        return $this->orderItem->client;
    }
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
