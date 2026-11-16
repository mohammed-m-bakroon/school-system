<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A teacher can teach several courses, and a course can have several
 * teachers. Every teacher keeps the course they had (teachers.course_id is
 * copied into the new table before it is dropped).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_teacher', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'teacher_id']);
            $table->index('teacher_id');
        });

        $now = now();

        DB::table('teachers')->whereNotNull('course_id')->orderBy('id')->each(function (object $teacher) use ($now): void {
            DB::table('course_teacher')->insert([
                'course_id' => $teacher->course_id,
                'teacher_id' => $teacher->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_id');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        // Back to one course per teacher: keep the first one.
        DB::table('course_teacher')->orderBy('id')->get()->groupBy('teacher_id')->each(
            fn ($rows, $teacherId) => DB::table('teachers')->where('id', $teacherId)->update(['course_id' => $rows->first()->course_id]),
        );

        Schema::dropIfExists('course_teacher');
    }
};
