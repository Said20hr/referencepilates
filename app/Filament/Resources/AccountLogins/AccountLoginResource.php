<?php

namespace App\Filament\Resources\AccountLogins;

use App\Filament\Resources\AccountLogins\Pages\ListAccountLogins;
use App\Models\AccountLogin;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AccountLoginResource extends Resource
{
    protected static ?string $model = AccountLogin::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static string|UnitEnum|null $navigationGroup = 'Gestion des abonnements';

    protected static ?string $navigationLabel = 'Connexions & partage';

    protected static ?string $modelLabel = 'connexion';

    protected static ?string $pluralModelLabel = 'connexions';

    protected static ?string $slug = 'account-logins';

    /** Members flagged for possible sharing in the last 7 days. */
    public static function getNavigationBadge(): ?string
    {
        $count = User::where('sharing_alerted_at', '>=', now()->subDays(7))->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('user.name')
                    ->label('Membre')
                    ->description(fn (AccountLogin $r) => $r->user?->email)
                    ->searchable(['name', 'email'])
                    ->weight('semibold'),
                TextColumn::make('flag')
                    ->label('Alerte')
                    ->badge()
                    ->state(fn (AccountLogin $r) => $r->user?->sharing_alerted_at?->gte(now()->subDays(7)) ? 'Partage suspecté' : null)
                    ->color('danger')
                    ->placeholder('—'),
                TextColumn::make('device')->label('Appareil')->placeholder('—'),
                TextColumn::make('ip')->label('Adresse IP')->copyable()->placeholder('—'),
                TextColumn::make('replaced_other_device')
                    ->label('A déconnecté un autre appareil')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Oui' : 'Non')
                    ->color(fn ($state) => $state ? 'warning' : 'gray'),
            ])
            ->filters([
                Filter::make('flagged')
                    ->label('Comptes suspects (7 jours)')
                    ->query(fn (Builder $query) => $query->whereHas('user', fn ($u) => $u->where('sharing_alerted_at', '>=', now()->subDays(7)))),
                Filter::make('switches')
                    ->label('Changements d\'appareil uniquement')
                    ->query(fn (Builder $query) => $query->where('replaced_other_device', true)),
            ])
            ->recordActions([
                Action::make('signOut')
                    ->label('Déconnecter partout')
                    ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Le membre sera déconnecté de tous ses appareils et devra se reconnecter.')
                    ->action(function (AccountLogin $record) {
                        $record->user?->forceFill(['device_token' => null, 'remember_token' => null])->saveQuietly();
                        \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $record->user_id)->delete();
                        Notification::make()->title('Membre déconnecté de tous ses appareils')->success()->send();
                    }),
                Action::make('clearFlag')
                    ->label('Retirer l\'alerte')
                    ->icon(Heroicon::OutlinedCheck)
                    ->visible(fn (AccountLogin $r) => (bool) $r->user?->sharing_alerted_at)
                    ->action(fn (AccountLogin $r) => $r->user?->forceFill(['sharing_alerted_at' => null])->saveQuietly()),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListAccountLogins::route('/')];
    }
}
