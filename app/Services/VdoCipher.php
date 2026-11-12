<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Student;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Talks to the VdoCipher API. The API secret stays on the server: the browser
 * only ever receives a short-lived OTP that plays one video for one student.
 */
class VdoCipher
{
    private const BASE_URL = 'https://dev.vdocipher.com/api';

    public function isConfigured(): bool
    {
        return filled(config('services.vdocipher.secret'));
    }

    /**
     * One-time playback credentials, watermarked with the student's identity
     * so a leaked recording shows who recorded it.
     *
     * @return array{otp: string, playback_info: string}
     */
    public function playbackFor(string $videoId, Student $student): array
    {
        $watermark = sprintf('%s · %s · #%d', $student->name, $student->email, $student->id);

        $response = $this->client()->post('/videos/'.rawurlencode($videoId).'/otp', array_filter([
            'ttl' => (int) config('services.vdocipher.otp_ttl', 300),
            // Moving text over the video; VdoCipher expects it as a JSON string.
            'annotate' => json_encode([[
                'type' => 'rtext',
                'text' => $watermark,
                'alpha' => '0.60',
                'color' => '0xFFFFFF',
                'size' => '15',
                'interval' => '5000',
            ]]),
            // Only play when embedded on this site.
            'whitelisthref' => parse_url((string) config('app.url'), PHP_URL_HOST) ?: null,
        ]));

        if (! $response->successful() || ! $response->json('otp')) {
            report(new \RuntimeException('VdoCipher OTP request failed: HTTP '.$response->status()));

            throw new SchoolException('This video cannot be played right now. Please try again later.', 503);
        }

        return [
            'otp' => (string) $response->json('otp'),
            'playback_info' => (string) $response->json('playbackInfo'),
        ];
    }

    /**
     * Creates an empty video on VdoCipher and returns a signed, single-use
     * upload form. The browser posts the file straight to VdoCipher's storage,
     * so large videos never pass through this server and the API secret never
     * reaches the browser.
     *
     * @return array{video_id: string, upload_url: string, fields: array<string, string>}
     */
    public function createUpload(string $title): array
    {
        $response = $this->client()->put('/videos?'.http_build_query(['title' => $title]));
        $payload = $response->json('clientPayload');

        if (! $response->successful() || ! is_array($payload) || ! $response->json('videoId')) {
            report(new \RuntimeException('VdoCipher upload request failed: HTTP '.$response->status().' '.$response->json('message')));

            $reason = $response->json('message');

            throw new SchoolException(
                'VdoCipher did not accept the upload'.(is_string($reason) && $reason !== '' ? ': '.$reason : '.'),
                $response->status() === 403 ? 403 : 503,
            );
        }

        return [
            'video_id' => (string) $response->json('videoId'),
            'upload_url' => (string) $payload['uploadLink'],
            // Order matters for S3: these fields first, the file last.
            'fields' => [
                'policy' => (string) $payload['policy'],
                'key' => (string) $payload['key'],
                'x-amz-signature' => (string) $payload['x-amz-signature'],
                'x-amz-algorithm' => (string) $payload['x-amz-algorithm'],
                'x-amz-date' => (string) $payload['x-amz-date'],
                'x-amz-credential' => (string) $payload['x-amz-credential'],
                'success_action_status' => '201',
                'success_action_redirect' => '',
            ],
        ];
    }

    /** True when VdoCipher deleted the video, or it was already gone. */
    public function deleteVideo(string $videoId): bool
    {
        $response = $this->client()->delete('/videos?'.http_build_query(['videos' => $videoId]));

        if ($response->successful() || $response->status() === 404) {
            return true;
        }

        report(new \RuntimeException('VdoCipher delete failed: HTTP '.$response->status().' '.$response->json('message')));

        return false;
    }

    /** Used when a teacher saves a lecture, to catch a mistyped video ID. */
    public function videoExists(string $videoId): bool
    {
        return $this->client()->get('/videos/'.rawurlencode($videoId))->successful();
    }

    private function client(): PendingRequest
    {
        if (! $this->isConfigured()) {
            throw new SchoolException('Video playback is not configured.', 503);
        }

        return Http::baseUrl(self::BASE_URL)
            ->withHeaders(['Authorization' => 'Apisecret '.config('services.vdocipher.secret')])
            ->acceptJson()
            ->asJson()
            ->timeout(10);
    }
}
