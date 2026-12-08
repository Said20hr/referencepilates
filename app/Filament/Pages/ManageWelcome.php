<?php

namespace App\Filament\Pages;

use App\Settings\WelcomeSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** The video shown to new members at their first login. No video = no pop-up. */
class ManageWelcome extends SettingsPage
{
    protected static string $settings = WelcomeSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Vidéo de bienvenue';

    protected static ?string $title = 'Vidéo de bienvenue';

    protected static ?string $slug = 'video-bienvenue';

    protected static string|null|\UnitEnum $navigationGroup = 'Paramètres';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pop-up de bienvenue')
                ->description('Une fenêtre s’ouvre une seule fois, à la première connexion d’un nouveau membre, avec la vidéo ci-dessous. Sans vidéo, la fenêtre ne s’affiche pas.')
                ->schema([
                    Toggle::make('enabled')->label('Afficher la pop-up de bienvenue'),
                    FileUpload::make('video')
                        ->label('Vidéo')
                        ->disk('public')
                        ->directory('welcome')
                        ->preserveFilenames()
                        ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                        ->maxSize(512000)
                        ->helperText('MP4 conseillé. Retirez la vidéo (croix) puis enregistrez pour ne plus afficher la pop-up.'),
                    TextInput::make('title')->label('Titre')->maxLength(120)->placeholder('Bienvenue chez Référence Pilates'),
                    Textarea::make('message')->label('Message sous la vidéo')->rows(3)->maxLength(600),
                    Toggle::make('show_to_existing')
                        ->label('La montrer aussi, une fois, aux membres déjà inscrits')
                        ->helperText('Désactivé : seuls les membres inscrits après la mise en place la voient.'),
                ]),
        ]);
    }
}
