<?php

namespace Tests\Feature;

use App\Filament\Teacher\Pages\Messages;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Teacher $teacher;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->course = Course::factory()->create(['title' => 'Physics']);
        $this->teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true, 'name' => 'Ms Huda']);
        $this->student = Student::factory()->create(['name' => 'Omar']);
        $this->student->courses()->attach($this->course->id);
    }

    private function asTeacher(): void
    {
        $this->actingAs($this->teacher, 'teacher');
        Filament::setCurrentPanel('teacher');
    }

    public function test_student_lists_their_teachers_and_sends_a_message(): void
    {
        $this->actingAs($this->student, 'student')
            ->getJson('/api/student/chats')
            ->assertOk()
            ->assertJsonPath('data.0.teacher.name', 'Ms Huda')
            ->assertJsonPath('data.0.teacher.course', 'Physics')
            ->assertJsonPath('data.0.unread', 0);

        $this->postJson("/api/student/chats/{$this->teacher->id}", ['body' => '  When is the exam?  '])
            ->assertCreated()
            ->assertJsonPath('data.body', 'When is the exam?')
            ->assertJsonPath('data.mine', true);

        $this->getJson("/api/student/chats/{$this->teacher->id}")
            ->assertOk()
            ->assertJsonCount(1, 'data.messages')
            ->assertJsonPath('data.read_up_to', 0);
    }

    public function test_polling_returns_only_new_messages(): void
    {
        $conversation = Conversation::query()->create(['student_id' => $this->student->id, 'teacher_id' => $this->teacher->id]);
        $first = $conversation->messages()->create(['sender' => ChatMessage::TEACHER, 'body' => 'Hello']);
        $conversation->messages()->create(['sender' => ChatMessage::TEACHER, 'body' => 'Any questions?']);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/chats/{$this->teacher->id}?after={$first->id}")
            ->assertJsonCount(1, 'data.messages')
            ->assertJsonPath('data.messages.0.body', 'Any questions?')
            ->assertJsonPath('data.messages.0.mine', false);
    }

    public function test_unread_count_clears_when_the_student_opens_the_chat(): void
    {
        $conversation = Conversation::query()->create(['student_id' => $this->student->id, 'teacher_id' => $this->teacher->id]);
        $conversation->messages()->create(['sender' => ChatMessage::TEACHER, 'body' => 'One']);
        $conversation->messages()->create(['sender' => ChatMessage::TEACHER, 'body' => 'Two']);

        $this->actingAs($this->student, 'student')->getJson('/api/student/chats/unread')->assertJsonPath('data.unread', 2);
        $this->getJson('/api/student/me')->assertJsonPath('data.unread_messages', 2);
        $this->getJson('/api/student/chats')->assertJsonPath('data.0.unread', 2);

        $this->getJson("/api/student/chats/{$this->teacher->id}")->assertOk();

        $this->getJson('/api/student/chats/unread')->assertJsonPath('data.unread', 0);
    }

    public function test_students_cannot_message_teachers_of_other_courses(): void
    {
        $other = Teacher::factory()->create(['course_id' => Course::factory()->create()->id, 'is_active' => true]);

        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/chats/{$other->id}", ['body' => 'Hi'])
            ->assertForbidden();
        $this->getJson("/api/student/chats/{$other->id}")->assertForbidden();

        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_chat_ends_when_the_enrollment_ends(): void
    {
        $this->student->courses()->detach($this->course->id);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/chats/{$this->teacher->id}")
            ->assertForbidden();
        $this->getJson('/api/student/chats')->assertJsonCount(0, 'data');
    }

    public function test_inactive_teachers_cannot_be_messaged(): void
    {
        $this->teacher->update(['is_active' => false]);

        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/chats/{$this->teacher->id}", ['body' => 'Hi'])
            ->assertForbidden();
    }

    public function test_empty_and_too_long_messages_are_rejected(): void
    {
        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/chats/{$this->teacher->id}", ['body' => '   '])
            ->assertStatus(422);

        $this->postJson("/api/student/chats/{$this->teacher->id}", ['body' => str_repeat('a', 2001)])
            ->assertStatus(422);

        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_messages_stay_private_between_one_student_and_the_teacher(): void
    {
        $classmate = Student::factory()->create();
        $classmate->courses()->attach($this->course->id);

        Conversation::query()
            ->create(['student_id' => $this->student->id, 'teacher_id' => $this->teacher->id])
            ->messages()->create(['sender' => ChatMessage::STUDENT, 'body' => 'Private question']);

        $this->actingAs($classmate, 'student')
            ->getJson("/api/student/chats/{$this->teacher->id}")
            ->assertJsonCount(0, 'data.messages');
    }

    public function test_teacher_sees_the_conversation_and_replies(): void
    {
        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/chats/{$this->teacher->id}", ['body' => 'When is the exam?']);

        $this->asTeacher();
        $this->assertSame('1', Messages::getNavigationBadge());

        Livewire::test(Messages::class)
            ->assertSee('Omar')
            ->assertSee('When is the exam?')
            ->call('open', $this->student->id)
            ->call('send', 'Next Sunday at 9.')
            ->assertReturned(true)
            ->assertSee('Next Sunday at 9.');

        $this->assertNull(Messages::getNavigationBadge());

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/chats/{$this->teacher->id}")
            ->assertJsonPath('data.messages.1.body', 'Next Sunday at 9.')
            ->assertJsonPath('data.messages.1.mine', false);
    }

    public function test_teacher_cannot_open_students_outside_their_course(): void
    {
        $outsider = Student::factory()->create(['name' => 'Outsider']);
        $this->asTeacher();

        Livewire::test(Messages::class)
            ->assertDontSee('Outsider')
            ->set('studentId', $outsider->id)
            ->call('send', 'Hello')
            ->assertReturned(false);

        $this->assertDatabaseCount('chat_messages', 0);
    }
}
