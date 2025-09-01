<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Services\CourseService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CourseController extends Controller
{
    /**
     * @param  Request  $request
     * @param  CourseService  $courseService
     * @return JsonResponse
     */
    public function index(Request $request, CourseService $courseService): JsonResponse
    {
        //Refactor to FormRequest if it grows further
        $inputs = $request->validate([
            'filter' => 'string|max:100|required_with:filter_value',
            'filter_value' => 'string|max:100|required_with:filter',
        ]);

        if (!empty($inputs)) {
            $filter = $inputs['filter'];
            $filterValue = $inputs['filter_value'];

            return response()->json($courseService->getFiltered($filter, $filterValue));
        }

        return response()->json($courseService->getAll());
    }

    /**
     * Store a new course.
     *
     * @param CreateCourseRequest $request
     * @param CourseService $courseService
     * @return JsonResponse
     */
    public function store(CreateCourseRequest $request, CourseService $courseService): JsonResponse
    {
        $attrs = $request->safe()->collect();

        $course = $courseService->store($attrs);

        return response()->json($course, Response::HTTP_CREATED);
    }


    /**
     * Return the course fields
     *
     * @param CourseService $courseService
     * @param int $id
     * @return JsonResponse
     */
    public function show(CourseService $courseService, int $id): JsonResponse
    {
        $course = $courseService->get($id);

        if (!empty($course)) {
            return response()->json($course);
        }

        throw new NotFoundHttpException();
    }

    /**
     * Update course details across
     *
     * @param UpdateCourseRequest $request
     * @param CourseService $courseService
     * @param Course $course
     * @return JsonResponse | Response
     * @throws Exception
     */
    public function update(UpdateCourseRequest $request, CourseService $courseService, Course $course): JsonResponse|Response
    {
        $fields = $request->safe()->collect();
//        $refCode = $course->reference_code;
//        $platforms = Platform::getByCourse($course->id);

        //Update Laravel Model
        $courseService->update($course, $fields);

        //Attempt to sync updates across appropriate Platforms
//        $result = $courseService->syncUpdatesToPlatforms(
//            $refCode,
//            $fields,
//            $platforms
//        );

        //Respond with 204 or 200 & issue details for client
//        if ($result === true) {
            return response()->noContent();
//        } else {
//            return response()->json([
//                'issues' => $result,
//            ]);
//        }
    }
}
