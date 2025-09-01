<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CourseType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseTypeController extends Controller
{
    /**
     * Get all course-types
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json(CourseType::all());
    }
}
