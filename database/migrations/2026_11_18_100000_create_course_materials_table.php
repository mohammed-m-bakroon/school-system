<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Files for a course (the book, the syllabus) or for one of its
        // lectures (slides, worksheets). Only enrolled students can open them.
        Schema::create('course_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            // Empty = a file for the whole course.
            $table->foreignId('lecture_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->nullableMorphs('author');
            $table->string('author_name')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'lecture_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_materials');
    }
};
