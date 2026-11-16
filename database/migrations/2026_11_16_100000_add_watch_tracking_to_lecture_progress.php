<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lecture_progress', function (Blueprint $table) {
            // Where the student stopped, for "continue where you left off".
            $table->unsignedInteger('position_seconds')->default(0)->after('completed_at');
            $table->unsignedInteger('duration_seconds')->nullable()->after('position_seconds');
            // One character per 10-second segment of the video: '1' = watched.
            // Counts each part once, so rewatching or skipping ahead does not
            // inflate how much was watched.
            $table->text('watched_segments')->nullable()->after('duration_seconds');
            $table->unsignedTinyInteger('watched_percent')->default(0)->after('watched_segments');
            $table->timestamp('last_watched_at')->nullable()->after('watched_percent');

            $table->index(['student_id', 'last_watched_at']);
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            // Printed on the certificate; anyone with it can check the certificate.
            $table->string('code', 20)->unique();
            // Kept as they were on the day it was issued.
            $table->string('student_name');
            $table->string('course_title');
            $table->timestamp('issued_at');
            $table->timestamps();

            $table->unique(['student_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');

        Schema::table('lecture_progress', function (Blueprint $table) {
            $table->dropIndex(['student_id', 'last_watched_at']);
            $table->dropColumn(['position_seconds', 'duration_seconds', 'watched_segments', 'watched_percent', 'last_watched_at']);
        });
    }
};
