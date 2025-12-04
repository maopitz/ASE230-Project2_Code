<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of enrollments.
     * GET /api/enrollments
     */
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->orderBy('enrollment_date', 'desc')
            ->get();

        // Format response to include student and course details
        $formatted = $enrollments->map(function ($enrollment) {
            return [
                'id' => $enrollment->id,
                'student_id' => $enrollment->student_id,
                'first_name' => $enrollment->student->first_name,
                'last_name' => $enrollment->student->last_name,
                'email' => $enrollment->student->email,
                'course_id' => $enrollment->course_id,
                'course_code' => $enrollment->course->course_code,
                'course_name' => $enrollment->course->course_name,
                'credits' => $enrollment->course->credits,
                'enrollment_date' => $enrollment->enrollment_date,
                'grade' => $enrollment->grade
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $formatted->count(),
            'data' => $formatted
        ], 200);
    }

    /**
     * Store a newly created enrollment.
     * POST /api/enrollments
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|integer|exists:students,id',
                'course_id' => 'required|integer|exists:courses,id',
                'grade' => 'nullable|string|max:2'
            ]);

            // Check if enrollment already exists
            $exists = Enrollment::where('student_id', $validated['student_id'])
                ->where('course_id', $validated['course_id'])
                ->first();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student already enrolled in this course'
                ], 409);
            }

            $enrollment = Enrollment::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Student enrolled successfully',
                'id' => $enrollment->id,
                'data' => $enrollment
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
     * Display the specified enrollment.
     * GET /api/enrollments/{id}
     */
    public function show(string $id)
    {
        $enrollment = Enrollment::with(['student', 'course'])->find($id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $enrollment
        ], 200);
    }

    /**
     * Update the specified enrollment.
     * PUT /api/enrollments/{id}
     */
    public function update(Request $request, string $id)
    {
        $enrollment = Enrollment::find($id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        try {
            $validated = $request->validate([
                'grade' => 'nullable|string|max:2'
            ]);

            $enrollment->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Enrollment updated successfully',
                'data' => $enrollment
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
     * Remove the specified enrollment.
     * DELETE /api/enrollments/{id}
     */
    public function destroy(string $id)
    {
        $enrollment = Enrollment::find($id);

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        $enrollment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Enrollment removed successfully'
        ], 200);
    }

    /**
     * Get all courses for a specific student.
     * GET /api/students/{id}/courses
     */
    public function studentCourses(string $studentId)
    {
        $student = Student::find($studentId);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $courses = $student->courses()
            ->withPivot('enrollment_date', 'grade', 'id')
            ->orderBy('enrollments.enrollment_date', 'desc')
            ->get();

        $formatted = $courses->map(function ($course) {
            return [
                'id' => $course->id,
                'course_code' => $course->course_code,
                'course_name' => $course->course_name,
                'credits' => $course->credits,
                'instructor' => $course->instructor,
                'enrollment_id' => $course->pivot->id,
                'enrollment_date' => $course->pivot->enrollment_date,
                'grade' => $course->pivot->grade
            ];
        });

        return response()->json([
            'success' => true,
            'student_id' => (int)$studentId,
            'count' => $formatted->count(),
            'data' => $formatted
        ], 200);
    }
}