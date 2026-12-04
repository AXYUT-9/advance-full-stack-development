<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()?->role === 'admin'
            ? Course::orderBy('name')->get()
            : $request->user()?->courses()->orderBy('name')->get() ?? collect();

        return CourseResource::collection($courses);
    }

    public function store(StoreCourseRequest $request)
    {
        abort_unless($request->user(), 401);

        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $course = $request->user()->courses()->create($validated);

        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        return new CourseResource($course);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();
        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }
        $course->update($validated);

        return new CourseResource($course->fresh());
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return response()->json(null, 204);
    }
}
