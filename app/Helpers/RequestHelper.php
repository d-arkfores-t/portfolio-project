<?php

namespace App\Helpers;

use App\Events\BundleLicenceActivationFailedEvent;
use App\Events\CourseAccessDeniedEvent;
use App\Events\CourseLicenceActivationFailedEvent;
use App\Exceptions\ApiException;
use App\Models\Bundle;
use App\Models\Connector;
use App\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

//TODO: Convert to Facade
class RequestHelper
{
    public static function getFileInfoFromRequest(UploadedFile $file): array
    {
        return [
            'name' => $file->getClientOriginalName(),
            'contents' => file_get_contents($file->getRealPath())
        ];
    }

    /**
     * Handles errors and events when a user is denied access to a Course or Bundle
     *
     * Model is either a Course or Bundle
     * But Connector can be used as we can infer the Client, and Course or Bundle from it.
     *
     * @param  Model  $model
     * @param  string  $userId
     * @param  string  $userName
     * @param  string  $reason
     * @param  int  $statusCode
     * @throws ApiException
     */
    public static function denyCourseAccessToUser(Model $model, string $userId, string $userName, string $reason = 'Access Denied', int $statusCode = 500): void
    {
        $props = [
            'reason' => $reason,
            'user_id' => $userId,
            'user_name' => $userName,
        ];

        if ($model instanceof Connector) {
            $connector = $model;
            $model = $connector->getCourseOrBundle();
            $props['client_id'] = $connector->client_id;
        }

        static::dispatchEventForModel($model, $props, $statusCode);

        throw new ApiException("$reason. Please contact support.", $statusCode);
    }

    protected static function dispatchEventForModel(Model $model, array $props, int $statusCode): void
    {
        if ($statusCode === 403) {
            if ($model instanceof Course) {
                CourseLicenceActivationFailedEvent::dispatch($model, null, $props);
            } elseif ($model instanceof Bundle) {
                BundleLicenceActivationFailedEvent::dispatch($model, null, $props);
            }
        } else {
            CourseAccessDeniedEvent::dispatch($model, null, $props);
        }
    }
}
