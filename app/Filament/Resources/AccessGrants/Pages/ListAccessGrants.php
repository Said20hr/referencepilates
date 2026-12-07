<?php

namespace App\Filament\Resources\AccessGrants\Pages;

use App\Filament\Resources\AccessGrants\AccessGrantResource;
use Filament\Resources\Pages\ListRecords;

class ListAccessGrants extends ListRecords
{
    protected static string $resource = AccessGrantResource::class;

    protected ?string $subheading = "Les accès offerts se donnent depuis la fiche d'un membre (Utilisateurs → Offrir l'accès). Ils s'arrêtent seuls à la date de fin.";
}
