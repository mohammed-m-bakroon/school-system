<x-filament-panels::page>
    <style>
        .chat { display: grid; grid-template-columns: 300px minmax(0, 1fr); height: calc(100vh - 13rem); min-height: 420px; border: 1px solid rgb(0 0 0 / .1); border-radius: .75rem; overflow: hidden; background: #fff; }
        .dark .chat { background: rgb(255 255 255 / .03); border-color: rgb(255 255 255 / .1); }
        .chat-side { display: flex; flex-direction: column; min-height: 0; border-inline-end: 1px solid rgb(0 0 0 / .1); }
        .dark .chat-side { border-color: rgb(255 255 255 / .1); }
        .chat-search { padding: .75rem; border-bottom: 1px solid rgb(0 0 0 / .08); }
        .dark .chat-search { border-color: rgb(255 255 255 / .08); }
        .chat-list { flex: 1; overflow-y: auto; margin: 0; padding: 0; list-style: none; }
        .chat-person { display: flex; gap: .75rem; align-items: center; width: 100%; padding: .75rem; text-align: start; border: 0; background: none; cursor: pointer; color: inherit; font: inherit; }
        .chat-person:hover { background: rgb(0 0 0 / .04); }
        .dark .chat-person:hover { background: rgb(255 255 255 / .05); }
        .chat-person.is-active { background: rgb(0 0 0 / .06); }
        .dark .chat-person.is-active { background: rgb(255 255 255 / .08); }
        .chat-avatar { width: 2.5rem; height: 2.5rem; flex: none; border-radius: 9999px; object-fit: cover; display: grid; place-items: center; font-weight: 600; background: rgb(0 0 0 / .08); }
        .dark .chat-avatar { background: rgb(255 255 255 / .1); }
        .chat-person-text { flex: 1; min-width: 0; display: grid; gap: .1rem; }
        .chat-person-text strong { font-weight: 600; font-size: .9rem; }
        .chat-preview { font-size: .8rem; opacity: .65; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-unread { min-width: 1.4rem; height: 1.4rem; padding: 0 .4rem; border-radius: 9999px; display: grid; place-items: center; font-size: .75rem; font-weight: 700; color: #fff; background: #dc2626; }
        .chat-main { display: flex; flex-direction: column; min-height: 0; }
        .chat-head { display: flex; gap: .75rem; align-items: center; padding: .75rem 1rem; border-bottom: 1px solid rgb(0 0 0 / .08); }
        .dark .chat-head { border-color: rgb(255 255 255 / .08); }
        .chat-thread { flex: 1; overflow-y: auto; padding: 1rem; display: flex; flex-direction: column; gap: .5rem; }
        .chat-bubble { max-width: 75%; padding: .5rem .75rem; border-radius: .9rem; white-space: pre-wrap; overflow-wrap: anywhere; font-size: .9rem; line-height: 1.45; }
        .chat-bubble.theirs { align-self: flex-start; background: rgb(0 0 0 / .06); border-end-start-radius: .25rem; }
        .dark .chat-bubble.theirs { background: rgb(255 255 255 / .08); }
        .chat-bubble.mine { align-self: flex-end; background: #8d6232; color: #fff; border-end-end-radius: .25rem; }
        .chat-time { display: block; margin-top: .2rem; font-size: .7rem; opacity: .7; }
        .chat-form { display: flex; gap: .5rem; align-items: flex-end; padding: .75rem; border-top: 1px solid rgb(0 0 0 / .08); }
        .dark .chat-form { border-color: rgb(255 255 255 / .08); }
        .chat-form textarea { flex: 1; resize: none; max-height: 8rem; padding: .55rem .75rem; border-radius: .5rem; border: 1px solid rgb(0 0 0 / .15); background: transparent; color: inherit; font: inherit; font-size: .9rem; }
        .dark .chat-form textarea { border-color: rgb(255 255 255 / .15); }
        .chat-empty { margin: auto; text-align: center; opacity: .6; padding: 2rem; font-size: .9rem; }
        @media (max-width: 768px) {
            .chat { grid-template-columns: 1fr; height: auto; }
            .chat-side { border-inline-end: 0; max-height: 40vh; border-bottom: 1px solid rgb(0 0 0 / .1); }
            .chat-main { height: 60vh; }
        }
    </style>

    @if (! $hasCourse)
        <x-filament::section>
            You are not assigned to a course yet, so there are no students to message.
        </x-filament::section>
    @else
        {{-- Polls for new messages every 3 seconds while the tab is open. --}}
        <div class="chat" wire:poll.3s>
            <aside class="chat-side">
                <div class="chat-search">
                    <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                        <x-filament::input type="search" wire:model.live.debounce.400ms="search" placeholder="Search students" />
                    </x-filament::input.wrapper>
                </div>
                <ul class="chat-list">
                    @forelse ($students as $row)
                        <li wire:key="student-{{ $row->id }}">
                            <button type="button" class="chat-person {{ $student?->id === $row->id ? 'is-active' : '' }}" wire:click="open({{ $row->id }})">
                                @if ($row->photo_url)
                                    <img class="chat-avatar" src="{{ $row->photo_url }}" alt="">
                                @else
                                    <span class="chat-avatar" aria-hidden="true">{{ mb_substr($row->name, 0, 1) }}</span>
                                @endif
                                <span class="chat-person-text">
                                    <strong>{{ $row->name }}</strong>
                                    <span class="chat-preview">
                                        @if ($row->last)
                                            {{ $row->last->sender === 'teacher' ? 'You: ' : '' }}{{ \Illuminate\Support\Str::limit($row->last->body, 60) }}
                                        @else
                                            No messages yet
                                        @endif
                                    </span>
                                </span>
                                @if ($row->unread > 0)
                                    <span class="chat-unread" aria-label="{{ $row->unread }} unread">{{ $row->unread > 9 ? '9+' : $row->unread }}</span>
                                @endif
                            </button>
                        </li>
                    @empty
                        <li class="chat-empty">{{ $search !== '' ? 'No students match your search.' : 'No students are enrolled in your course yet.' }}</li>
                    @endforelse
                </ul>
            </aside>

            <section class="chat-main">
                @if (! $student)
                    <p class="chat-empty">Choose a student to read and send messages.</p>
                @else
                    <header class="chat-head">
                        @if ($student->photoUrl())
                            <img class="chat-avatar" src="{{ $student->photoUrl() }}" alt="">
                        @else
                            <span class="chat-avatar" aria-hidden="true">{{ mb_substr($student->name, 0, 1) }}</span>
                        @endif
                        <div>
                            <strong>{{ $student->name }}</strong>
                            <div class="chat-preview">{{ $student->email }}</div>
                        </div>
                    </header>

                    <div
                        class="chat-thread"
                        wire:key="thread-{{ $student->id }}"
                        x-data="{ stick: true }"
                        x-init="
                            $el.scrollTop = $el.scrollHeight;
                            new MutationObserver(() => { if (stick) $el.scrollTop = $el.scrollHeight }).observe($el, { childList: true, subtree: true });
                        "
                        x-on:scroll="stick = $el.scrollHeight - $el.scrollTop - $el.clientHeight < 80"
                    >
                        @forelse ($messages as $message)
                            <div wire:key="message-{{ $message->id }}" class="chat-bubble {{ $message->sender === 'teacher' ? 'mine' : 'theirs' }}" dir="auto">{{ $message->body }}<span class="chat-time">{{ $message->created_at->format('M j, H:i') }}@if ($message->sender === 'teacher' && $message->id <= $studentReadUpTo) · Seen @endif</span></div>
                        @empty
                            <p class="chat-empty">No messages yet. Say hello to {{ $student->name }}.</p>
                        @endforelse
                    </div>

                    {{-- The text stays in the browser (wire:ignore) so a poll never wipes what you are typing. --}}
                    <form
                        class="chat-form"
                        wire:key="form-{{ $student->id }}"
                        x-data="{ body: '', sending: false }"
                        x-on:submit.prevent="
                            if (sending || body.trim() === '') return;
                            sending = true;
                            $wire.send(body).then((ok) => { if (ok) body = ''; }).finally(() => { sending = false; $nextTick(() => $refs.input.focus()); });
                        "
                    >
                        <textarea
                            wire:ignore
                            x-ref="input"
                            x-model="body"
                            rows="1"
                            maxlength="{{ \App\Models\ChatMessage::MAX_LENGTH }}"
                            placeholder="Write a message… (Enter to send, Shift+Enter for a new line)"
                            dir="auto"
                            aria-label="Message"
                            x-on:keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); $el.form.requestSubmit(); }"
                        ></textarea>
                        <x-filament::button type="submit" icon="heroicon-m-paper-airplane" x-bind:disabled="sending">Send</x-filament::button>
                    </form>
                @endif
            </section>
        </div>
    @endif
</x-filament-panels::page>
