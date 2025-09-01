<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class DataVisController extends Controller
{
    public function getAllActivity(Request $request): JsonResponse
    {
        $activity = Activity::latest()->take(250)->get();
        return response()->json($activity);
    }
}
