<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('role_id')
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('firstName'),
                TextInput::make('lastName'),
                TextInput::make('username'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('avatar')
                    ->default('users/default.png'),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                TextInput::make('social_id'),
                TextInput::make('social_type'),
                Textarea::make('two_factor_secret')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at'),
                TextInput::make('gender'),
                Textarea::make('about')
                    ->columnSpanFull(),
                DatePicker::make('birth_date'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('location'),
                TextInput::make('facebook'),
                TextInput::make('instagram'),
                Toggle::make('status')
                    ->required(),
                Textarea::make('settings')
                    ->columnSpanFull(),
                TextInput::make('stripe_id'),
                TextInput::make('pm_type'),
                TextInput::make('pm_last_four'),
                DateTimePicker::make('trial_ends_at'),
                TextInput::make('trial_used')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('health'),
                TextInput::make('braintree_id'),
                TextInput::make('paypal_email')
                    ->email(),
                TextInput::make('vip')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
