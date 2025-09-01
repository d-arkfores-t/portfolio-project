<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class UserCourseProgress extends Model
{
    public const TABLE_NAME = 'user_course_progress';
    protected $table = self::TABLE_NAME;

    protected $fillable = [
        'course_id',
        'client_id',
        'lesson_id',
        'platform_user_id',
        'platform_user_name',
        'progress_data',
    ];

    public static function deleteForClientCourse(string $clientId, int $courseId): mixed
    {
        return static::where('client_id', $clientId)
            ->where('course_id', $courseId)
            ->delete();
    }

    public static function deleteForClientCourseUsers(string $clientId, int $courseId, array $platformUserIds): mixed
    {
        return static::where('client_id', $clientId)
            ->where('course_id', $courseId)
            ->whereIn('platform_user_id', $platformUserIds)
            ->delete();
    }

    public static function getProgressData(string $clientId, int $courseId, string $lessonId, string $platformUserId): string
    {
        /** @var UserCourseProgress $userProg */
        $userProg = static::where([
            'course_id' => $courseId,
            'client_id' => $clientId,
            'lesson_id' => $lessonId,
            'platform_user_id' => $platformUserId
        ])->first();

        return $userProg?->getAttribute('progress_data') ?: '';
    }

    public static function getProgressTrackedUsersForCourse(string $clientId, int $courseId): array
    {
        return static::where('course_id', $courseId)
            ->where('client_id', $clientId)
            ->distinct()
            ->pluck('platform_user_name', 'platform_user_id')
            ->toArray();
    }

    /**
     * $params must contain the following keys:
     * - course_id
     * - client_id
     * - lesson_id
     * - platform_user_id
     *
     * And may contain the following keys:
     * - platform_user_name
     * - progress_data
     *
     * @param Collection $params
     * @return UserCourseProgress|bool
     */
    public static function createOrUpdate(Collection $params): UserCourseProgress|bool
    {
        $findBy = $params->only([
            'course_id',
            'client_id',
            'lesson_id',
            'platform_user_id',
        ])->toArray();

        $model = static::firstOrNew($findBy);
        $model->fill($params->toArray());
        $saved = $model->save();

        return $saved ? $model : false;
    }
}
