<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\VideoUpload;
use App\Services\OffsetMismatch;
use App\Services\VideoUploadService;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/**
 * Resumable lecture video uploads for the admin and teacher panels. The
 * routes are registered inside each panel (see routes()), so the panel's
 * login, two-factor and session checks apply to every request.
 */
class VideoUploadController extends Controller
{
    public function __construct(private VideoUploadService $uploads) {}

    public static function routes(): void
    {
        Route::prefix('video-uploads')->name('video-uploads.')->group(function (): void {
            Route::post('/', [self::class, 'store'])->name('store')->middleware('throttle:video-upload-start');
            Route::get('/{upload}', [self::class, 'show'])->name('show');
            Route::post('/{upload}/chunks', [self::class, 'chunk'])->name('chunk')->middleware('throttle:video-upload-chunks');
            Route::post('/{upload}/complete', [self::class, 'complete'])->name('complete')->middleware('throttle:video-upload-start');
        });
    }

    /** Starts an upload, or tells the browser where an earlier one stopped. */
    public function store(Request $request): JsonResponse
    {
        $user = $this->uploader();

        $data = $request->validate([
            'file_name' => ['required', 'string', 'max:255'],
            'file_size' => ['required', 'integer', 'min:1'],
            'last_modified' => ['required', 'integer', 'min:0'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $upload = $this->uploads->start($user, $data['file_name'], $data['file_size'], $data['last_modified'], (string) ($data['title'] ?? ''));

        return response()->json(['data' => $upload->toStatus()]);
    }

    public function show(VideoUpload $upload): JsonResponse
    {
        $this->uploader();

        return response()->json(['data' => $upload->toStatus()])->header('Cache-Control', 'no-store');
    }

    public function chunk(Request $request, VideoUpload $upload): JsonResponse
    {
        $this->ownedBy($upload);

        $data = $request->validate([
            'offset' => ['required', 'integer', 'min:0'],
            'chunk' => ['required', 'file'],
        ]);

        try {
            $upload = $this->uploads->append($upload, (int) $data['offset'], $request->file('chunk'));
        } catch (OffsetMismatch $mismatch) {
            // The browser is out of step (e.g. a piece that did arrive was
            // reported as failed). It continues from the server's position.
            return response()->json(['message' => $mismatch->getMessage(), 'data' => $mismatch->upload->toStatus()], 409);
        }

        return response()->json(['data' => $upload->toStatus()]);
    }

    public function complete(VideoUpload $upload): JsonResponse
    {
        $this->ownedBy($upload);

        return response()->json(['data' => $this->uploads->complete($upload)->toStatus()]);
    }

    private function uploader(): Model
    {
        $user = Filament::auth()->user();

        abort_unless($user instanceof Model && Gate::forUser($user)->allows('create', Lecture::class), 403, 'You are not allowed to upload lecture videos.');

        return $user;
    }

    private function ownedBy(VideoUpload $upload): void
    {
        $user = $this->uploader();

        abort_unless($upload->uploader_type === $user->getMorphClass() && (int) $upload->uploader_id === (int) $user->getKey(), 404);
    }
}
