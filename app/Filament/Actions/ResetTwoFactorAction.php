<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

/**
 * Lets a super admin clear someone's two-factor login (e.g. a lost phone).
 * The person sets it up again on their next sign-in (admins) or from their
 * profile page (teachers). Who may use it is decided by the model's policy
 * (`resetTwoFactor` ability).
 */
class ResetTwoFactorAction
{
    public static function make(): Action
    {
        return Action::make('resetTwoFactor')
            ->label('Reset two-factor')
            ->icon(Heroicon::OutlinedShieldExclamation)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Reset two-factor login?')
            ->modalDescription('This removes their authenticator app and recovery codes. They will need to set up two-factor login again.')
            ->authorize('resetTwoFactor')
            ->visible(fn (Model $record): bool => $record->hasTwoFactorEnabled())
            ->action(function (Model $record): void {
                $record->resetTwoFactor();

                Notification::make()
                    ->title('Two-factor login has been reset.')
                    ->success()
                    ->send();
            });
    }
}
