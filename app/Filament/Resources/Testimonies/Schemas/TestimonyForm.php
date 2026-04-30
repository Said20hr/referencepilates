<?php

namespace App\Filament\Resources\Testimonies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestimonyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('firstName')
                    ->required(),
                TextInput::make('lastName')
                    ->required(),
                TextInput::make('testimony_photo_url')
                    ->url(),
                TextInput::make('job'),
                TextInput::make('rating')
                    ->numeric(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
