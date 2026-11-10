<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

/**
 * Password reset email for students. The link points at the React student
 * site (/reset-password) instead of a Laravel named route.
 */
class StudentResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable): string
    {
        return url('/reset-password').'?'.http_build_query([
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
    }
}
