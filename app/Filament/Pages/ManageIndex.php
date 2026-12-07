<?php

namespace App\Filament\Pages;

use App\Settings\IndexSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageIndex extends SettingsPage
{
    // Replaced by in-place editing on the public pages (the public pages never read these settings).
    protected static bool $shouldRegisterNavigation = false;

    protected static string $settings = IndexSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Page : Accueil';

    protected static ?string $title = "Contenu de la page d'accueil";

    protected static string|null|\UnitEnum $navigationGroup = 'Contenu du site';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Hero')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('hero_image')
                            ->label('Image de fond')
                            ->disk('public')
                            ->directory('site-settings/index')
                            ->image()
                            ->columnSpanFull(),
                        TextInput::make('hero_label')->label('Label'),
                        TextInput::make('hero_title_line1')->label('Titre — ligne 1'),
                        TextInput::make('hero_title_highlight')->label('Titre — mot en surbrillance'),
                        Textarea::make('hero_description')->label('Description')->rows(3)->columnSpanFull(),
                    ]),

                Section::make('Avantages')
                    ->columns(2)
                    ->schema([
                        TextInput::make('benefits_label')->label('Label'),
                        TextInput::make('benefits_title')->label('Titre'),
                        Repeater::make('benefits')
                            ->label('Liste des avantages')
                            ->schema([
                                TextInput::make('icon')->label('Icône (ion-icon name)')->required(),
                                TextInput::make('text')->label('Texte')->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['text'] ?? null)
                            ->addActionLabel('Ajouter un avantage'),
                    ]),

                Section::make('Tarifs')
                    ->columns(2)
                    ->schema([
                        TextInput::make('pricing_label')->label('Label'),
                        TextInput::make('pricing_title')->label('Titre'),
                        Textarea::make('pricing_description')->label('Description')->rows(2)->columnSpanFull(),
                    ]),

                Section::make('Témoignages')
                    ->columns(2)
                    ->schema([
                        TextInput::make('testimonials_label')->label('Label'),
                        TextInput::make('testimonials_title')->label('Titre'),
                        Repeater::make('testimonials')
                            ->label('Liste des témoignages')
                            ->schema([
                                FileUpload::make('photo')
                                    ->label('Photo')
                                    ->disk('public')
                                    ->directory('site-settings/testimonials')
                                    ->image()
                                    ->columnSpanFull(),
                                TextInput::make('name')->label('Nom')->required(),
                                Textarea::make('text')->label('Témoignage')->rows(2)->required(),
                            ])
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                            ->addActionLabel('Ajouter un témoignage'),
                    ]),

                Section::make('CTA finale')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('cta_image')
                            ->label('Image de fond')
                            ->disk('public')
                            ->directory('site-settings/index')
                            ->image()
                            ->columnSpanFull(),
                        TextInput::make('cta_title_line1')->label('Titre — ligne 1'),
                        TextInput::make('cta_title_line2')->label('Titre — ligne 2'),
                        Textarea::make('cta_description')->label('Description')->rows(2)->columnSpanFull(),
                        TextInput::make('cta_button_label')->label('Texte du bouton'),
                    ]),

            ]);
    }
}
