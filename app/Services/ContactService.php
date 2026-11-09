<?php

namespace App\Services;

use App\Models\Contact;
use App\Services\Contracts\ContactServiceInterface;
use Illuminate\Support\Str;

class ContactService implements ContactServiceInterface
{
    public function store(array $data): Contact
    {
        return Contact::query()->create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'course_id' => $data['course_id'] ?? null,
            'message' => $data['message'],
        ]);
    }
}
