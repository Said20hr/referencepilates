<?php

namespace App\Filament\Pages;

use App\Settings\FooterSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageFooter extends SettingsPage
{
    // Replaced by in-place editing on the public pages (the public pages never read these settings).
    protected static bool $shouldRegisterNavigation = false;

    protected static string $settings = FooterSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static ?string $navigationLabel = 'Pied de page';

    protected static ?string $title = 'Pied de page (Footer)';

    protected static string|null|\UnitEnum $navigationGroup = 'Contenu du site';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pied de page')
                    ->description('Affiché en bas de toutes les pages du site.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->disk('public')
                            ->directory('site-settings/footer')
                            ->image()
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('address')
                            ->label('Adresse'),

                        TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel(),

                        TextInput::make('email')
                            ->label('E-mail')
                            ->email(),

                        TextInput::make('copyright_text')
                            ->label('Texte de copyright'),

                        TextInput::make('facebook_url')
                            ->label('Lien Facebook')
                            ->url(),

                        TextInput::make('instagram_url')
                            ->label('Lien Instagram')
                            ->url(),
                    ]),
            ]);
    }
}
