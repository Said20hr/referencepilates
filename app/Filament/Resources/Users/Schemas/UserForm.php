<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

/** Client form: only the details the team uses, in French. Payment and social fields are managed elsewhere. */
class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité')
                    ->columns(2)
                    ->schema([
                        TextInput::make('firstName')->label('Prénom')->required()->maxLength(255),
                        TextInput::make('lastName')->label('Nom')->required()->maxLength(255),
                        TextInput::make('email')->label('Adresse email')->email()->required()->unique(ignoreRecord: true)->maxLength(255),
                        TextInput::make('username')->label("Nom d'utilisateur")->maxLength(255),
                        TextInput::make('phone')->label('Téléphone')->tel()->maxLength(50),
                        TextInput::make('location')->label('Ville')->maxLength(255),
                    ]),

                Section::make('Compte')
                    ->columns(2)
                    ->schema([
                        Select::make('role_id')
                            ->label('Rôle')
                            ->options([2 => 'Membre', 1 => 'Administrateur'])
                            ->default(2)
                            ->required()
                            ->native(false),
                        DateTimePicker::make('email_verified_at')
                            ->label('Email vérifié le')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i'),
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->revealable()
                            ->autocomplete('new-password')
                            ->minLength(8)
                            ->required(fn (string $operation) => $operation === 'create')
                            ->helperText(fn (string $operation) => $operation === 'edit' ? 'Laissez vide pour garder le mot de passe actuel.' : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
                        Toggle::make('health')
                            ->label('A déclaré être apte à la pratique')
                            ->inline(false),
                    ]),

                Section::make('Essai gratuit')
                    ->description("Pour donner l'accès sans carte bancaire, utilisez « Offrir l'accès » (liste des clients ou fiche du client).")
                    ->collapsed()
                    ->schema([
                        Toggle::make('trial_used')->label('Essai gratuit déjà utilisé')->inline(false),
                    ]),
            ]);
    }
}
