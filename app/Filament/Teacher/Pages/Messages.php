<?php

namespace App\Filament\Teacher\Pages;

use App\Exceptions\SchoolException;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\ChatService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;

/**
 * Private chat with the students of the teacher's course. The page polls
 * every 3 seconds (see the view), so new messages appear on their own.
 */
class Messages extends Page
{
    protected string $view = 'filament.teacher.pages.messages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Messages';

    protected static ?int $navigationSort = 1;

    protected ?string $heading = 'Messages';

    /** The open conversation's student. */
    #[Url(as: 'student')]
    public ?int $studentId = null;

    public string $search = '';

    public static function getNavigationBadge(): ?string
    {
        $teacher = Auth::guard('teacher')->user();
        $unread = $teacher ? app(ChatService::class)->unreadForTeacher($teacher) : 0;

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public function teacher(): Teacher
    {
        return Auth::guard('teacher')->user();
    }

    public function open(int $studentId): void
    {
        $this->studentId = $studentId;
    }

    public function send(string $body): bool
    {
        $student = $this->selectedStudent();

        if (! $student) {
            return false;
        }

        $chat = app(ChatService::class);

        try {
            $conversation = Conversation::query()->firstOrCreate([
                'student_id' => $student->id,
                'teacher_id' => $this->teacher()->id,
            ]);
            $chat->send($conversation, ChatMessage::TEACHER, $body);
        } catch (SchoolException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();

            return false;
        }

        return true;
    }

    /** Only a student enrolled in this teacher's course can be opened. */
    public function selectedStudent(): ?Student
    {
        if (! $this->studentId) {
            return null;
        }

        return app(ChatService::class)->studentsQueryFor($this->teacher())->find($this->studentId);
    }

    protected function getViewData(): array
    {
        $teacher = $this->teacher();
        $chat = app(ChatService::class);
        $student = $this->selectedStudent();

        $conversation = $student
            ? Conversation::query()->where(['student_id' => $student->id, 'teacher_id' => $teacher->id])->first()
            : null;

        if ($conversation) {
            $chat->markRead($conversation, ChatMessage::TEACHER);
        }

        return [
            'hasCourse' => $teacher->courses()->exists(),
            'students' => $this->studentList($teacher),
            'student' => $student,
            'messages' => $conversation ? $chat->messages($conversation) : collect(),
            'studentReadUpTo' => $conversation?->student_last_read_id ?? 0,
        ];
    }

    /**
     * Students of the course, the most recent conversations first, each with
     * their last message and unread count. Three queries however many students.
     */
    private function studentList(Teacher $teacher): Collection
    {
        $conversations = Conversation::query()
            ->where('teacher_id', $teacher->id)
            ->with('latestMessage')
            ->get()
            ->keyBy('student_id');

        $unread = ChatMessage::query()
            ->join('conversations', 'conversations.id', '=', 'chat_messages.conversation_id')
            ->where('conversations.teacher_id', $teacher->id)
            ->where('chat_messages.sender', ChatMessage::STUDENT)
            ->whereColumn('chat_messages.id', '>', 'conversations.teacher_last_read_id')
            ->groupBy('conversations.student_id')
            ->selectRaw('conversations.student_id, count(*) as total')
            ->pluck('total', 'student_id');

        $search = trim($this->search);

        return app(ChatService::class)->studentsQueryFor($teacher)
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->get(['id', 'name', 'email', 'photo'])
            ->map(fn (Student $student) => (object) [
                'id' => $student->id,
                'name' => $student->name,
                'photo_url' => $student->photoUrl(),
                'last' => $conversations->get($student->id)?->latestMessage,
                'last_at' => $conversations->get($student->id)?->last_message_at,
                'unread' => (int) ($unread[$student->id] ?? 0),
            ])
            ->sortBy([
                fn ($a, $b) => ($b->last_at?->timestamp ?? 0) <=> ($a->last_at?->timestamp ?? 0),
                fn ($a, $b) => strcmp($a->name, $b->name),
            ])
            ->values();
    }
}
