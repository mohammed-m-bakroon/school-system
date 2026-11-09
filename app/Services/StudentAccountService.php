<?php

namespace App\Services;

use App\Models\Student;
use App\Rules\UniqueAccountEmail;
use App\Services\Contracts\StudentAccountServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentAccountService implements StudentAccountServiceInterface
{
    public function register(array $data): Student
    {
        Validator::make($data, [
            'email' => [new UniqueAccountEmail()],
        ])->validate();

        return Student::query()->create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'age' => $data['age'] ?? null,
            'gender' => $data['gender'] ?? null,
        ]);
    }

    public function authenticate(string $email, string $password): Student
    {
        $student = Student::query()->where('email', Str::lower($email))->first();

        if (! $student || ! Hash::check($password, $student->password)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        return $student;
    }

    public function update(Student $student, array $data, ?UploadedFile $photo = null): Student
    {
        if (array_key_exists('email', $data)) {
            Validator::make($data, [
                'email' => [new UniqueAccountEmail($student->email)],
            ])->validate();

            $data['email'] = Str::lower($data['email']);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($photo !== null) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $data['photo'] = $photo->store('students', 'public');
        }

        $student->update($data);

        return $student->refresh();
    }
}
