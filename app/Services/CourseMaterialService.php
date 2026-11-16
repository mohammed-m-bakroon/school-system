<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\CourseMaterial;
use Illuminate\Support\Str;

class CourseMaterialService
{
    public function __construct(private AnnouncementService $announcements) {}

    /**
     * Posts "New file: …" to the course news and emails the enrolled
     * students. Returns how many students are emailed.
     */
    public function announce(CourseMaterial $material): int
    {
        $where = $material->lecture
            ? "It is in the files of the lecture \"{$material->lecture->title}\"."
            : 'It is in the course files.';

        $announcement = Announcement::query()->create([
            'course_id' => $material->course_id,
            'title' => Str::limit('New file: '.$material->title, 160, ''),
            'body' => trim(($material->description ? $material->description."\n\n" : '').$where.' Open the course page to download it.'),
            'author_type' => $material->author_type,
            'author_id' => $material->author_id,
            'author_name' => $material->author_name,
        ]);

        return $this->announcements->email($announcement);
    }
}
