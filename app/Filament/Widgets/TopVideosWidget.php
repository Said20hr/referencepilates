<?php

namespace App\Filament\Widgets;

use App\Models\Video;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class TopVideosWidget extends BaseWidget
{
    protected static ?string $heading = 'Top vidéos';
    protected static ?int    $sort    = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Video::query()
                    ->withCount('users')
                    ->orderByDesc('users_count')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->width(60)
                    ->height(40)
                    ->disk('public')
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),

                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('level')
                    ->label('Niveau')
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'Débutant'      => 'success',
                        'Intermédiaire' => 'warning',
                        'Avancé'        => 'danger',
                        default         => 'gray',
                    }),

                Tables\Columns\TextColumn::make('duration')
                    ->label('Durée'),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Vues')
                    ->sortable()
                    ->numeric()
                    ->alignEnd(),
            ]);
    }
}
