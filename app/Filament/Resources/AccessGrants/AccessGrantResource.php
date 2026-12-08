<?php

namespace App\Filament\Resources\AccessGrants;

use App\Filament\Resources\AccessGrants\Pages\ListAccessGrants;
use App\Models\AccessGrant;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AccessGrantResource extends Resource
{
    protected static ?string $model = AccessGrant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Gestion des abonnements';

    protected static ?string $navigationLabel = 'Accès offerts';

    protected static ?string $modelLabel = 'accès offert';

    protected static ?string $pluralModelLabel = 'accès offerts';

    public static function getNavigationBadge(): ?string
    {
        $count = AccessGrant::active()->count();

        return $count ? (string) $count : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'grantedBy']))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Membre')
                    ->description(fn (AccessGrant $r) => $r->user?->email)
                    ->searchable(['name', 'email'])
                    ->weight('semibold'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->state(fn (AccessGrant $r) => match (true) {
                        $r->revoked_at !== null => 'Retiré',
                        $r->isActive()          => 'Actif',
                        default                 => 'Terminé',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Actif'  => 'success',
                        'Retiré' => 'danger',
                        default  => 'gray',
                    }),
                TextColumn::make('starts_at')->label('Début')->date('d/m/Y')->sortable(),
                TextColumn::make('ends_at')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->placeholder('Sans fin')
                    ->description(fn (AccessGrant $r) => $r->isActive() && $r->ends_at
                        ? 'dans '.now()->diffInDays($r->ends_at, true).' j'
                        : null)
                    ->sortable(),
                TextColumn::make('last_reminder')
                    ->label('Dernier rappel')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        '7d'    => 'J-7',
                        '1d'    => 'J-1',
                        'ended' => 'Fin',
                        default => '—',
                    })
                    ->toggleable(),
                TextColumn::make('reason')->label('Raison')->placeholder('—')->limit(40)->toggleable(),
                TextColumn::make('grantedBy.name')->label('Offert par')->placeholder('—')->toggleable(),
            ])
            ->defaultSort('starts_at', 'desc')
            ->filters([
                SelectFilter::make('state')
                    ->label('Statut')
                    ->default('active')
                    ->options(['active' => 'Actifs', 'ending' => 'Se terminent sous 7 jours', 'ended' => 'Terminés ou retirés'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'active' => $query->active(),
                        'ending' => $query->active()->whereNotNull('ends_at')->where('ends_at', '<=', now()->addDays(7)),
                        'ended'  => $query->where(fn ($query) => $query->whereNotNull('revoked_at')->orWhere('ends_at', '<=', now())),
                        default  => $query,
                    }),
            ])
            ->recordActions([
                Action::make('revoke')
                    ->label('Retirer')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (AccessGrant $r) => $r->isActive())
                    ->requiresConfirmation()
                    ->action(function (AccessGrant $r) {
                        $r->update(['revoked_at' => now()]);
                        Notification::make()->success()->title('Accès offert retiré')->send();
                    }),
            ]);
    }

    public static function canCreate(): bool
    {
        return false; // given from the member's row in Utilisateurs
    }

    public static function getPages(): array
    {
        return ['index' => ListAccessGrants::route('/')];
    }
}
