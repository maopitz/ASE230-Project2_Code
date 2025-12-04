<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample students
        Student::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@email.com',
            'enrollment_date' => '2024-09-01'
        ]);

        Student::create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.com',
            'enrollment_date' => '2024-09-01'
        ]);

        Student::create([
            'first_name' => 'Bob',
            'last_name' => 'Johnson',
            'email' => 'bob.johnson@email.com',
            'enrollment_date' => '2024-09-15'
        ]);

        Student::create([
            'first_name' => 'Alice',
            'last_name' => 'Williams',
            'email' => 'alice.williams@email.com',
            'enrollment_date' => '2024-09-20'
        ]);

        Student::create([
            'first_name' => 'Charlie',
            'last_name' => 'Brown',
            'email' => 'charlie.brown@email.com',
            'enrollment_date' => '2024-09-22'
        ]);

        // Create sample courses
        Course::create([
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Programming',
            'credits' => 3,
            'instructor' => 'Dr. Johnson'
        ]);

        Course::create([
            'course_code' => 'CS201',
            'course_name' => 'Data Structures',
            'credits' => 4,
            'instructor' => 'Prof. Williams'
        ]);

        Course::create([
            'course_code' => 'CS301',
            'course_name' => 'Database Systems',
            'credits' => 3,
            'instructor' => 'Dr. Martinez'
        ]);

        Course::create([
            'course_code' => 'CS401',
            'course_name' => 'Web Development',
            'credits' => 3,
            'instructor' => 'Prof. Davis'
        ]);

        Course::create([
            'course_code' => 'MATH201',
            'course_name' => 'Discrete Mathematics',
            'credits' => 4,
            'instructor' => 'Dr. Thompson'
        ]);

        // Create a test user with API token
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);

        // Create Sanctum token
        $user->createToken('test-token')->plainTextToken;
    }
}