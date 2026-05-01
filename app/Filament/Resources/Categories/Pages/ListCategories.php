<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;

class ListCategories extends Page
{
    protected static string $resource = CategoryResource::class;

    protected string $view = 'filament.resources.categories.pages.list-categories';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Nouvelle catégorie')
                ->icon('heroicon-o-plus')
                ->url(CategoryResource::getUrl('create')),
        ];
    }
}
