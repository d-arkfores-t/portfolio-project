<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserCourseProgressRequest;
use App\Models\Client;
use App\Models\Course;
use App\Models\UserCourseProgress;
use App\Services\CourseService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class UserCourseProgressController extends Controller
{
    /**
     * Display the specified resource.
     *
     * @param  string  $clientId
     * @param  int  $courseId
     * @return JsonResponse
     */
    public function show(string $clientId, int $courseId): JsonResponse
    {
        $prog = UserCourseProgress::where('course_id', $courseId)
            ->where('client_id', $clientId)
            ->get();

        return response()->json($prog);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UserCourseProgressRequest $request
     * @param Client $client
     * @param Course $course
     * @return JsonResponse
     * @throws Exception
     */
    public function update(UserCourseProgressRequest $request, Client $client, Course $course): JsonResponse
    {
        $urlParams = [
            'client_id' => $client->id,
            'course_id' => $course->id,
        ];

        $params = collect($request->safe())->merge($urlParams);

        if (count($params)) {
            $prog = UserCourseProgress::createOrUpdate($params);

            if ($prog !== false) {
                return response()->json($prog, Response::HTTP_CREATED);
            }
        }

        throw new ApiException('Failed to update user course progress', Response::HTTP_BAD_REQUEST);
    }

    public function destroy(Request $request, Client $client, Course $course, CourseService $courseService): Response
    {
        $params = collect($request->validate([
            'user_ids' => 'array',
        ]));

        $courseService->deleteCourseProgressForUsers($client, $course, $params->get('user_ids', []));

        return response()->noContent();
    }

    public function showClientCoursePlatformUsers(Client $client, Course $course): JsonResponse
    {
        return response()->json(
            [
                'platform_users' => UserCourseProgress::getProgressTrackedUsersForCourse($client->id, $course->id)
            ]
        );
    }
}
