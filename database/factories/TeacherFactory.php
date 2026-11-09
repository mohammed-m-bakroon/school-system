<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'ChangeMe!2026',
            'phone' => '5550199',
            'address' => fake()->streetAddress(),
            'age' => 35,
            'gender' => 'male',
            'bio' => fake()->sentence(10),
            'is_active' => true,
        ];
    }
}
