<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function index(): JsonResponse
    {
        $bundles = Bundle::with('courses')->get();
        return response()->json($bundles);
    }

    public function show($id): JsonResponse
    {
        $bundle = Bundle::with('courses')->findOrFail($id);
        return response()->json($bundle);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'courses' => 'array',
            'courses.*' => 'exists:course,id'
        ]);

        $bundle = Bundle::create($request->only('name', 'description'));

        if ($request->has('courses')) {
            $bundle->courses()->sync($request->courses);
        }

        return response()->json($bundle, 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'courses' => 'array',
            'courses.*' => 'exists:course,id'
        ]);

        $bundle = Bundle::findOrFail($id);
        $bundle->update($request->only('name', 'description'));

        if ($request->has('courses')) {
            $bundle->courses()->sync($request->courses);
        }

        return response()->json($bundle);
    }

    public function destroy($id): JsonResponse
    {
        $bundle = Bundle::findOrFail($id);
        $bundle->courses()->detach();
        $bundle->delete();

        return response()->json(null, 204);
    }
}
