<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Resources\Pages\ListRecords;

class ListFaqs extends ListRecords
{
    protected static string $resource = FaqResource::class;

    protected ?string $subheading = 'Questions de la page FAQ de l\'espace membre et de la page d\'accueil. Glissez les lignes pour changer l\'ordre.';
}
