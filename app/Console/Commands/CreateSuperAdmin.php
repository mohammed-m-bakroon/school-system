<?php

namespace App\Console\Commands;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Rules\UniqueAccountEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Creates a super admin. The password is always typed at a hidden prompt, so it
 * never ends up in shell history, a deploy script or the repository.
 */
class CreateSuperAdmin extends Command
{
    protected $signature = 'school:create-admin
                            {--name= : Full name}
                            {--email= : Email address used to sign in}';

    protected $description = 'Create a super admin account (password is asked for at a hidden prompt)';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Full name');
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Email address'))));
        $password = (string) $this->secret('Password (8+ characters, upper and lower case letters and a number)');
        $confirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
            [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255', new UniqueAccountEmail()],
                'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        Admin::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => AdminRole::SuperAdmin,
            'is_active' => true,
        ]);

        $this->info("Super admin {$email} created. Sign in at /admin; you will be asked to set up two-factor login.");

        return self::SUCCESS;
    }
}
