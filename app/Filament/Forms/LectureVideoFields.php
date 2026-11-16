<?php

namespace App\Filament\Forms;

use App\Enums\LectureVideoType;
use App\Models\Lecture;
use App\Services\VdoCipher;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

/**
 * Video fields shared by the admin and teacher lecture forms.
 */
class LectureVideoFields
{
    public static function make(): Section
    {
        return Section::make('Video')
            ->description('Protected videos are encrypted and watermarked with each student\'s name and email. Only enrolled students can play them.')
            ->columnSpanFull()
            ->schema([
                Select::make('video_type')
                    ->label('Video source')
                    ->options(LectureVideoType::options())
                    ->placeholder('No video')
                    ->live(),

                VdoCipherUpload::make('video_id')
                    ->key('vdocipher-video-upload')
                    ->label('VdoCipher video')
                    ->helperText('The file is uploaded in small pieces, so a weak connection only slows it down; the school server then sends it to VdoCipher. You can also paste the ID of a video already in your VdoCipher account.')
                    ->rules(['string', 'max:64', 'regex:/^[A-Za-z0-9]+$/'])
                    ->visible(fn (Get $get): bool => self::is($get, LectureVideoType::VdoCipher))
                    ->required(fn (Get $get): bool => self::is($get, LectureVideoType::VdoCipher))
                    ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                        $vdo = app(VdoCipher::class);

                        if (! $vdo->isConfigured()) {
                            $fail('VdoCipher is not configured. Set VDOCIPHER_API_SECRET in .env.');
                        } elseif (! $vdo->videoExists((string) $value)) {
                            $fail('No VdoCipher video was found with this ID.');
                        }
                    }),

                TextInput::make('video_url')
                    ->label('YouTube or Vimeo link')
                    ->helperText('Anyone with this link can watch and download it. Use it only for free material.')
                    ->url()
                    ->maxLength(500)
                    ->visible(fn (Get $get): bool => self::is($get, LectureVideoType::Url))
                    ->required(fn (Get $get): bool => self::is($get, LectureVideoType::Url))
                    ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                        if (Lecture::embedUrlFor((string) $value) === null) {
                            $fail('Enter a YouTube or Vimeo video link.');
                        }
                    }),
            ]);
    }

    private static function is(Get $get, LectureVideoType $type): bool
    {
        $value = $get('video_type');

        return ($value instanceof LectureVideoType ? $value->value : $value) === $type->value;
    }
}
