<?php

namespace App\Filament\Resources\Subscriptions\Tables;

use App\Mail\SubscriptionEndingReminder;
use App\Models\Plan;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class SubscriptionsTable
{
    /**
     * How many days before ends_at we flag "grace / expiring soon".
     * Cashier's default grace period is also typically a few days.
     */
    private const GRACE_DAYS = 3;

    // ─────────────────────────────────────────────────────────────────────────
    // Central status resolver — ONE place, used by badge + date columns + filters
    // Returns one of: 'trial' | 'grace' | 'active' | 'expired' | 'canceled' | 'manual'
    // ─────────────────────────────────────────────────────────────────────────
    private static function isStripe($record): bool
    {
        return filled($record->stripe_id) && ! str_starts_with($record->stripe_id, 'manual') && $record->stripe_status !== 'manual';
    }

    private static function resolveStatus($record): string
    {
        $now = Carbon::now();

        // Hard canceled
        if (in_array($record->stripe_status, ['canceled', 'incomplete_expired'])) {
            return 'canceled';
        }

        // Manual subscription with no end date
        if ($record->stripe_status === 'manual' && ! $record->ends_at) {
            return 'manual';
        }

        // ends_at passed → expired (check before trial so expired beats everything)
        if ($record->ends_at && $now->gt(Carbon::parse($record->ends_at)->endOfDay())) {
            return 'expired';
        }

        // On trial ONLY when trial_ends_at is still in the future
        // Ignores stripe_status so stale 'trialing' rows don't wrongly show as trial
        if ($record->trial_ends_at && $now->lt(Carbon::parse($record->trial_ends_at)->endOfDay())) {
            return 'trial';
        }

        // ends_at within GRACE_DAYS → grace
        if ($record->ends_at) {
            $daysLeft = $now->diffInDays(Carbon::parse($record->ends_at)->endOfDay(), false);
            if ($daysLeft >= 0 && $daysLeft <= self::GRACE_DAYS) {
                return 'grace';
            }
        }

        // Everything else — including stale stripe_status='trialing' with past trial_ends_at
        return 'active';
    }

    // ─────────────────────────────────────────────────────────────────────────
    // French label + badge color for each resolved status
    // ─────────────────────────────────────────────────────────────────────────
    private static function statusLabel(string $status): string
    {
        return match ($status) {
            'trial'    => "Période d'essai",
            'grace'    => 'Période de grâce',
            'active'   => 'Abonné',
            'expired'  => 'Expiré',
            'canceled' => 'Annulé',
            'manual'   => 'Manuel',
            default    => ucfirst($status),
        };
    }

    private static function statusColor(string $status): string
    {
        return match ($status) {
            'trial'    => 'info',
            'grace'    => 'warning',
            'active'   => 'success',
            'expired'  => 'danger',
            'canceled' => 'danger',
            'manual'   => 'gray',
            default    => 'gray',
        };
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Helpers: format a date cell with state-aware styling
    // ─────────────────────────────────────────────────────────────────────────
    private static function frDate(?string $raw): string
    {
        return $raw ? Carbon::parse($raw)->locale('fr')->isoFormat('D MMMM YYYY') : '';
    }

    private static function renderTrialDate($record): HtmlString
    {
        if (! $record->trial_ends_at) {
            return new HtmlString(
                '<span style="color:#9ca3af;font-size:12px;font-style:italic;">Aucun essai accord&eacute;</span>'
            );
        }

        $date     = Carbon::parse($record->trial_ends_at)->endOfDay();
        $label    = self::frDate($record->trial_ends_at);
        $daysLeft = (int) Carbon::now()->diffInDays($date, false);

        // Trial already over — grey with checkmark, neutral (user is now a subscriber)
        if ($date->isPast()) {
            $ago = $date->locale('fr')->diffForHumans();
            return new HtmlString(
                '<span style="color:#9ca3af;font-size:13px;">'
                . $label
                . ' <span title="Essai termin&eacute; ' . e($ago) . '" style="margin-left:3px;cursor:help;">&#10003;</span>'
                . '</span>'
            );
        }

        // Trial active and expiring within 7 days — green but with countdown
        if ($daysLeft <= 7) {
            return new HtmlString(
                '<span style="color:#16a34a;font-weight:600;font-size:13px;">'
                . $label
                . ' <span title="J-' . $daysLeft . " avant la fin de l'essai\" style=\"margin-left:3px;cursor:help;\">&#9989;</span>"
                . '</span>'
            );
        }

        // Trial active, plenty of time — green
        return new HtmlString(
            '<span style="color:#16a34a;font-size:13px;font-weight:500;">'
            . $label
            . ' <span title="Essai en cours" style="margin-left:3px;">&#9989;</span>'
            . '</span>'
        );
    }

    /** Renders the "Fin d'abonnement" cell */
    private static function renderEndsAt($record): HtmlString
    {
        $status = self::resolveStatus($record);

        // No ends_at set at all
        if (! $record->ends_at) {
            // On trial: show when trial converts to paid
            if ($status === 'trial') {
                $label = self::frDate($record->trial_ends_at);
                return new HtmlString(
                    "<span style=\"color:#3b82f6;font-size:12px;\">
                        Facturation à partir du {$label}
                    </span>"
                );
            }
            // Active recurring with no fixed end date
            return new HtmlString(
                '<span style="color:#10b981;font-size:12px;font-weight:500;">✓ Abonnement actif en cours</span>'
            );
        }

        $date     = Carbon::parse($record->ends_at)->endOfDay();
        $label    = self::frDate($record->ends_at);
        $daysLeft = (int) Carbon::now()->diffInDays($date, false);

        // Already expired
        if ($date->isPast()) {
            $ago = $date->locale('fr')->diffForHumans();
            return new HtmlString(
                "<span style=\"color:#ef4444;font-weight:600;font-size:13px;\">
                    {$label}
                    <span title=\"Abonnement terminé {$ago}\"
                          style=\"margin-left:4px;cursor:help;\">⛔</span>
                </span>"
            );
        }

        // Grace period (within GRACE_DAYS)
        if ($status === 'grace') {
            return new HtmlString(
                "<span style=\"color:#f59e0b;font-weight:700;font-size:13px;\">
                    {$label}
                    <span title=\"Période de grâce — {$daysLeft} jour(s) restant(s)\"
                          style=\"margin-left:4px;cursor:help;\">⚠️</span>
                </span>"
            );
        }

        // Future end date, more than GRACE_DAYS away
        return new HtmlString(
            "<span style=\"font-size:13px;color:#374151;\">{$label}</span>"
        );
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Table definition
    // ─────────────────────────────────────────────────────────────────────────
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // ── Client: avatar + name + email ─────────────────────────
                TextColumn::make('user.firstName')
                    ->label('Client')
                    ->searchable(['users.firstName', 'users.lastName', 'users.email'])
                    ->sortable()
                    ->formatStateUsing(function ($state, $record): HtmlString {
                        $user      = $record->user;
                        $firstName = e($user?->firstName ?? '');
                        $lastName  = e($user?->lastName  ?? '');
                        $email     = e($user?->email     ?? '—');
                        $name      = trim("{$firstName} {$lastName}") ?: '—';

                        $initials = strtoupper(
                            substr($user?->firstName ?? '?', 0, 1) .
                            substr($user?->lastName  ?? '',  0, 1)
                        );

                        $photoUrl = $user?->profile_photo_url ?? null;
                        $avatar   = $photoUrl
                            ? "<img src=\"{$photoUrl}\" alt=\"{$name}\"
                                   style=\"width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;\">"
                            : "<span style=\"width:36px;height:36px;border-radius:50%;
                                    background:#6366f1;color:#fff;display:flex;align-items:center;
                                    justify-content:center;font-size:13px;font-weight:600;flex-shrink:0;
                                \">{$initials}</span>";

                        return new HtmlString("
                            <div style=\"display:flex;align-items:center;gap:10px;\">
                                {$avatar}
                                <div style=\"line-height:1.35;\">
                                    <div style=\"font-weight:600;font-size:14px;\">{$name}</div>
                                    <div style=\"font-size:12px;color:#6b7280;\">{$email}</div>
                                </div>
                            </div>
                        ");
                    }),

                // ── Plan name ─────────────────────────────────────────────
                TextColumn::make('stripe_price')
                    ->label('Offre')
                    ->formatStateUsing(function (?string $state): string {
                        if (! $state) return '—';
                        $plan = Plan::where('stripe_id', $state)->first();
                        return $plan ? $plan->name : '—';
                    })
                    ->sortable(),

                // ── Price ─────────────────────────────────────────────────
                TextColumn::make('stripe_price')
                    ->label('Prix')
                    ->formatStateUsing(function (?string $state, $record): string {
                        // Manual = admin gift, no charge
                        if ($record->stripe_status === 'manual' || str_starts_with($record->stripe_id ?? '', 'manual_')) {
                            return '—';
                        }
                        // On trial = not yet charged
                        $status = self::resolveStatus($record);
                        if ($status === 'trial') {
                            return '—';
                        }
                        if (! $state) return '—';
                        $plan = Plan::where('stripe_id', $state)->first();
                        if (! $plan) return '—';
                        return number_format($plan->price, 2, ',', ' ') . ' €';
                    }),

                // ── Status badge (uses central resolver) ──────────────────
                TextColumn::make('stripe_status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state, $record): string =>
                    self::statusLabel(self::resolveStatus($record))
                    )
                    ->color(fn ($state, $record): string =>
                    self::statusColor(self::resolveStatus($record))
                    ),

                // ── Stripe ID ─────────────────────────────────────────────
                TextColumn::make('stripe_id')
                    ->label('Stripe ID')
                    ->formatStateUsing(function (?string $state): HtmlString {
                        if (! $state || str_starts_with($state, 'manual_') || $state === 'manual') {
                            return new HtmlString(
                                '<span style="display:inline-flex;align-items:center;gap:5px;'
                                . 'background:#f3f4f6;border:1px solid #e5e7eb;border-radius:6px;'
                                . 'padding:3px 10px;font-size:11px;color:#9ca3af;font-family:monospace;">'
                                . '— Manuel'
                                . '</span>'
                            );
                        }

                        $short = substr($state, 0, 14) . '…';

                        return new HtmlString(
                            '<span title="' . e($state) . '"'
                            . ' onclick="navigator.clipboard.writeText(\'' . e($state) . '\');'
                            . ' this.innerText=\'✓ Copié\';setTimeout(()=>this.innerText=\'' . e($short) . '\',1200)"'
                            . ' style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;'
                            . 'background:#f0fdf4;border:1px solid #bbf7d0;border-radius:6px;'
                            . 'padding:3px 10px;font-size:11px;color:#166534;font-family:monospace;'
                            . 'transition:background 0.15s;">'
                            . e($short)
                            . '</span>'
                        );
                    })
                    ->searchable()
                    ->copyable()
                    ->tooltip(fn ($record) => $record->stripe_id),

                // ── Trial end date ────────────────────────────────────────
                TextColumn::make('trial_ends_at')
                    ->label("Fin d'essai")
                    ->formatStateUsing(fn ($state, $record): HtmlString =>
                    self::renderTrialDate($record)
                    )
                    ->sortable(),

                // ── Subscription end date ─────────────────────────────────
                TextColumn::make('ends_at')
                    ->label("Fin d'abonnement")
                    ->formatStateUsing(fn ($state, $record): HtmlString =>
                    self::renderEndsAt($record)
                    )
                    ->sortable(),

                // ── Created at ────────────────────────────────────────────
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->formatStateUsing(fn ($state) => $state
                        ? Carbon::parse($state)->locale('fr')->isoFormat('D MMMM YYYY')
                        : '—'
                    )
                    ->sortable(),
            ])

            // ── Filters ───────────────────────────────────────────────────
            ->filters([
                // Status filter using our 4 real states
                Filter::make('actif')
                    ->label('Abonnés actifs')
                    ->query(fn (Builder $query) => $query
                        ->where('stripe_status', 'active')
                        ->where(fn ($query) => $query
                            ->whereNull('ends_at')
                            ->orWhere('ends_at', '>', Carbon::now()->addDays(self::GRACE_DAYS))
                        )
                    ),

                Filter::make('trial')
                    ->label("En période d'essai")
                    ->query(fn (Builder $query) => $query
                        ->where('stripe_status', 'trialing')
                        ->where('trial_ends_at', '>', Carbon::now())
                    ),

                Filter::make('grace')
                    ->label('Période de grâce')
                    ->query(fn (Builder $query) => $query
                        ->whereNotNull('ends_at')
                        ->where('ends_at', '>=', Carbon::now())
                        ->where('ends_at', '<=', Carbon::now()->addDays(self::GRACE_DAYS))
                    ),

                Filter::make('expired')
                    ->label('Expirés')
                    ->query(fn (Builder $query) => $query
                        ->where(fn ($query) => $query
                            ->where(fn ($query) => $query
                                ->whereNotNull('ends_at')
                                ->where('ends_at', '<', Carbon::now())
                            )
                            ->orWhereIn('stripe_status', ['canceled', 'incomplete_expired'])
                        )
                    ),
            ])

            // ── Search ─────────────────────────────────────────────────────
            ->searchPlaceholder('Rechercher par nom, prénom ou e-mail…')

            // ── Row actions ───────────────────────────────────────────────
            ->actions([
                EditAction::make()
                    ->label('Modifier'),

                // Reminder email — visible only in grace or expired state
                Action::make('send_reminder')
                    ->label('Rappel')
                    ->icon('heroicon-o-envelope')
                    ->color('primary')
                    ->extraAttributes(['style' => 'background-color:#4338ca;color:#fff;border-color:#4338ca;'])
                    ->tooltip('Envoyer un e-mail de rappel de renouvellement')
                    ->visible(function ($record): bool {
                        $status = self::resolveStatus($record);
                        return in_array($status, ['grace', 'expired']);
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Envoyer un rappel ?')
                    ->modalDescription(fn ($record) => new HtmlString(
                        "Un e-mail de rappel sera envoyé à <strong>{$record->user?->email}</strong>."
                    ))
                    ->modalSubmitActionLabel('Oui, envoyer')
                    ->action(function ($record): void {
                        $user = $record->user;
                        if (! $user) return;

                        $endsAt   = Carbon::parse($record->ends_at);
                        $isPast   = $endsAt->isPast();
                        $daysLeft = (int) Carbon::now()->diffInDays($endsAt, false);

                        try {
                            Mail::to($user->email)->queue(
                                new SubscriptionEndingReminder($user, $record, $daysLeft, $isPast)
                            );

                            Notification::make()
                                ->title('Rappel envoyé')
                                ->body("E-mail envoyé à {$user->firstName} {$user->lastName}.")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title("Échec d'envoi")
                                ->body("Impossible d'envoyer l'e-mail : " . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                // Suspend at the end of the paid period (the member keeps access until then).
                Action::make('suspend_subscription')
                    ->label('Suspendre')
                    ->icon('heroicon-o-pause-circle')
                    ->color('warning')
                    ->tooltip('Arrêter le renouvellement : accès gardé jusqu’à la fin de la période payée')
                    ->visible(fn ($record): bool => self::isStripe($record) && blank($record->ends_at)
                        && in_array(self::resolveStatus($record), ['active', 'trial']))
                    ->requiresConfirmation()
                    ->modalHeading('Suspendre le renouvellement ?')
                    ->modalDescription('Le client ne sera plus prélevé. Il garde l’accès jusqu’à la fin de la période déjà payée, et vous pourrez le réactiver avant cette date.')
                    ->modalSubmitActionLabel('Oui, suspendre')
                    ->action(function ($record): void {
                        try {
                            $record->cancel();
                            Notification::make()->success()->title('Renouvellement suspendu')
                                ->body('Accès jusqu’au '.optional($record->fresh()->ends_at)->format('d/m/Y').'.')->send();
                        } catch (\Throwable $e) {
                            Notification::make()->danger()->title('Stripe a refusé la suspension')->body($e->getMessage())->send();
                        }
                    }),

                // Reactivate a suspended subscription that is still in its paid period.
                Action::make('resume_subscription')
                    ->label('Réactiver')
                    ->icon('heroicon-o-play-circle')
                    ->color('success')
                    ->tooltip('Reprendre les prélèvements mensuels')
                    ->visible(fn ($record): bool => self::isStripe($record) && method_exists($record, 'onGracePeriod') && $record->onGracePeriod())
                    ->requiresConfirmation()
                    ->modalHeading('Réactiver l’abonnement ?')
                    ->modalDescription('Les prélèvements mensuels reprendront à la date prévue, sans frais supplémentaires aujourd’hui.')
                    ->modalSubmitActionLabel('Oui, réactiver')
                    ->action(function ($record): void {
                        try {
                            $record->resume();
                            Notification::make()->success()->title('Abonnement réactivé')->send();
                        } catch (\Throwable $e) {
                            Notification::make()->danger()->title('Stripe a refusé la réactivation')->body($e->getMessage())->send();
                        }
                    }),

                // Cancel — only visible when subscription is still live
                Action::make('cancel_subscription')
                    ->label('Annuler')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->tooltip("Mettre fin à l'abonnement immédiatement")
                    ->visible(fn ($record): bool =>
                    in_array(self::resolveStatus($record), ['active', 'trial', 'grace', 'manual'])
                    )
                    ->requiresConfirmation()
                    ->modalHeading("Annuler l'abonnement ?")
                    ->modalDescription("L'abonnement sera annulé immédiatement sur Stripe et localement. Cette action est irréversible.")
                    ->modalSubmitActionLabel('Oui, annuler')
                    ->action(function ($record): void {
                        $isStripe = filled($record->stripe_id)
                            && ! str_starts_with($record->stripe_id, 'manual_')
                            && $record->stripe_id !== 'manual';

                        if ($isStripe) {
                            try {
                                \Stripe\Stripe::setApiKey(config('cashier.secret'));
                                \Stripe\Stripe::setMaxNetworkRetries(0);
                                $curlClient = new \Stripe\HttpClient\CurlClient();
                                $curlClient->setTimeout(15);
                                $curlClient->setConnectTimeout(8);
                                \Stripe\ApiRequestor::setHttpClient($curlClient);
                                $stripe = new \Stripe\StripeClient(config('cashier.secret'));
                                $stripe->subscriptions->cancel($record->stripe_id);

                                \Illuminate\Support\Facades\Log::info('[Admin] Stripe subscription canceled', [
                                    'subscription_id' => $record->id,
                                    'stripe_id'       => $record->stripe_id,
                                    'admin_id'        => auth()->id(),
                                ]);

                            } catch (\Stripe\Exception\InvalidRequestException $e) {
                                // Already canceled on Stripe — just sync locally
                                \Illuminate\Support\Facades\Log::warning('[Admin] Stripe cancel: already canceled', [
                                    'subscription_id' => $record->id,
                                    'stripe_id'       => $record->stripe_id,
                                    'message'         => $e->getMessage(),
                                ]);

                            } catch (\Exception $e) {
                                \Illuminate\Support\Facades\Log::error('[Admin] Stripe cancel failed', [
                                    'subscription_id' => $record->id,
                                    'stripe_id'       => $record->stripe_id,
                                    'message'         => $e->getMessage(),
                                ]);

                                Notification::make()
                                    ->title('Échec de l\'annulation Stripe')
                                    ->body('L\'abonnement n\'a pas pu être annulé sur Stripe : ' . $e->getMessage())
                                    ->danger()
                                    ->persistent()
                                    ->send();

                                return; // Abort — do NOT update locally if Stripe failed
                            }
                        }

                        // Update local record (both Stripe and manual paths end here)
                        $record->forceFill([
                            'stripe_status' => 'canceled',
                            'ends_at'       => Carbon::now(),
                        ])->save();

                        Notification::make()
                            ->title('Abonnement annulé')
                            ->body('L\'abonnement a été annulé avec succès.')
                            ->success()
                            ->send();
                    }),

                DeleteAction::make()
                    ->label('Supprimer'),
            ])

            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Aucun abonnement')
            ->emptyStateDescription('Créez un abonnement manuel pour commencer.');
    }
}
