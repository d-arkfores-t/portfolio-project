<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Http\Repositories\Lms;
use App\Models\Client;
use App\Models\Course;
use App\Models\OrderItem;
use App\Models\UserCourseProgress;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use LaravelIdea\Helper\App\Models\_IH_Course_C;

class CourseService
{
    protected Lms $lmsRepo;

    public function __construct(Lms $lmsClient)
    {
        $this->setLmsRepo($lmsClient);
    }

    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        return Course::all();
    }

    public function getFiltered($filter, $value): Collection
    {
        return Course::where($filter, $value)->get();
    }

    /**
     * @param  int  $courseId
     * @return Course|null
     */
    public function get(int $courseId): Course|null
    {
        return Course::find($courseId);
    }

    /**
     * Updates field collection into Model
     *
     * @param Course $course
     * @param Collection $fields
     * @return void
     * @throws ApiException
     */
    public function update(Course $course, Collection $fields): void
    {
        $success = $course->update($fields->all());

        if ($success === false) {
            throw new ApiException('Course-details database update failed.', 500);
        }
    }

    /**
     * Save a new course to the database
     *
     * @param Collection $attrs
     * @return Course
     */
    public function store(Collection $attrs): Course
    {
        return Course::create($attrs->all());
    }

    /**
     * Syncs course changes to a list of platforms
     *
     * @param string $refCode
     * @param Collection $fields
     * @param Collection|null $platforms
     * @return array|true
     * @throws Exception
     */
    public function syncUpdatesToPlatforms(string $refCode, Collection $fields, Collection $platforms = null): array|true
    {
        $failures = [];

        if ($platforms->isNotEmpty()) {
            //Sync for multiple platforms
            $platforms->each(function ($platform) use ($refCode, $fields, &$failures) {
                $res = $this->syncUpdate($refCode, $fields, $platform->web_address, $platform->token);
                if (is_numeric($res)) {
                    $failures[$platform->web_address] = $res;
                }
            });
        } else {
            //Sync to single Platform (platform-config defaults to multi-tenant details).
            $res = $this->syncUpdate($refCode, $fields);

            if (is_numeric($res)) {
                //Get current platform API URL
                $platformApiUrl = $this->getLmsRepo()->getDomain();
                //Register failure
                $failures[$platformApiUrl] = $res;
            }
        }

        return $failures ?: true;
    }

    /**
     * Pushes updated course info to an LMS instance
     *
     * @param string $refCode
     * @param Collection $fields
     * @param string|null $url
     * @param string|null $token
     * @return array|string|void
     */
    public function syncUpdate(string $refCode, Collection $fields, string $url = null, string $token = null)
    {
        $this->getLmsRepo()
            ->configure($url, $token);

        try {
            return $this->getLmsRepo()->updateCourse($refCode, $fields);
        } catch (Exception $exception) {
            if ($exception->getCode() === 404) {
                //TODO: Notify LMS Admins that the course does not exist when it should!
                return $exception->getCode();
            } else {
                //TODO: Notify LMS Admins + Devs that there was an error and this platform needs manual attention.
                return $exception->getCode();
            }
        }
    }

    /**
     * Handles deletion logic and exceptions
     *
     * TODO: Move into service class
     *
     * @param  Client  $client
     * @param  Course  $course
     * @param  array  $userIds
     * @return void
     * @throws ApiException
     */
    public function deleteCourseProgressForUsers(Client $client, Course $course, array $userIds): void
    {
        if (!empty($userIds)) {
            $recordCount = UserCourseProgress::deleteForClientCourseUsers($client->id, $course->id, $userIds);
        } else {
            $recordCount = UserCourseProgress::deleteForClientCourse($client->id, $course->id);
        }

        if (!is_numeric($recordCount)) {
            throw new ApiException('Failed to delete user course progress', Response::HTTP_BAD_REQUEST);
        } elseif ($recordCount === 0) {
            throw new ApiException('No data found to remove', Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @return Lms
     */
    public function getLmsRepo(): Lms
    {
        return $this->lmsRepo;
    }

    /**
     * @param Lms $lmsRepo
     */
    public function setLmsRepo(Lms $lmsRepo): void
    {
        $this->lmsRepo = $lmsRepo;
    }
}
