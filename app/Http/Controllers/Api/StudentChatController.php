<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentChatController extends Controller
{
    public function __construct(private ChatService $chat) {}

    /** The teachers the student can message, newest conversation first. */
    public function index(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');
        $teachers = $this->chat->teachersFor($student);

        $conversations = Conversation::query()
            ->where('student_id', $student->id)
            ->whereIn('teacher_id', $teachers->pluck('id'))
            ->with('latestMessage')
            // Unread counts for every conversation in the same query.
            ->withCount(['messages as unread_for_student' => fn ($query) => $query
                ->where('sender', '!=', ChatMessage::STUDENT)
                ->whereColumn('chat_messages.id', '>', 'conversations.student_last_read_id')])
            ->get()
            ->keyBy('teacher_id');

        $rows = $teachers->map(function (Teacher $teacher) use ($conversations) {
            $conversation = $conversations->get($teacher->id);
            $last = $conversation?->latestMessage;

            return [
                'teacher' => $this->teacher($teacher),
                'last_message' => $last ? [
                    'body' => $last->body,
                    'mine' => $last->sender === ChatMessage::STUDENT,
                    'created_at' => $last->created_at->toIso8601String(),
                ] : null,
                'unread' => (int) ($conversation?->unread_for_student ?? 0),
                'last_message_at' => $conversation?->last_message_at?->toIso8601String(),
            ];
        })->sortByDesc(fn (array $row) => $row['last_message_at'] ?? '')->values();

        return response()->json(['data' => $rows]);
    }

    /** Messages with one teacher. With ?after=<id>, only newer ones (used for polling). */
    public function show(Request $request, Teacher $teacher): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');
        $conversation = $this->chat->conversation($student, $teacher);
        $after = max(0, (int) $request->query('after', 0));

        $messages = $this->chat->messages($conversation, $after);
        $this->chat->markRead($conversation, ChatMessage::STUDENT);

        return response()->json([
            'data' => [
                'teacher' => $this->teacher($teacher),
                'messages' => $messages->map(fn (ChatMessage $message) => $this->message($message))->values(),
                // The teacher has seen everything up to this message.
                'read_up_to' => $conversation->teacher_last_read_id,
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function store(Request $request, Teacher $teacher): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');
        $conversation = $this->chat->conversation($student, $teacher);

        $body = $request->validate([
            'body' => ['required', 'string', 'max:'.ChatMessage::MAX_LENGTH],
        ])['body'];

        $message = $this->chat->send($conversation, ChatMessage::STUDENT, $body);

        return response()->json(['data' => $this->message($message)], 201);
    }

    public function unread(Request $request): JsonResponse
    {
        return response()->json(['data' => ['unread' => $this->chat->unreadForStudent($request->user('student'))]])
            ->header('Cache-Control', 'no-store');
    }

    private function teacher(Teacher $teacher): array
    {
        return [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'photo_url' => $teacher->photoUrl(),
            // In the list, only the courses this teacher shares with the student
            // (teachersFor loads those); a teacher's courses are public anyway.
            'course' => $teacher->courses->pluck('title')->join('، '),
        ];
    }

    private function message(ChatMessage $message): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'mine' => $message->sender === ChatMessage::STUDENT,
            'created_at' => $message->created_at->toIso8601String(),
        ];
    }
}
