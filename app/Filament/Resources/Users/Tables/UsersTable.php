<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Concerns\GrantsAccess;
use App\Filament\Concerns\HandlesStripe;
use App\Models\User;
use App\Support\SubscriptionState;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/** Clients list: fits one screen, only what the team needs, in French. */
class UsersTable
{
    use GrantsAccess;
    use HandlesStripe;

    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with([
                'subscriptions',
                'accessGrants' => fn ($query) => $query->active(),
            ]))
            ->recordUrl(fn (User $record) => \App\Filament\Resources\Users\UserResource::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(25)
            ->columns([
                ImageColumn::make('photo')
                    ->label('')
                    ->state(fn (User $record) => self::photoUrl($record))
                    ->circular()
                    ->imageSize(38),

                TextColumn::make('name')
                    ->label('Client')
                    ->state(fn (User $record) => trim($record->firstName.' '.$record->lastName) ?: $record->name)
                    ->description(fn (User $record) => $record->email.($record->username ? ' · @'.$record->username : ''))
                    ->weight('semibold')
                    ->searchable(['name', 'firstName', 'lastName', 'email', 'username'])
                    ->sortable(['lastName', 'firstName']),

                TextColumn::make('abonnement')
                    ->label('Abonnement')
                    ->state(fn (User $record) => self::access($record)['label'])
                    ->color(fn (User $record) => self::access($record)['color'])
                    ->badge(),

                TextColumn::make('access_since')
                    ->label('Depuis le')
                    ->state(fn (User $record) => self::access($record)['since']?->format('d/m/Y'))
                    ->placeholder('—'),

                TextColumn::make('access_until')
                    ->label('Fin / renouvellement')
                    ->state(fn (User $record) => self::access($record)['until']?->format('d/m/Y'))
                    ->description(fn (User $record) => self::access($record)['until_note'])
                    ->placeholder('—'),

                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('email_verified_at')
                    ->label('Email vérifié')
                    ->state(fn (User $record) => (bool) $record->email_verified_at)
                    ->boolean()
                    ->alignCenter()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('abonnement')
                    ->label('Abonnement')
                    ->options([
                        'abonnes' => 'Abonnés (payant ou essai)',
                        'offert' => 'Accès offert',
                        'non' => 'Sans abonnement',
                    ])
                    ->query(function (Builder $query, array $data) {
                        $paid = fn ($q) => $q->whereIn('stripe_status', ['active', 'trialing', 'past_due'])
                            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()));
                        $grant = fn ($q) => $q->active();

                        return match ($data['value'] ?? null) {
                            'abonnes' => $query->whereHas('subscriptions', $paid),
                            'offert' => $query->whereHas('accessGrants', $grant),
                            'non' => $query->where('role_id', '!=', 1)->whereDoesntHave('subscriptions', $paid)->whereDoesntHave('accessGrants', $grant),
                            default => $query,
                        };
                    }),
                SelectFilter::make('role_id')
                    ->label('Rôle')
                    ->options([1 => 'Administrateurs', 2 => 'Membres']),
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make()->label('Fiche'),
                EditAction::make()->label('Modifier'),
                ActionGroup::make([
                    self::grantAccessAction(),
                    self::revokeAccessAction(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->modalDescription('Les comptes sont supprimés définitivement et leurs abonnements Stripe annulés tout de suite.')
                        ->action(function (\Illuminate\Support\Collection $records): void {
                            $deleted = $records->filter(fn (User $user) => self::tryStripe(
                                fn () => $user->delete(),
                                'Compte non supprimé : '.$user->email,
                            ))->count();

                            if ($deleted) {
                                \Filament\Notifications\Notification::make()->success()->title($deleted.' compte(s) supprimé(s)')->send();
                            }
                        }),
                ]),
            ]);
    }

    /** [label, colour] of the member's access (kept for other callers). */
    public static function status(User $user): array
    {
        $a = self::access($user);

        return [$a['label'], $a['color']];
    }

    /**
     * What access the member has today, since when and until when.
     * Uses the eager-loaded subscriptions and active grants.
     *
     * @return array{label:string,color:string,since:?\Illuminate\Support\Carbon,until:?\Illuminate\Support\Carbon,until_note:?string}
     */
    public static function access(User $user): array
    {
        static $cache = null;
        $cache ??= new \WeakMap;
        if (isset($cache[$user])) {
            return $cache[$user];
        }
        $out = function ($label, $color, $since = null, $until = null, $note = null) use ($cache, $user) {
            return $cache[$user] = compact('label', 'color', 'since', 'until') + ['until_note' => $note];
        };

        if ($user->role_id === 1) {
            return $out('Administrateur', 'gray');
        }

        $grant = $user->relationLoaded('accessGrants') ? $user->accessGrants->first() : $user->activeAccessGrant();
        if ($grant) {
            return $out('Accès offert', 'info', $grant->starts_at, $grant->ends_at, $grant->ends_at ? 'Fin de l’accès offert' : 'Sans date de fin');
        }

        $subs = $user->subscriptions->where('stripe_status', '!=', 'manual');
        $valid = $subs->first(fn ($sub) => $sub->valid());
        if ($valid) {
            if ($valid->onTrial()) {
                return $out('Essai gratuit', 'warning', $valid->created_at, $valid->trial_ends_at, $valid->ends_at ? 'Résilié pendant l’essai' : 'Fin de l’essai, puis prélèvement');
            }
            if ($valid->onGracePeriod()) {
                return $out('Résilié', 'warning', $valid->created_at, $valid->ends_at, 'Accès jusqu’à cette date');
            }
            $label = $valid->stripe_status === 'past_due' ? 'Paiement en retard' : 'Abonné';

            return $out($label, $valid->stripe_status === 'past_due' ? 'danger' : 'success', $valid->created_at, self::nextRenewal($valid), 'Prochain prélèvement (mensuel)');
        }

        $manual = $user->subscriptions->first(fn ($sub) => SubscriptionState::of($sub) === SubscriptionState::MANUAL);
        if ($manual) {
            return $out('Accès offert', 'info', $manual->created_at, $manual->ends_at, $manual->ends_at ? 'Fin de l’accès offert' : 'Sans date de fin');
        }

        $unpaid = $subs->first(fn ($sub) => SubscriptionState::of($sub) === SubscriptionState::UNPAID);
        if ($unpaid) {
            return $out('Impayé', 'danger', $unpaid->created_at, null, 'Accès suspendu');
        }

        $last = $subs->sortByDesc('created_at')->first();
        if ($last) {
            return $out('Ancien abonné', 'gray', $last->created_at, $last->ends_at, 'Abonnement terminé');
        }

        return $out('Non abonné', 'gray');
    }

    /** Next monthly anniversary of the paid period (trial end, or start when there was no trial). */
    private static function nextRenewal($subscription): ?\Illuminate\Support\Carbon
    {
        $anchor = ($subscription->trial_ends_at ?? $subscription->created_at)?->copy();
        if (! $anchor) {
            return null;
        }
        $now = now();
        $months = max(0, (int) floor($anchor->diffInMonths($now)));
        $next = $anchor->copy()->addMonthsNoOverflow($months);
        while ($next->lte($now)) {
            $next = $next->addMonthNoOverflow();
        }

        return $next;
    }

    /** Uploaded photo when it exists, otherwise a small circle with the initials (no outside service). */
    public static function photoUrl(User $user): string
    {
        $path = (string) $user->avatar;
        if ($path !== '' && ! str_ends_with($path, 'default.png') && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }

        $name = trim($user->firstName.' '.$user->lastName) ?: (string) $user->name;
        $initials = mb_strtoupper(collect(preg_split('/\s+/u', $name))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) ?: '?';
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64"><rect width="64" height="64" fill="#3f7d74"/>'
            .'<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" font-family="Arial,sans-serif" font-size="24" font-weight="700" fill="#fff">'
            .htmlspecialchars($initials, ENT_XML1).'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
