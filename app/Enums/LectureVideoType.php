<?php

namespace App\Enums;

enum LectureVideoType: string
{
    /** Uploaded to VdoCipher: DRM-encrypted, watermarked per student. */
    case VdoCipher = 'vdocipher';

    /** A YouTube or Vimeo link. Not protected; use only for free material. */
    case Url = 'url';

    public function label(): string
    {
        return match ($this) {
            self::VdoCipher => 'Protected video (VdoCipher)',
            self::Url => 'YouTube / Vimeo link (not protected)',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type) => [$type->value => $type->label()])->all();
    }
}
