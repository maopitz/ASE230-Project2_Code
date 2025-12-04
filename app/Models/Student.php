<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'enrollment_date'
    ];

    protected $casts = [
        'enrollment_date' => 'date'
    ];

    // Relationship: Student has many enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Relationship: Student has many courses through enrollments
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('enrollment_date', 'grade')
                    ->withTimestamps();
    }
}