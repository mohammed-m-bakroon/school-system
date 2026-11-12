<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends one email straight away (not queued) to check the mail settings in
 * .env, and prints the exact error if Gmail refuses it.
 */
class SendTestEmail extends Command
{
    protected $signature = 'school:test-email {to : Address to send the test email to}';

    protected $description = 'Send a test email to check the MAIL_* settings';

    public function handle(): int
    {
        $to = (string) $this->argument('to');

        $this->line('Mailer: '.config('mail.default').' via '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'));

        try {
            Mail::raw('This is a test email from '.config('app.name').'. Your email settings work.', function (Message $message) use ($to) {
                $message->to($to)->subject(config('app.name').': test email');
            });
        } catch (Throwable $e) {
            $this->error('Sending failed: '.$e->getMessage());
            $this->line('For Gmail, check MAIL_USERNAME and that MAIL_PASSWORD is a 16-character app password (not your normal password).');

            return self::FAILURE;
        }

        $this->info("Sent. Check the inbox (and spam folder) of {$to}.");

        return self::SUCCESS;
    }
}
