<?php

namespace App\Filament\Resources\MemberMessages\Pages;

use App\Filament\Resources\MemberMessages\MemberMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListMemberMessages extends ListRecords
{
    protected static string $resource = MemberMessageResource::class;

    protected ?string $subheading = "Questions que l'assistant n'a pas su résoudre. Votre réponse est envoyée au membre par email et apparaît dans son espace.";
}
