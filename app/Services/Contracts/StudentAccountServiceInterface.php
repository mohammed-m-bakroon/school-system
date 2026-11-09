<?php

namespace App\Services\Contracts;

use App\Models\Student;
use Illuminate\Http\UploadedFile;

interface StudentAccountServiceInterface
{
    public function register(array $data): Student;

    public function authenticate(string $email, string $password): Student;

    public function update(Student $student, array $data, ?UploadedFile $photo = null): Student;
}
