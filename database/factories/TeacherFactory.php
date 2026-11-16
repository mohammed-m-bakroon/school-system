<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;
use WeakMap;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    /** Course chosen for each teacher being made, attached after it is saved. */
    private static ?WeakMap $pendingCourses = null;

    public function definition(): array
    {
        return [
            // Not a column: the teacher is attached to this course after it is
            // saved (see configure()). Pass 'course_id' => null for no course.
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

    public function configure(): static
    {
        self::$pendingCourses ??= new WeakMap;

        return $this
            ->afterMaking(function (Teacher $teacher): void {
                $attributes = $teacher->getAttributes();

                if (array_key_exists('course_id', $attributes)) {
                    self::$pendingCourses[$teacher] = $attributes['course_id'];
                    $teacher->offsetUnset('course_id');
                }
            })
            ->afterCreating(function (Teacher $teacher): void {
                $courseId = self::$pendingCourses[$teacher] ?? null;

                if ($courseId !== null) {
                    $teacher->courses()->attach($courseId);
                }
            });
    }

    /** A teacher of the given courses (instead of one new course). */
    public function teaching(Course|int ...$courses): static
    {
        return $this->state(['course_id' => null])->afterCreating(
            fn (Teacher $teacher) => $teacher->courses()->attach(
                array_map(fn (Course|int $course) => $course instanceof Course ? $course->id : $course, $courses),
            ),
        );
    }
}
