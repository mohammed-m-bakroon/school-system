<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

/**
 * Password reset email for students. The link points at the React student
 * site (/reset-password) instead of a Laravel named route.
 *
 * The link is built from APP_URL, never from the request's Host header, so a
 * forged Host cannot make the email send the token to another site.
 */
class StudentResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable): string
    {
        return rtrim((string) config('app.url'), '/').'/reset-password?'.http_build_query([
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
    }
}
