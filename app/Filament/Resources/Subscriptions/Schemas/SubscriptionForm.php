<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use App\Filament\Resources\Plans\PlanResource;
use App\Models\Plan;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class SubscriptionForm
{
    // ── Card renderer ────────────────────────────────────────────────────────
    private static function renderPaymentCard(User $user): HtmlString
    {
        try {
            $pm = $user->defaultPaymentMethod();
        } catch (\Exception $e) {
            $pm = null;
        }

        if (! $pm) {
            return new HtmlString(
                '<div style="display:flex;align-items:flex-start;gap:14px;background:#fffbeb;'
                . 'border:1px solid #fcd34d;border-left:4px solid #f59e0b;'
                . 'border-radius:10px;padding:16px 20px;">'
                . '<div style="font-size:22px;">⚠</div>'
                . '<div>'
                . '<div style="font-weight:700;font-size:14px;color:#92400e;margin-bottom:4px;">'
                . 'Aucune carte bancaire enregistrée</div>'
                . '<div style="font-size:13px;color:#b45309;line-height:1.6;">'
                . "L'utilisateur devra enregistrer sa carte avant le premier prélèvement."
                . '</div></div></div>'
            );
        }

        $brand = strtolower($pm->card->brand ?? '');
        $last4 = htmlspecialchars($pm->card->last4 ?? '0000', ENT_QUOTES);
        $expM  = str_pad((string)($pm->card->exp_month ?? ''), 2, '0', STR_PAD_LEFT);
        $expY  = substr((string)($pm->card->exp_year ?? ''), -2);
        $sid   = htmlspecialchars($user->stripe_id ?? '', ENT_QUOTES);
        $name  = htmlspecialchars(trim($user->firstName . ' ' . $user->lastName), ENT_QUOTES);

        $gradient = match ($brand) {
            'visa'       => 'linear-gradient(135deg,#1a1a6e,#1565c0)',
            'mastercard' => 'linear-gradient(135deg,#3d0000,#c62828)',
            'amex'       => 'linear-gradient(135deg,#003300,#2e7d32)',
            default      => 'linear-gradient(135deg,#1a1a2e,#0f3460)',
        };

        $brandText = match ($brand) {
            'visa'       => '<span style="font-family:Arial Black,Arial;font-weight:900;font-size:24px;color:#fff;letter-spacing:3px;">VISA</span>',
            'mastercard' => '<span style="font-family:Arial Black,Arial;font-weight:900;font-size:13px;color:#fff;letter-spacing:1px;">MASTERCARD</span>',
            'amex'       => '<span style="font-family:Arial Black,Arial;font-weight:900;font-size:16px;color:#fff;letter-spacing:2px;">AMEX</span>',
            default      => '<span style="font-family:Arial Black,Arial;font-weight:900;font-size:13px;color:rgba(255,255,255,0.8);letter-spacing:1px;">' . htmlspecialchars(strtoupper($brand) ?: 'CARTE', ENT_QUOTES) . '</span>',
        };

        $chip =
            '<div style="width:42px;height:32px;background:#D4AF37;border-radius:5px;'
            . 'display:grid;grid-template-columns:14px 14px 14px;grid-template-rows:11px 10px 11px;">'
            . '<div style="background:rgba(180,140,20,0.0);"></div>'
            . '<div style="background:rgba(160,120,10,0.5);"></div>'
            . '<div style="background:rgba(180,140,20,0.0);"></div>'
            . '<div style="background:rgba(160,120,10,0.5);"></div>'
            . '<div style="background:rgba(130,90,5,0.8);"></div>'
            . '<div style="background:rgba(160,120,10,0.5);"></div>'
            . '<div style="background:rgba(180,140,20,0.0);"></div>'
            . '<div style="background:rgba(160,120,10,0.5);"></div>'
            . '<div style="background:rgba(180,140,20,0.0);"></div>'
            . '</div>';

        return new HtmlString(
            '<div style="background:' . $gradient . ';border-radius:16px;padding:20px 24px;color:#fff;'
            . 'box-shadow:0 8px 32px rgba(0,0,0,0.3);font-family:sans-serif;">'
            . '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">'
            . $chip . $brandText
            . '</div>'
            . '<div style="font-family:Courier New,monospace;font-size:18px;font-weight:700;letter-spacing:4px;margin-bottom:18px;">'
            . '•••• •••• •••• ' . $last4
            . '</div>'
            . '<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:8px;">'
            . '<div>'
            . '<div style="font-size:9px;opacity:0.55;letter-spacing:2px;text-transform:uppercase;margin-bottom:3px;">Titulaire</div>'
            . '<div style="font-size:13px;font-weight:600;">' . $name . '</div>'
            . '</div>'
            . '<div style="text-align:center;">'
            . '<div style="font-size:9px;opacity:0.55;letter-spacing:2px;text-transform:uppercase;margin-bottom:3px;">Expire</div>'
            . '<div style="font-size:13px;font-weight:600;">' . $expM . '/' . $expY . '</div>'
            . '</div>'
            . '<div style="text-align:right;">'
            . '<div style="display:inline-block;background:rgba(74,222,128,0.2);border:1px solid rgba(74,222,128,0.5);'
            . 'border-radius:20px;padding:3px 12px;font-size:11px;font-weight:700;color:#4ade80;">✓ Active</div>'
            . ($sid ? '<div style="font-size:10px;opacity:0.4;margin-top:5px;">' . $sid . '</div>' : '')
            . '</div>'
            . '</div>'
            . '</div>'
        );
    }

    // ── Status resolver ──────────────────────────────────────────────────────
    private static function resolveStatus($record): string
    {
        $now       = Carbon::now();
        $trialEnds = $record->trial_ends_at ? Carbon::parse($record->trial_ends_at) : null;
        $endsAt    = $record->ends_at       ? Carbon::parse($record->ends_at)       : null;

        if (in_array($record->stripe_status, ['canceled', 'incomplete_expired'])) return 'canceled';
        if ($record->stripe_status === 'trialing' && $trialEnds && $now->lte($trialEnds->copy()->endOfDay())) return 'trial';
        if ($endsAt && $now->gt($endsAt->copy()->endOfDay())) return 'expired';
        if ($endsAt && $now->diffInDays($endsAt->copy()->endOfDay(), false) <= 3) return 'grace';
        return 'active';
    }

    private static function isTrialActive($record): bool
    {
        return $record?->stripe_status === 'trialing'
            && $record?->trial_ends_at !== null
            && Carbon::now()->lte(Carbon::parse($record->trial_ends_at)->endOfDay());
    }

    public static function configure(Schema $schema): Schema
    {
        $isEdit         = filled($schema->getRecord()?->getKey());
        $record         = $schema->getRecord();
        $resolvedStatus = ($isEdit && $record) ? self::resolveStatus($record) : null;
        $trialActive    = ($isEdit && $record) ? self::isTrialActive($record) : false;

        return $schema
            ->components([

                // ── Single section — everything in one box ────────────────
                Section::make($isEdit ? "Abonnement" : "Créer un abonnement")
                    ->description($isEdit
                        ? "Informations du client et de l'offre souscrite."
                        : "Sélectionnez le client, le plan et le type d'abonnement."
                    )
                    ->columnSpanFull()
                    ->schema([

                        // ── Client ────────────────────────────────────────
                        Select::make('user_id')
                            ->label('Client')
                            ->relationship(
                                'user',
                                'email',
                                // Only show users with NO existing subscription at all
                                fn ($query) => $query->whereDoesntHave('subs')
                            )
                            ->getOptionLabelFromRecordUsing(fn (User $r) =>
                            "{$r->firstName} {$r->lastName} ({$r->email})"
                            )
                            ->getOptionLabelUsing(fn ($value): string =>
                            ($u = User::find($value))
                                ? "{$u->firstName} {$u->lastName} ({$u->email})"
                                : "—"
                            )
                            ->searchable(['firstName', 'lastName', 'email'])
                            ->preload()
                            ->required()
                            ->placeholder('Rechercher un client sans abonnement…')
                            ->helperText('Seuls les clients sans abonnement existant sont affichés.')
                            ->disabled($isEdit)
                            ->dehydrated(! $isEdit)
                            ->suffixAction(
                                Action::make('view_user')
                                    ->icon('heroicon-o-arrow-top-right-on-square')
                                    ->tooltip('Voir la fiche client')
                                    ->url(fn ($get) => filled($get('user_id'))
                                        ? route('filament.admin.resources.users.edit', ['record' => $get('user_id')])
                                        : null
                                    )
                                    ->openUrlInNewTab()
                                    ->visible(fn ($get) => filled($get('user_id')))
                            )
                            ->columnSpanFull(),

                        // ── Plan ──────────────────────────────────────────
                        Select::make('stripe_price')
                            ->label('Offre')
                            ->options(fn () => Plan::all()->mapWithKeys(fn (Plan $p) => [
                                $p->stripe_id => $p->name . ' — ' . number_format($p->price, 2, ',', ' ') . ' €',
                            ])->toArray())
                            ->required()
                            ->reactive()
                            ->placeholder('Sélectionner un plan…')
                            ->disabled($isEdit)
                            ->dehydrated(! $isEdit)
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Auto-fill the hidden name field from the selected plan
                                if ($state) {
                                    $plan = Plan::where('stripe_id', $state)->first();
                                    if ($plan) {
                                        $set('name', $plan->stripe_name);
                                    }
                                }
                            })
                            ->suffixAction(
                                Action::make('view_plan')
                                    ->icon('heroicon-o-arrow-top-right-on-square')
                                    ->tooltip('Voir les plans')
                                    ->url(fn () => PlanResource::getUrl('index'))
                                    ->openUrlInNewTab()
                                    ->visible(fn ($get) => filled($get('stripe_price')))
                            )
                            ->columnSpanFull(),

                        // ── Stripe name — hidden, auto-filled from plan ───
                        Select::make('name')
                            ->label('Nom interne du plan')
                            ->options(fn () => Plan::all()->mapWithKeys(fn (Plan $p) => [
                                $p->stripe_name => $p->stripe_name,
                            ])->toArray())
                            ->required()
                            ->disabled($isEdit)
                            ->dehydrated(true)
                            ->hidden(),

                        // ── Subscription type — CREATE ONLY ───────────────
                        Radio::make('subscription_type')
                            ->label('Type d\'abonnement')
                            ->options([
                                'manual'    => 'Manuel',
                                'automatic' => 'Automatique',
                            ])
                            ->descriptions([
                                'manual'    => 'Accès immédiat sans carte — aucun prélèvement. Idéal pour les accès offerts.',
                                'automatic' => 'Prélèvement via la carte enregistrée du client dès la création.',
                            ])
                            ->default('manual')
                            ->reactive()
                            ->columnSpanFull()
                            ->visible(! $isEdit),

                        // ── Warning / status when automatic selected ──────
                        Placeholder::make('automatic_warning')
                            ->label('')
                            ->columnSpanFull()
                            ->reactive()
                            ->visible(fn ($get) => ! $isEdit && $get('subscription_type') === 'automatic')
                            ->content(function ($get) use ($isEdit): HtmlString {
                                $user = $get('user_id') ? User::find($get('user_id')) : null;

                                if (! $user) {
                                    return new HtmlString(
                                        '<div style="display:flex;align-items:flex-start;gap:12px;'
                                        . 'background:#f0f9ff;border:1px solid #bae6fd;border-left:4px solid #0ea5e9;'
                                        . 'border-radius:8px;padding:14px 16px;">'
                                        . '<div style="font-size:18px;">ℹ️</div>'
                                        . '<div style="font-size:13px;color:#0c4a6e;line-height:1.6;">'
                                        . 'Sélectionnez un client pour vérifier si une carte est enregistrée.'
                                        . '</div></div>'
                                    );
                                }

                                try {
                                    $pm = $user->defaultPaymentMethod();
                                } catch (\Exception $e) {
                                    $pm = null;
                                }

                                if (! $pm) {
                                    return new HtmlString(
                                        '<div style="display:flex;align-items:flex-start;gap:12px;'
                                        . 'background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #ef4444;'
                                        . 'border-radius:8px;padding:14px 16px;">'
                                        . '<div style="font-size:18px;">🚫</div>'
                                        . '<div style="font-size:13px;color:#991b1b;line-height:1.6;">'
                                        . '<strong>Impossible de créer un abonnement automatique.</strong><br>'
                                        . 'Ce client n\'a pas de carte bancaire enregistrée. '
                                        . 'Utilisez le type <strong>Manuel</strong> ou demandez au client d\'ajouter sa carte depuis son espace personnel.'
                                        . '</div></div>'
                                    );
                                }

                                return new HtmlString(
                                    '<div style="display:flex;align-items:flex-start;gap:12px;'
                                    . 'background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #ef4444;'
                                    . 'border-radius:8px;padding:14px 16px;">'
                                    . '<div style="font-size:18px;">⚠️</div>'
                                    . '<div style="font-size:13px;color:#991b1b;line-height:1.6;">'
                                    . '<strong>Prélèvement immédiat.</strong> '
                                    . 'La carte enregistrée ci-dessous sera débitée dès l\'enregistrement selon le plan sélectionné.'
                                    . '</div></div>'
                                );
                            }),

                        // ── Payment card ──────────────────────────────────
                        Placeholder::make('payment_info')
                            ->label('Moyen de paiement')
                            ->columnSpanFull()
                            ->reactive()
                            ->content(function ($get) use ($isEdit, $record): HtmlString {
                                $user = $isEdit
                                    ? ($record?->user ?? User::find($record?->user_id))
                                    : ($get('user_id') ? User::find($get('user_id')) : null);

                                if (! $user) {
                                    return new HtmlString(
                                        '<div style="padding:14px 18px;border-radius:10px;'
                                        . 'border:1px dashed #d1d5db;color:#9ca3af;font-size:13px;font-style:italic;">'
                                        . 'Sélectionnez un client pour afficher son moyen de paiement.'
                                        . '</div>'
                                    );
                                }

                                return self::renderPaymentCard($user);
                            }),

                        // ── Trial — automatic only on create / edit only if trialing ──
                        Toggle::make('with_trial')
                            ->label("Accorder une période d'essai")
                            ->helperText("Le client ne sera pas débité pendant la durée d'essai, puis l'abonnement démarrera automatiquement.")
                            ->default(false)
                            ->reactive()
                            ->visible(fn ($get) =>
                                (! $isEdit && $get('subscription_type') === 'automatic')
                                || ($isEdit && $trialActive)
                            )
                            ->columnSpanFull(),

                        TextInput::make('trial_days')
                            ->label("Durée de l'essai")
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(365)
                            ->default(14)
                            ->suffix('jours')
                            ->helperText("Après ces jours, la carte sera débitée automatiquement.")
                            ->visible(fn ($get) =>
                                (bool) $get('with_trial')
                                && (
                                    (! $isEdit && $get('subscription_type') === 'automatic')
                                    || ($isEdit && $trialActive)
                                )
                            )
                            ->columnSpanFull(),

                        // ── End date — create only, manual type only ─────
                        DatePicker::make('ends_at')
                            ->label("Date de fin d'accès")
                            ->displayFormat('d/m/Y')
                            ->helperText("Laissez vide pour un accès sans date de fin.")
                            ->visible(fn ($get) =>
                                ! $isEdit && $get('subscription_type') !== 'automatic'
                            )
                            ->columnSpanFull(),

                        // ── Status summary — edit only ────────────────────
                        Placeholder::make('subscription_status_summary')
                            ->label('Statut actuel')
                            ->columnSpanFull()
                            ->visible($isEdit)
                            ->content(function () use ($isEdit, $record, $resolvedStatus): HtmlString {
                                if (! $isEdit || ! $record) {
                                    return new HtmlString('');
                                }

                                $now       = Carbon::now();
                                $trialEnds = $record->trial_ends_at ? Carbon::parse($record->trial_ends_at) : null;
                                $endsAt    = $record->ends_at       ? Carbon::parse($record->ends_at)       : null;

                                [$bc, $bg, $bl] = match ($resolvedStatus) {
                                    'trial'    => ['#1d4ed8', '#dbeafe', "Période d'essai"],
                                    'grace'    => ['#92400e', '#fef3c7', 'Période de grâce'],
                                    'active'   => ['#166534', '#dcfce7', 'Abonné actif'],
                                    'expired'  => ['#991b1b', '#fee2e2', 'Expiré'],
                                    'canceled' => ['#6b7280', '#f3f4f6', 'Annulé'],
                                    default    => ['#374151', '#f9fafb', ucfirst($resolvedStatus ?? '')],
                                };

                                $frDate = fn ($d) => $d
                                    ? Carbon::parse($d)->locale('fr')->isoFormat('D MMMM YYYY')
                                    : null;

                                $row = fn (string $label, string $value, string $color = '#111827') =>
                                    '<div style="display:flex;justify-content:space-between;align-items:center;'
                                    . 'padding:10px 0;border-bottom:1px solid #f3f4f6;">'
                                    . '<span style="color:#6b7280;font-size:13px;">' . $label . '</span>'
                                    . '<span style="font-weight:600;font-size:13px;color:' . $color . ';">' . $value . '</span>'
                                    . '</div>';

                                $html = '<div style="display:flex;align-items:center;justify-content:space-between;'
                                    . 'margin-bottom:16px;flex-wrap:wrap;gap:10px;">'
                                    . '<span style="background:' . $bg . ';color:' . $bc . ';font-weight:700;'
                                    . 'font-size:13px;padding:5px 16px;border-radius:20px;'
                                    . 'border:1px solid ' . $bc . '33;">' . $bl . '</span>';

                                if (in_array($resolvedStatus, ['expired', 'canceled'])) {
                                    $user      = $record->user;
                                    $userEmail = htmlspecialchars($user?->email ?? '', ENT_QUOTES);
                                    $userName  = htmlspecialchars(trim(($user?->firstName ?? '') . ' ' . ($user?->lastName ?? '')), ENT_QUOTES);
                                    $html .= '<a href="mailto:' . $userEmail
                                        . '?subject=Votre%20abonnement%20a%20expir%C3%A9&body=Bonjour%20' . urlencode($userName)
                                        . '%2C%0A%0AVotre%20abonnement%20a%20expir%C3%A9.%20Nous%20vous%20invitons%20%C3%A0%20vous%20r%C3%A9abonner.'
                                        . '" style="display:inline-flex;align-items:center;gap:6px;'
                                        . 'background:#4338ca;color:#fff;font-weight:600;font-size:12px;'
                                        . 'padding:6px 16px;border-radius:8px;text-decoration:none;">'
                                        . '✉ Envoyer un rappel de réabonnement'
                                        . '</a>';
                                }

                                $html .= '</div>';
                                $html .= $row('Créé le', $frDate($record->created_at));

                                if ($trialEnds) {
                                    $isPast = $trialEnds->copy()->endOfDay()->isPast();
                                    $label  = $isPast ? 'Essai terminé le' : "Fin d'essai";
                                    $color  = $isPast ? '#6b7280' : '#1d4ed8';
                                    $val    = $frDate($record->trial_ends_at);
                                    $val   .= $isPast ? '' : ' <span style="color:' . $color . ';font-size:11px;">(J-' . (int) $now->diffInDays($trialEnds) . ')</span>';
                                    $html  .= $row($label, $val, $color);
                                }

                                if ($endsAt) {
                                    $isPast = $endsAt->copy()->endOfDay()->isPast();
                                    $label  = $isPast ? 'Terminé le' : "Fin d'abonnement";
                                    $color  = $isPast ? '#dc2626' : '#374151';
                                    $val    = $frDate($record->ends_at);
                                    $val   .= (! $isPast) ? ' <span style="color:#dc2626;font-size:11px;">(J-' . (int) $now->diffInDays($endsAt) . ')</span>' : '';
                                    $html  .= $row($label, $val, $color);
                                } else {
                                    $html .= $row("Fin d'abonnement", '✓ Sans date de fin', '#10b981');
                                }

                                return new HtmlString($html);
                            }),

                        // ── Edit-only: end date and status selectors ──────
                        DatePicker::make('ends_at')
                            ->label("Modifier la date de fin")
                            ->displayFormat('d/m/Y')
                            ->helperText('Laissez vide pour un abonnement sans date de fin.')
                            ->visible($isEdit)
                            ->columnSpanFull(),

                        Select::make('stripe_status')
                            ->label('Modifier le statut')
                            ->options([
                                'active'   => 'Actif',
                                'trialing' => "Période d'essai",
                                'canceled' => 'Annulé',
                                'manual'   => 'Manuel (sans Stripe)',
                            ])
                            ->default('manual')
                            ->required()
                            ->helperText('Modifiez uniquement si nécessaire.')
                            ->visible($isEdit)
                            ->columnSpanFull(),

                    ])
                    ->columns(1),

            ]);
    }
}
