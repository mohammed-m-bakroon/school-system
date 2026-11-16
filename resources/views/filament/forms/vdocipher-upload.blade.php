@php
    $statePath = $getStatePath();
    // The lecture title sits next to this field in the same form.
    $titlePath = \Illuminate\Support\Str::beforeLast($statePath, '.') . '.title';
    $maxBytes = \App\Services\VideoUploadService::MAX_BYTES;
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    {{--
        Resumable upload: the file goes to the school server in small pieces,
        each retried on its own until it arrives. If the page is closed, picking
        the same file again continues where it stopped. The server then sends
        the whole file to VdoCipher in the background.
    --}}
    <div
        x-data="{
            state: $wire.$entangle(@js($statePath)),
            base: @js($field->uploadUrl()),
            upload: @js($field->pendingUpload()),
            phase: 'idle',
            progress: 0,
            fileName: '',
            error: '',
            note: '',
            xhr: null,
            stop: false,
            watching: null,

            init() {
                if (this.upload) {
                    this.phase = this.upload.status;
                    if (this.phase === 'failed') this.error = this.upload.error || 'Sending the video to VdoCipher failed.';
                    if (this.phase === 'sending') this.watch();
                }
            },

            token() {
                const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/);
                return match ? decodeURIComponent(match[1]) : '';
            },

            request(method, url, body = null, onProgress = null) {
                return new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();
                    this.xhr = xhr;
                    xhr.open(method, url);
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.setRequestHeader('X-XSRF-TOKEN', this.token());
                    if (body && ! (body instanceof FormData)) {
                        xhr.setRequestHeader('Content-Type', 'application/json');
                        body = JSON.stringify(body);
                    }
                    // A piece that makes no progress for 2 minutes counts as lost.
                    xhr.timeout = 120000;
                    if (onProgress) xhr.upload.onprogress = (event) => onProgress(event.loaded);
                    xhr.onload = () => {
                        let data = null;
                        try { data = JSON.parse(xhr.responseText); } catch (e) {}
                        if (xhr.status >= 200 && xhr.status < 300) resolve(data?.data);
                        else reject({ status: xhr.status, data });
                    };
                    xhr.onerror = () => reject({ status: 0 });
                    xhr.ontimeout = () => reject({ status: 0 });
                    xhr.onabort = () => reject({ status: -1 });
                    xhr.send(body);
                });
            },

            async wait(seconds) {
                for (let left = seconds; left > 0 && ! this.stop; left--) {
                    if (! navigator.onLine) {
                        this.note = 'You are offline. The upload continues by itself when the connection is back.';
                        left = Math.max(left, 2);
                    } else {
                        this.note = 'Connection problem. Trying again in ' + left + 's…';
                    }
                    await new Promise((resolve) => setTimeout(resolve, 1000));
                }
                this.note = '';
            },

            // Network errors, timeouts, server errors and rate limits are
            // retried with a growing wait (up to a minute), for as long as
            // the page stays open.
            async withRetry(send) {
                for (let attempt = 1; ; attempt++) {
                    if (this.stop) throw { status: -1 };
                    try {
                        return await send();
                    } catch (e) {
                        const temporary = e.status === 0 || e.status === 429 || e.status >= 500;
                        if (! temporary || this.stop) throw e;
                        await this.wait(Math.min(60, 2 ** Math.min(attempt, 6)));
                    }
                }
            },

            async start(file) {
                if (! file) return;
                this.error = '';
                this.note = '';

                if (! file.type.startsWith('video/')) {
                    this.error = 'Please choose a video file.';
                    return;
                }
                if (file.size > @js($maxBytes)) {
                    this.error = 'This file is larger than {{ $maxBytes / 1024 ** 3 }} GB.';
                    return;
                }

                this.stop = false;
                this.phase = 'uploading';
                this.progress = 0;
                this.fileName = file.name;

                try {
                    const title = $wire.get(@js($titlePath)) || file.name.replace(/\.[^.]+$/, '');
                    let up = await this.withRetry(() => this.request('POST', this.base, {
                        file_name: file.name,
                        file_size: file.size,
                        last_modified: file.lastModified,
                        title,
                    }));
                    this.upload = up;

                    if (up.status === 'receiving' && up.received_bytes > 0) {
                        this.note = 'Continuing an earlier upload of this file…';
                    }

                    while (up.status === 'receiving' && up.received_bytes < file.size) {
                        const offset = up.received_bytes;
                        const form = new FormData();
                        form.append('offset', offset);
                        form.append('chunk', file.slice(offset, Math.min(offset + up.chunk_size, file.size)), 'chunk');

                        try {
                            up = await this.withRetry(() => this.request('POST', this.base + '/' + up.id + '/chunks', form,
                                (loaded) => { this.progress = Math.floor(((offset + loaded) / file.size) * 100); }));
                        } catch (e) {
                            // Out of step with the server: continue from its position.
                            if (e.status === 409 && e.data?.data) up = e.data.data;
                            else throw e;
                        }
                        this.progress = Math.floor((up.received_bytes / file.size) * 100);
                    }

                    this.phase = 'finishing';
                    up = await this.withRetry(() => this.request('POST', this.base + '/' + up.id + '/complete'));
                    this.upload = up;
                    this.state = up.video_id;
                    this.phase = up.status;
                    if (up.status === 'sending') this.watch();
                } catch (e) {
                    if (e.status === -1) {
                        this.phase = 'idle';
                        this.note = 'Upload stopped. Pick the same file again to continue where it stopped.';
                    } else {
                        this.phase = 'error';
                        this.error = e.status === 419
                            ? 'Your session expired. Reload the page and pick the same file: the upload continues where it stopped.'
                            : (e.data?.message || 'The upload failed.');
                    }
                } finally {
                    this.xhr = null;
                    this.$refs.file.value = '';
                }
            },

            cancel() {
                this.stop = true;
                this.xhr?.abort();
            },

            // While VdoCipher receives the file in the background.
            watch() {
                clearInterval(this.watching);
                this.watching = setInterval(async () => {
                    try {
                        const up = await this.request('GET', this.base + '/' + this.upload.id);
                        this.upload = up;
                        // The server may have had to create a new video on VdoCipher.
                        if (up.video_id && up.video_id !== this.state) this.state = up.video_id;
                        this.phase = up.status;
                        if (up.status === 'failed') this.error = up.error || 'Sending the video to VdoCipher failed.';
                        if (up.status !== 'sending') clearInterval(this.watching);
                    } catch (e) {}
                }, 15000);
            },

            async retrySend() {
                this.error = '';
                try {
                    const up = await this.request('POST', this.base + '/' + this.upload.id + '/complete');
                    this.upload = up;
                    this.phase = up.status;
                    if (up.status === 'sending') this.watch();
                } catch (e) {
                    this.phase = 'failed';
                    this.error = e.data?.message || 'Could not try again. Check your connection.';
                }
            },
        }"
        x-on:beforeunload.window="if (phase === 'uploading' || phase === 'finishing') { $event.preventDefault(); $event.returnValue = ''; }"
        style="display: grid; gap: 0.75rem;"
    >
        <x-filament::input.wrapper :valid="! $errors->has($statePath)" :disabled="$isDisabled()">
            <x-filament::input
                type="text"
                x-model="state"
                x-bind:disabled="phase === 'uploading' || phase === 'finishing'"
                placeholder="Upload a video below, or paste an existing VdoCipher video ID"
                maxlength="64"
                autocomplete="off"
            />
        </x-filament::input.wrapper>

        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
            <input x-ref="file" type="file" accept="video/*" style="display: none;" x-on:change="start($event.target.files[0])" />

            <x-filament::button
                type="button"
                icon="heroicon-m-arrow-up-tray"
                color="gray"
                x-on:click="$refs.file.click()"
                x-bind:disabled="phase === 'uploading' || phase === 'finishing'"
            >
                <span x-text="phase === 'uploading' ? 'Uploading…' : (state ? 'Replace video' : 'Upload video to VdoCipher')"></span>
            </x-filament::button>

            <x-filament::button type="button" color="gray" outlined x-show="phase === 'uploading'" x-cloak x-on:click="cancel()">
                Stop
            </x-filament::button>

            <span x-show="phase === 'uploading'" x-cloak style="font-size: 0.875rem;" x-text="fileName + ' — ' + progress + '%'"></span>
        </div>

        <div x-show="phase === 'uploading'" x-cloak role="progressbar" x-bind:aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100"
             style="height: 0.5rem; border-radius: 9999px; background: rgb(0 0 0 / 0.1); overflow: hidden;">
            <div x-bind:style="'height: 100%; background: #4f46e5; transition: width .2s; width: ' + progress + '%'"
                 style="height: 100%; width: 0; background: #4f46e5;"></div>
        </div>

        <p x-show="note" x-cloak style="font-size: 0.875rem; color: #b45309;" x-text="note"></p>

        <p x-show="phase === 'uploading'" x-cloak style="font-size: 0.875rem; opacity: 0.7;">
            Keep this page open until it reaches 100%. If the connection drops, the upload waits and continues by itself.
            If you close the page, pick the same file again later to continue where it stopped.
        </p>
        <p x-show="phase === 'finishing'" x-cloak style="font-size: 0.875rem;">Upload finished. Preparing the video on VdoCipher…</p>
        <p x-show="phase === 'sending'" x-cloak style="font-size: 0.875rem; color: #1d4ed8;">
            The video is on the school server and is being sent to VdoCipher in the background.
            You can save the lecture and close this page. Students can watch it a few minutes after this finishes.
        </p>
        <p x-show="phase === 'done'" x-cloak style="font-size: 0.875rem; color: #15803d;">
            Sent to VdoCipher. It can be played once VdoCipher finishes processing it, usually in a few minutes. Save the lecture to keep it.
        </p>

        <div x-show="phase === 'failed'" x-cloak style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
            <p style="font-size: 0.875rem; color: #dc2626; margin: 0;">Sending the video to VdoCipher failed.</p>
            <x-filament::button type="button" size="sm" color="danger" x-on:click="retrySend()">Try again</x-filament::button>
        </div>
        <p x-show="error" x-cloak style="font-size: 0.875rem; color: #dc2626;" x-text="error"></p>

        <p x-show="phase === 'idle' && ! state" style="font-size: 0.8125rem; opacity: 0.7;">
            Tip: export the video at 720p. A one-hour lecture is then about 300–500 MB and uploads much faster.
        </p>
    </div>
</x-dynamic-component>
