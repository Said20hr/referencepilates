<?php

namespace App\Filament\Resources\SeoPages;

use App\Filament\Resources\SeoPages\Pages\ListSeoPages;
use App\Models\SEO;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Google title and description of each public page. */
class SeoPageResource extends Resource
{
    protected static ?string $model = SEO::class;

    protected static ?string $slug = 'seo';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?string $navigationLabel = 'Référencement (SEO)';

    protected static ?string $modelLabel = 'page';

    protected static ?string $pluralModelLabel = 'référencement des pages';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('route_url')->label('Adresse de la page')->required()->maxLength(255)
                ->helperText('Ex. : / pour l\'accueil, videos, qui-sommes-nous, contactez-nous'),
            TextInput::make('title')->label('Nom de l\'onglet')->required()->maxLength(255),
            TextInput::make('seo_title')->label('Titre dans Google')->required()->maxLength(70)
                ->helperText('60 à 70 caractères maximum.'),
            Textarea::make('meta_description')->label('Description dans Google')->rows(3)->maxLength(170)
                ->helperText('Environ 150 caractères : ce texte apparaît sous le titre dans les résultats.'),
            TextInput::make('meta_keywords')->label('Mots-clés')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('route_url')->label('Page')->formatStateUsing(fn ($state) => $state === '/' ? 'Accueil (/)' : '/'.ltrim($state, '/'))->weight('semibold'),
                TextColumn::make('seo_title')->label('Titre dans Google')->wrap(),
                TextColumn::make('meta_description')->label('Description')->limit(80)->wrap()->placeholder('— vide —'),
            ])
            ->headerActions([CreateAction::make()->label('Ajouter une page')->slideOver()])
            ->recordActions([EditAction::make()->slideOver()]);
    }

    public static function getPages(): array
    {
        return ['index' => ListSeoPages::route('/')];
    }
}
