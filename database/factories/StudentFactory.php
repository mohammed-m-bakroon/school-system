<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'ChangeMe!2026',
            'phone' => '5550100',
            'address' => fake()->streetAddress(),
            'age' => 18,
            'gender' => 'female',
        ];
    }
}
