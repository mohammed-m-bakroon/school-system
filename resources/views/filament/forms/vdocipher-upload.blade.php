@php
    $statePath = $getStatePath();
    // The lecture title sits next to this field in the same form.
    $titlePath = \Illuminate\Support\Str::beforeLast($statePath, '.') . '.title';
    $maxBytes = \App\Filament\Forms\VdoCipherUpload::MAX_MB * 1024 * 1024;
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            state: $wire.$entangle(@js($statePath)),
            uploading: false,
            progress: 0,
            fileName: '',
            error: '',
            done: false,

            async upload(file) {
                if (! file) return;
                this.error = '';
                this.done = false;

                if (! file.type.startsWith('video/')) {
                    this.error = 'Please choose a video file.';
                    return;
                }
                if (file.size > @js($maxBytes)) {
                    this.error = 'This file is larger than {{ \App\Filament\Forms\VdoCipherUpload::MAX_MB / 1024 }} GB.';
                    return;
                }

                this.uploading = true;
                this.progress = 0;
                this.fileName = file.name;

                try {
                    const title = $wire.get(@js($titlePath)) || file.name.replace(/\.[^.]+$/, '');
                    const creds = await $wire.callSchemaComponentMethod(@js($getKey()), 'createUploadCredentials', { title });

                    if (! creds || creds.error) {
                        throw new Error(creds?.error || 'Could not start the upload.');
                    }

                    const form = new FormData();
                    Object.entries(creds.fields).forEach(([name, value]) => form.append(name, value));
                    form.append('file', file);

                    await new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', creds.upload_url);
                        xhr.upload.onprogress = (event) => {
                            if (event.lengthComputable) this.progress = Math.round((event.loaded / event.total) * 100);
                        };
                        xhr.onload = () => (xhr.status >= 200 && xhr.status < 300) ? resolve() : reject(new Error('Upload failed (HTTP ' + xhr.status + ').'));
                        xhr.onerror = () => reject(new Error('Upload failed. Check your connection and try again.'));
                        xhr.send(form);
                    });

                    this.state = creds.video_id;
                    this.done = true;
                } catch (e) {
                    this.error = e.message;
                } finally {
                    this.uploading = false;
                    this.$refs.file.value = '';
                }
            },
        }"
        x-on:beforeunload.window="if (uploading) { $event.preventDefault(); $event.returnValue = ''; }"
        style="display: grid; gap: 0.75rem;"
    >
        <x-filament::input.wrapper :valid="! $errors->has($statePath)" :disabled="$isDisabled()">
            <x-filament::input
                type="text"
                x-model="state"
                x-bind:disabled="uploading"
                placeholder="Upload a video below, or paste an existing VdoCipher video ID"
                maxlength="64"
                autocomplete="off"
            />
        </x-filament::input.wrapper>

        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
            <input x-ref="file" type="file" accept="video/*" style="display: none;" x-on:change="upload($event.target.files[0])" />

            <x-filament::button
                type="button"
                icon="heroicon-m-arrow-up-tray"
                color="gray"
                x-on:click="$refs.file.click()"
                x-bind:disabled="uploading"
            >
                <span x-text="uploading ? 'Uploading…' : (state ? 'Replace video' : 'Upload video to VdoCipher')"></span>
            </x-filament::button>

            <span x-show="uploading" x-cloak style="font-size: 0.875rem;" x-text="fileName + ' — ' + progress + '%'"></span>
        </div>

        <div x-show="uploading" x-cloak role="progressbar" x-bind:aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100"
             style="height: 0.5rem; border-radius: 9999px; background: rgb(0 0 0 / 0.1); overflow: hidden;">
            <div x-bind:style="'height: 100%; background: rgb(var(--primary-600, 79 70 229)); transition: width .2s; width: ' + progress + '%'"
                 style="height: 100%; width: 0; background: #4f46e5;"></div>
        </div>

        <p x-show="done" x-cloak style="font-size: 0.875rem; color: #15803d;">
            Uploaded. VdoCipher is now processing the video; it can be played in a few minutes. Save the lecture to keep it.
        </p>
        <p x-show="error" x-cloak style="font-size: 0.875rem; color: #dc2626;" x-text="error"></p>
        <p x-show="uploading" x-cloak style="font-size: 0.875rem; opacity: 0.7;">Keep this page open until the upload finishes.</p>
    </div>
</x-dynamic-component>
