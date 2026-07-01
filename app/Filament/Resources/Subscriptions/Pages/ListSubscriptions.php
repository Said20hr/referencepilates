<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptions extends ListRecords
{
    protected static string $resource = SubscriptionResource::class;

    protected static ?string $title = 'Abonnements';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Créer un abonnement manuel'),
        ];
    }
}
