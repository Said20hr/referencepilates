<?php

namespace App\Filament\Resources\MemberMessages\Pages;

use App\Filament\Resources\MemberMessages\MemberMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListMemberMessages extends ListRecords
{
    protected static string $resource = MemberMessageResource::class;

    protected ?string $subheading = "Messages des membres (assistance) et des visiteurs (formulaire de contact). Cliquez sur un message pour voir tous les détails et répondre : la réponse part par email, avec le message d'origine.";
}
