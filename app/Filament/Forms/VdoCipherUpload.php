<?php

namespace App\Filament\Forms;

use App\Exceptions\SchoolException;
use App\Models\Lecture;
use App\Services\VdoCipher;
use Filament\Facades\Filament;
use Filament\Forms\Components\Field;
use Filament\Support\Components\Attributes\ExposedLivewireMethod;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Renderless;

/**
 * The lecture form's "VdoCipher video ID" field, with an upload button.
 *
 * Picking a file asks the server (through Livewire, so the panel's login and
 * two-factor checks apply) for a single-use upload form, then the browser
 * sends the file straight to VdoCipher and fills in the new video ID.
 */
class VdoCipherUpload extends Field
{
    protected string $view = 'filament.forms.vdocipher-upload';

    /** Largest file the upload button accepts, in megabytes. */
    public const MAX_MB = 4096;

    /**
     * @return array{video_id?: string, upload_url?: string, fields?: array<string, string>, error?: string}
     */
    #[ExposedLivewireMethod]
    #[Renderless]
    public function createUploadCredentials(string $title = ''): array
    {
        $user = Filament::auth()->user();

        if (! $user || ! Gate::forUser($user)->allows('create', Lecture::class)) {
            return ['error' => 'You are not allowed to upload lecture videos.'];
        }

        // Each call creates a video entry on VdoCipher, so keep it to a human pace.
        $limiterKey = 'vdocipher-upload:'.$user::class.':'.$user->getAuthIdentifier();

        if (RateLimiter::tooManyAttempts($limiterKey, 10)) {
            return ['error' => 'Too many uploads started. Please wait a minute and try again.'];
        }

        RateLimiter::hit($limiterKey, 60);

        $title = Str::limit(trim(strip_tags($title)), 150, '') ?: 'Lecture video '.now()->format('Y-m-d H:i');

        try {
            return app(VdoCipher::class)->createUpload($title);
        } catch (SchoolException $exception) {
            return ['error' => $exception->getMessage()];
        }
    }
}
