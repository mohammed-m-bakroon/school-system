<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Enums\CourseStatus;
use App\Models\Admin;
use App\Models\Contact;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = 'ChangeMe!2026';

        Admin::query()->create([
            'name' => 'School Admin',
            'email' => 'admin@school.test',
            'password' => $password,
            'role' => AdminRole::SuperAdmin,
            'phone' => '5550101',
            'address' => 'Main campus',
            'gender' => 'female',
            'is_active' => true,
        ]);

        $mathematics = Course::query()->create([
            'title' => 'Mathematics',
            'summary' => 'Algebra, geometry, and problem solving for the current term.',
            'price' => 150,
            'status' => CourseStatus::Active,
        ]);

        Course::query()->create([
            'title' => 'Physics',
            'summary' => 'Mechanics and energy. Enrollment opens when the course becomes active.',
            'price' => 180,
            'status' => CourseStatus::Soon,
        ]);

        Teacher::query()->create([
            'course_id' => $mathematics->id,
            'name' => 'Nora Haddad',
            'email' => 'teacher@school.test',
            'password' => $password,
            'phone' => '5550102',
            'address' => 'Science building',
            'age' => 34,
            'gender' => 'female',
            'bio' => 'Mathematics teacher focused on clear explanations and weekly practice.',
            'is_active' => true,
        ]);

        Lecture::query()->create([
            'course_id' => $mathematics->id,
            'title' => 'Linear equations',
            'summary' => 'Balance equations and solve for the unknown.',
            'starts_at' => now()->addDays(2)->setTime(9, 0),
        ]);

        Lecture::query()->create([
            'course_id' => $mathematics->id,
            'title' => 'Graphs of functions',
            'summary' => 'Read a graph and describe how the function changes.',
            'starts_at' => now()->addDays(4)->setTime(9, 0),
        ]);

        $student = Student::query()->create([
            'name' => 'Adam Nasser',
            'email' => 'student@school.test',
            'password' => $password,
            'phone' => '5550103',
            'address' => 'Student housing',
            'age' => 17,
            'gender' => 'male',
        ]);

        $student->courses()->attach($mathematics->id);

        Contact::query()->create([
            'course_id' => $mathematics->id,
            'name' => 'Lina Saleh',
            'email' => 'lina@example.com',
            'message' => 'Please tell me when the next mathematics section opens.',
        ]);
    }
}
