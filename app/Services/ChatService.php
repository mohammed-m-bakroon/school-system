<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Private one-to-one chat between a student and a teacher of a course the
 * student is enrolled in. When the enrollment ends, so does the chat.
 */
class ChatService
{
    /**
     * Active teachers of the courses the student is enrolled in, each with
     * only the courses they share with this student loaded.
     */
    public function teachersFor(Student $student): Collection
    {
        $enrolled = $student->enrollments()->select('course_id');

        return Teacher::query()
            ->where('is_active', true)
            ->whereHas('courses', fn (Builder $query) => $query->whereIn('courses.id', $enrolled))
            ->with(['courses' => fn ($query) => $query->whereIn('courses.id', $enrolled)->select(['courses.id', 'courses.title'])])
            ->orderBy('name')
            ->get();
    }

    public function canChat(Student $student, Teacher $teacher): bool
    {
        return $teacher->is_active
            && $student->enrollments()->whereIn('course_id', $teacher->courses()->select('courses.id'))->exists();
    }

    /** Students the teacher can chat with: everyone enrolled in any of their courses. */
    public function studentsQueryFor(Teacher $teacher): Builder
    {
        return Student::query()->whereHas(
            'enrollments',
            fn (Builder $query) => $query->whereIn('course_id', $teacher->courses()->select('courses.id')),
        );
    }

    public function conversation(Student $student, Teacher $teacher): Conversation
    {
        if (! $this->canChat($student, $teacher)) {
            throw new SchoolException('You can only message teachers of courses you are enrolled in.', 403);
        }

        $attributes = ['student_id' => $student->id, 'teacher_id' => $teacher->id];

        try {
            return Conversation::query()->firstOrCreate($attributes);
        } catch (UniqueConstraintViolationException) {
            return Conversation::query()->where($attributes)->firstOrFail();
        }
    }

    public function send(Conversation $conversation, string $sender, string $body): ChatMessage
    {
        $body = trim($body);

        if ($body === '') {
            throw new SchoolException('Please write a message.');
        }

        if (mb_strlen($body) > ChatMessage::MAX_LENGTH) {
            throw new SchoolException('This message is too long.');
        }

        return DB::transaction(function () use ($conversation, $sender, $body) {
            $message = $conversation->messages()->create(['sender' => $sender, 'body' => $body]);

            $conversation->update([
                'last_message_at' => $message->created_at,
                // Your own message is never unread for you.
                $sender.'_last_read_id' => $message->id,
            ]);

            return $message;
        });
    }

    /**
     * The newest messages (first load), or only those after $afterId (each
     * poll), oldest first.
     *
     * @return Collection<int, ChatMessage>
     */
    public function messages(Conversation $conversation, int $afterId = 0): Collection
    {
        if ($afterId > 0) {
            return $conversation->messages()->where('id', '>', $afterId)->orderBy('id')->limit(200)->get();
        }

        return $conversation->messages()->orderByDesc('id')->limit(100)->get()->reverse()->values();
    }

    public function markRead(Conversation $conversation, string $reader): void
    {
        $column = $reader.'_last_read_id';
        $latest = (int) $conversation->messages()->max('id');

        if ($latest > $conversation->{$column}) {
            $conversation->update([$column => $latest]);
        }
    }

    public function unreadForStudent(Student $student): int
    {
        $teacherIds = $this->teachersFor($student)->pluck('id');

        return ChatMessage::query()
            ->where('sender', ChatMessage::TEACHER)
            ->whereHas('conversation', fn (Builder $query) => $query
                ->where('student_id', $student->id)
                ->whereIn('teacher_id', $teacherIds)
                ->whereColumn('chat_messages.id', '>', 'conversations.student_last_read_id'))
            ->count();
    }

    public function unreadForTeacher(Teacher $teacher): int
    {
        return ChatMessage::query()
            ->where('sender', ChatMessage::STUDENT)
            ->whereHas('conversation', fn (Builder $query) => $query
                ->where('teacher_id', $teacher->id)
                ->whereIn('student_id', $this->studentsQueryFor($teacher)->select('students.id'))
                ->whereColumn('chat_messages.id', '>', 'conversations.teacher_last_read_id'))
            ->count();
    }
}
