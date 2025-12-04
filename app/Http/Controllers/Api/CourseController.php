<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     * GET /api/courses
     */
    public function index()
    {
        $courses = Course::orderBy('course_code')->get();
        
        return response()->json([
            'success' => true,
            'count' => $courses->count(),
            'data' => $courses
        ], 200);
    }

    /**
     * Store a newly created course.
     * POST /api/courses
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_code' => 'required|string|max:20|unique:courses,course_code',
                'course_name' => 'required|string|max:255',
                'credits' => 'required|integer|min:1',
                'instructor' => 'nullable|string|max:100'
            ]);

            $course = Course::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Course created successfully',
                'id' => $course->id,
                'data' => $course
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 400);
        }
    }

    /**
     * Display the specified course.
     * GET /api/courses/{id}
     */
    public function show(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $course
        ], 200);
    }

    /**
     * Update the specified course.
     * PUT /api/courses/{id}
     */
    public function update(Request $request, string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        try {
            $validated = $request->validate([
                'course_code' => 'required|string|max:20|unique:courses,course_code,' . $id,
                'course_name' => 'required|string|max:255',
                'credits' => 'required|integer|min:1',
                'instructor' => 'nullable|string|max:100'
            ]);

            $course->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully',
                'data' => $course
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 400);
        }
    }

    /**
     * Remove the specified course.
     * DELETE /api/courses/{id}
     */
    public function destroy(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully'
        ], 200);
    }
}