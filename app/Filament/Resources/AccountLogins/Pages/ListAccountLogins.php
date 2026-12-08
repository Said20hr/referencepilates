<?php

namespace App\Filament\Resources\AccountLogins\Pages;

use App\Filament\Resources\AccountLogins\AccountLoginResource;
use Filament\Resources\Pages\ListRecords;

class ListAccountLogins extends ListRecords
{
    protected static string $resource = AccountLoginResource::class;

    protected ?string $subheading = "Un membre ne peut être connecté que sur un appareil à la fois. Si un compte change d'appareil 3 fois en 7 jours depuis des réseaux différents, les administrateurs reçoivent une alerte.";
}
