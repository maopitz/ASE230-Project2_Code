<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_date',
        'grade'
    ];

    protected $casts = [
        'enrollment_date' => 'date'
    ];

    // Relationship: Enrollment belongs to student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relationship: Enrollment belongs to course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}