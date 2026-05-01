<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            // ── Always show root categories first, then sorted by order ──
            ->query(
                Category::query()
                    ->with(['parent', 'children'])
                    ->orderByRaw('COALESCE(parent_id, id)')
                    ->orderBy('parent_id')
                    ->orderBy('order')
            )

            ->columns([

                // ── Tree name with depth indentation ──────────────────
                TextColumn::make('name')
                    ->label('Catégorie')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(function ($state, Category $record): string {
                        $depth = max(0, $record->depth); // guard: never negative

                        if ($depth === 0) {
                            return $state;
                        }

                        // e.g. depth=1 → "└─ Name"
                        //      depth=2 → "　└─ Name"
                        //      depth=3 → "　　└─ Name"
                        $indent = str_repeat('　', $depth - 1); // em-spaces before the connector

                        return $indent . '└─ ' . $state;
                    })
                    ->html()
                    ->grow(),

                // ── Parent label ──────────────────────────────────────
                TextColumn::make('parent.name')
                    ->label('Parent')
                    ->placeholder('— Racine —')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                // ── Children count ────────────────────────────────────
                TextColumn::make('children_count')
                    ->label('Sous-catégories')
                    ->counts('children')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'teal' : 'gray')
                    ->sortable(),

                // ── Order ────────────────────────────────────────────
                TextColumn::make('order')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                // ── Videos count ─────────────────────────────────────
                TextColumn::make('videos_count')
                    ->label('Vidéos')
                    ->counts('videos')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'teal' : 'gray')
                    ->sortable(),

                // ── Flags ────────────────────────────────────────────
                IconColumn::make('hidden')
                    ->label('Masquée')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye-slash')
                    ->falseIcon('heroicon-o-eye')
                    ->trueColor('warning')
                    ->falseColor('success')
                    ->alignCenter(),

                IconColumn::make('closed')
                    ->label('Fermée')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-lock-open')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->alignCenter(),

                // ── Timestamps ───────────────────────────────────────
                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                // Filter by depth level
                SelectFilter::make('parent_id')
                    ->label('Niveau')
                    ->options([
                        'root' => 'Racine uniquement',
                    ])
                    ->query(fn ($query, $data) =>
                    $data['value'] === 'root'
                        ? $query->whereNull('parent_id')
                        : $query
                    ),

                // Filter by parent category
                SelectFilter::make('parent')
                    ->label('Catégorie parente')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('hidden')
                    ->label('Visibilité')
                    ->trueLabel('Masquées')
                    ->falseLabel('Visibles'),

                TernaryFilter::make('closed')
                    ->label('Statut')
                    ->trueLabel('Fermées')
                    ->falseLabel('Ouvertes'),
            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->defaultSort('order')
            ->striped();
    }
}
