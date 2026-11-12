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

        // Hash a dummy value when the email is unknown so both cases take the
        // same time and response time does not reveal which emails exist.
        $valid = Hash::check($password, $student?->password ?? self::dummyHash());

        if (! $student || ! $valid) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        return $student;
    }

    public function update(Student $student, array $data, ?UploadedFile $photo = null): Student
    {
        $emailChanged = false;

        if (array_key_exists('email', $data)) {
            Validator::make($data, [
                'email' => [new UniqueAccountEmail($student->email)],
            ])->validate();

            $data['email'] = Str::lower($data['email']);
            $emailChanged = $data['email'] !== $student->email;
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

        $student->fill($data);

        // A new address has to be proven again before it counts as verified.
        if ($emailChanged) {
            $student->forceFill(['email_verified_at' => null]);
        }

        $student->save();

        if ($emailChanged) {
            $student->sendEmailVerificationNotification();
        }

        return $student->refresh();
    }

    /**
     * A fixed bcrypt hash (cost 12, same as real passwords) of a random value
     * nobody knows. It is precomputed, because hashing it on the fly would
     * itself make unknown emails slower.
     */
    private static function dummyHash(): string
    {
        return '$2y$12$VG7OAU2gbG6htNt8AFtTsOZpBV8pkcAj53/yq.5ZkmWomAgzfVxJm';
    }
}
