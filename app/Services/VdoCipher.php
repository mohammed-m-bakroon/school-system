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
