<?php

namespace App\Http\Requests\Student;

use App\Enums\Gender;
use App\Rules\UniqueAccountEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('student') !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'email' => ['sometimes', 'required', 'email', 'max:255', new UniqueAccountEmail($this->user('student')?->email)],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
            // Whoever holds the session must also know the password before they
            // can take the account over by changing its email or password.
            'current_password' => [
                Rule::requiredIf(fn (): bool => $this->changesCredentials()),
                'nullable',
                'string',
                'current_password:student',
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'between:5,100'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => __('Enter your current password to change your email or password.'),
            'current_password.current_password' => __('Your current password is incorrect.'),
        ];
    }

    private function changesCredentials(): bool
    {
        if ($this->filled('password')) {
            return true;
        }

        $email = $this->input('email');

        return is_string($email)
            && Str::lower(trim($email)) !== Str::lower((string) $this->user('student')?->email);
    }
}
