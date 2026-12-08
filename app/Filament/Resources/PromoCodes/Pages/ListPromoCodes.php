<?php

namespace App\Filament\Resources\PromoCodes\Pages;

use App\Filament\Resources\PromoCodes\PromoCodeResource;
use Filament\Resources\Pages\ListRecords;

class ListPromoCodes extends ListRecords
{
    protected static string $resource = PromoCodeResource::class;

    protected ?string $subheading = 'Un code promo baisse le prix mensuel pendant quelques mois, puis le prix normal revient. Pour offrir des mois gratuits, utilisez « Offrir l\'accès » sur la fiche du membre.';
}
