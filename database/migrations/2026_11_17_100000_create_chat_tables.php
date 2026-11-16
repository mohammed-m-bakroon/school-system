<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One private conversation per student and teacher.
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->timestamp('last_message_at')->nullable();
            // The newest message each side has seen; anything after it is unread.
            $table->unsignedBigInteger('student_last_read_id')->default(0);
            $table->unsignedBigInteger('teacher_last_read_id')->default(0);
            $table->timestamps();

            $table->unique(['student_id', 'teacher_id']);
            $table->index(['teacher_id', 'last_message_at']);
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('sender', 10); // 'student' or 'teacher'
            $table->text('body');
            $table->timestamps();

            $table->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('conversations');
    }
};
