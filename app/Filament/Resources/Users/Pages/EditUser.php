<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Concerns\HandlesStripe;
use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    use HandlesStripe;

    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['name'] = trim(($data['firstName'] ?? '').' '.($data['lastName'] ?? ''));

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->modalDescription('Le compte et son accès sont supprimés définitivement. Son abonnement Stripe est annulé tout de suite.')
                ->using(fn ($record): bool => self::tryStripe(fn () => $record->delete(), 'Le compte n\'est pas supprimé'))
                ->failureNotification(null),
        ];
    }
}
