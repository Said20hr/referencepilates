<?php

namespace App\Filament\Pages;

use App\Settings\AboutSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageAbout extends SettingsPage
{
    // Replaced by in-place editing on the public pages (the public pages never read these settings).
    protected static bool $shouldRegisterNavigation = false;

    protected static string $settings = AboutSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Page : À propos';

    protected static ?string $title = 'Contenu de la page "À propos"';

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
                            ->directory('site-settings/about')
                            ->image()
                            ->columnSpanFull(),
                        TextInput::make('hero_label')->label('Label'),
                        TextInput::make('hero_title_line1')->label('Titre — ligne 1'),
                        TextInput::make('hero_title_highlight')->label('Titre — mot en surbrillance'),
                        Textarea::make('hero_description')->label('Description')->rows(3)->columnSpanFull(),
                    ]),

                Section::make('Section — Notre approche')
                    ->columns(2)
                    ->schema([
                        TextInput::make('approach_label')->label('Label'),
                        TextInput::make('approach_title')->label('Titre'),
                        Textarea::make('approach_paragraph_1')->label('Paragraphe 1')->rows(3)->columnSpanFull(),
                        Textarea::make('approach_paragraph_2')->label('Paragraphe 2')->rows(2)->columnSpanFull(),
                        FileUpload::make('approach_image')
                            ->label('Image')
                            ->disk('public')
                            ->directory('site-settings/about')
                            ->image()
                            ->columnSpanFull(),
                    ]),

                Section::make('Section — Notre histoire')
                    ->columns(2)
                    ->schema([
                        TextInput::make('history_label')->label('Label'),
                        TextInput::make('history_title')->label('Titre'),
                        Textarea::make('history_paragraph_1')->label('Paragraphe 1')->rows(3)->columnSpanFull(),
                        Textarea::make('history_paragraph_2')->label('Paragraphe 2')->rows(3)->columnSpanFull(),
                        FileUpload::make('history_full_image')
                            ->label('Image pleine largeur')
                            ->disk('public')
                            ->directory('site-settings/about')
                            ->image()
                            ->columnSpanFull(),
                    ]),

                Section::make('Section — Cyrille')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cyrille_label')->label('Label'),
                        TextInput::make('cyrille_title')->label('Titre'),
                        Textarea::make('cyrille_paragraph_1')->label('Paragraphe 1')->rows(3)->columnSpanFull(),
                        Textarea::make('cyrille_paragraph_2')->label('Paragraphe 2')->rows(2)->columnSpanFull(),
                        FileUpload::make('cyrille_photo')
                            ->label('Photo')
                            ->disk('public')
                            ->directory('site-settings/about/coaches')
                            ->image()
                            ->columnSpanFull(),
                        TextInput::make('cyrille_badge_1')->label('Badge 1'),
                        TextInput::make('cyrille_badge_2')->label('Badge 2'),
                        TextInput::make('cyrille_badge_3')->label('Badge 3'),
                    ]),

                Section::make('Section — Saïda')
                    ->columns(2)
                    ->schema([
                        TextInput::make('saida_label')->label('Label'),
                        TextInput::make('saida_title')->label('Titre'),
                        Textarea::make('saida_paragraph_1')->label('Paragraphe 1')->rows(3)->columnSpanFull(),
                        Textarea::make('saida_paragraph_2')->label('Paragraphe 2')->rows(2)->columnSpanFull(),
                        FileUpload::make('saida_photo')
                            ->label('Photo')
                            ->disk('public')
                            ->directory('site-settings/about/coaches')
                            ->image()
                            ->columnSpanFull(),
                        TextInput::make('saida_badge_1')->label('Badge 1'),
                        TextInput::make('saida_badge_2')->label('Badge 2'),
                        TextInput::make('saida_badge_3')->label('Badge 3'),
                    ]),

                Section::make('Section — Pourquoi nous')
                    ->columns(2)
                    ->schema([
                        TextInput::make('why_label')->label('Label'),
                        TextInput::make('why_title')->label('Titre'),
                        Textarea::make('why_description')->label('Description')->rows(2)->columnSpanFull(),

                        TextInput::make('why_item_1_title')->label('Item 1 — Titre'),
                        Textarea::make('why_item_1_desc')->label('Item 1 — Description')->rows(2),

                        TextInput::make('why_item_2_title')->label('Item 2 — Titre'),
                        Textarea::make('why_item_2_desc')->label('Item 2 — Description')->rows(2),

                        TextInput::make('why_item_3_title')->label('Item 3 — Titre'),
                        Textarea::make('why_item_3_desc')->label('Item 3 — Description')->rows(2),
                    ]),

                Section::make('CTA finale')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('cta_image')
                            ->label('Image de fond')
                            ->disk('public')
                            ->directory('site-settings/about')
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
