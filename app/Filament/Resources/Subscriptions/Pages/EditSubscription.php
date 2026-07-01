<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Models\Plan;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EditSubscription extends EditRecord
{
    protected static string $resource = SubscriptionResource::class;

    protected static ?string $title = "Modifier l'abonnement";

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // ── Status resolver ───────────────────────────────────────────────────────
    private function resolveStatus(): string
    {
        $record    = $this->record;
        $now       = Carbon::now();
        $trialEnds = $record->trial_ends_at ? Carbon::parse($record->trial_ends_at) : null;
        $endsAt    = $record->ends_at       ? Carbon::parse($record->ends_at)       : null;

        if (in_array($record->stripe_status, ['canceled', 'incomplete_expired'])) return 'canceled';
        if ($record->stripe_status === 'trialing' && $trialEnds && $now->lte($trialEnds->copy()->endOfDay())) return 'trial';
        if ($endsAt && $now->gt($endsAt->copy()->endOfDay())) return 'expired';
        if ($endsAt && $now->diffInDays($endsAt->copy()->endOfDay(), false) <= 3) return 'grace';
        return 'active';
    }

    private function isTrialActive(): bool
    {
        return $this->record->stripe_status === 'trialing'
            && $this->record->trial_ends_at !== null
            && Carbon::now()->lte(Carbon::parse($this->record->trial_ends_at)->endOfDay());
    }

    private function isExpiredOrCanceled(): bool
    {
        return in_array($this->resolveStatus(), ['expired', 'canceled']);
    }

    protected function getHeaderActions(): array
    {
        return [

            // ── Extend trial — only when trial is active ──────────────────
            Action::make('extend_trial')
                ->label("Prolonger l'essai")
                ->icon('heroicon-o-clock')
                ->color('info')
                ->visible(fn () => $this->isTrialActive())
                ->form([
                    TextInput::make('days')
                        ->label('Nombre de jours à ajouter')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->maxValue(365)
                        ->suffix('jours')
                        ->default(14),
                ])
                ->action(function (array $data): void {
                    $record      = $this->record;
                    $days        = (int) $data['days'];
                    $base        = Carbon::parse($record->trial_ends_at);
                    $newTrialEnd = $base->copy()->addDays($days);

                    $record->forceFill([
                        'trial_ends_at' => $newTrialEnd,
                        'stripe_status' => 'trialing',
                    ])->save();

                    if ($record->stripe_id && ! str_starts_with($record->stripe_id, 'manual_')) {
                        try {
                            \Stripe\Subscription::update($record->stripe_id, [
                                'trial_end' => $newTrialEnd->timestamp,
                            ]);
                        } catch (\Exception $e) {
                            Log::warning('[Admin] Stripe trial extend failed', [
                                'subscription_id' => $record->id,
                                'message'         => $e->getMessage(),
                            ]);
                        }
                    }

                    Notification::make()
                        ->title("Essai prolongé")
                        ->body("La période d'essai se termine désormais le " . $newTrialEnd->locale('fr')->isoFormat('D MMMM YYYY') . '.')
                        ->success()
                        ->send();
                }),

            // ── Reactivate — shown when expired or canceled ───────────────
            Action::make('reactivate')
                ->label('Réactiver l\'abonnement')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->visible(fn () => $this->isExpiredOrCanceled())
                ->form([
                    Radio::make('reactivation_type')
                        ->label('Type de réactivation')
                        ->options([
                            'manual'    => 'Manuel — accès immédiat sans paiement',
                            'automatic' => 'Automatique — prélèvement via la carte enregistrée',
                        ])
                        ->descriptions([
                            'manual'    => 'Crée un accès offert pour X jours. Aucun paiement ne sera prélevé.',
                            'automatic' => 'Crée un nouvel abonnement Stripe. La carte du client sera débitée.',
                        ])
                        ->default('manual')
                        ->reactive()
                        ->required(),

                    TextInput::make('manual_days')
                        ->label("Durée de l'accès")
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(365)
                        ->default(30)
                        ->suffix('jours')
                        ->helperText("L'accès commencera aujourd'hui.")
                        ->visible(fn ($get) => $get('reactivation_type') === 'manual')
                        ->required(fn ($get) => $get('reactivation_type') === 'manual'),
                ])
                ->action(function (array $data): void {
                    $record = $this->record;
                    $type   = $data['reactivation_type'] ?? 'manual';

                    if ($type === 'manual') {
                        $days = (int) ($data['manual_days'] ?? 30);

                        $record->forceFill([
                            'stripe_id'     => 'manual_' . Str::uuid(),
                            'stripe_status' => 'manual',
                            'ends_at'       => Carbon::now()->addDays($days)->endOfDay(),
                            'trial_ends_at' => null,
                        ])->save();

                        Notification::make()
                            ->title('Accès manuel créé')
                            ->body("L'accès a été réactivé pour {$days} jours.")
                            ->success()
                            ->send();

                    } else {
                        // ── Automatic: create real Stripe subscription ────
                        $user = $record->user;
                        $plan = Plan::where('stripe_id', $record->stripe_price)->first();

                        if (! $user || ! $plan) {
                            Notification::make()
                                ->title('Erreur')
                                ->body('Client ou plan introuvable.')
                                ->danger()
                                ->send();
                            return;
                        }

                        try {
                            $pm = $user->defaultPaymentMethod();
                        } catch (\Exception $e) {
                            $pm = null;
                        }

                        if (! $pm) {
                            Notification::make()
                                ->title('Aucune carte enregistrée')
                                ->body("{$user->firstName} {$user->lastName} n'a pas de carte bancaire. Utilisez le type Manuel ou demandez au client d'ajouter sa carte.")
                                ->danger()
                                ->persistent()
                                ->send();
                            return;
                        }

                        // Ensure Stripe customer exists
                        if (! $user->stripe_id) {
                            try {
                                $user->createAsStripeCustomer([
                                    'email' => $user->email,
                                    'name'  => trim($user->firstName . ' ' . $user->lastName),
                                ]);
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Erreur Stripe')
                                    ->body('Impossible de créer le client sur Stripe : ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                                return;
                            }
                        }

                        try {
                            $cashierSub = $user
                                ->newSubscription($plan->stripe_name, $plan->stripe_id)
                                ->create($pm->id);

                            // Cashier already inserted a NEW row for the new subscription.
                            // We must NOT forceFill the old record with the new stripe_id
                            // — that causes a duplicate unique key error.
                            // Instead: mark the old record as superseded, leave the new one as-is.
                            $record->forceFill([
                                'stripe_status' => 'canceled',
                                'ends_at'       => Carbon::now(),
                            ])->save();

                            Log::info('[Admin] Subscription reactivated via Stripe', [
                                'admin_id'        => auth()->id(),
                                'user_id'         => $user->id,
                                'old_record_id'   => $record->id,
                                'new_stripe_id'   => $cashierSub->stripe_id,
                                'new_record_id'   => $cashierSub->id,
                            ]);

                            Notification::make()
                                ->title('Abonnement Stripe réactivé')
                                ->body("L'abonnement de {$user->firstName} {$user->lastName} a été recréé sur Stripe.")
                                ->success()
                                ->send();

                            // Redirect to the new subscription record
                            $this->redirect(
                                $this->getResource()::getUrl('edit', ['record' => $cashierSub->id])
                            );

                        } catch (\Stripe\Exception\CardException $e) {
                            Notification::make()
                                ->title('Carte refusée')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();

                            Log::warning('[Admin] Stripe card declined on reactivation', [
                                'user_id' => $user->id,
                                'message' => $e->getMessage(),
                            ]);

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Erreur Stripe')
                                ->body("Impossible de réactiver : " . $e->getMessage())
                                ->danger()
                                ->send();

                            Log::error('[Admin] Stripe reactivation failed', [
                                'user_id'   => $user->id,
                                'exception' => $e->getMessage(),
                            ]);
                        }
                    }
                }),

            // ── End subscription — only when still live ───────────────────
            Action::make('end_subscription')
                ->label("Mettre fin à l'abonnement")
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => in_array($this->resolveStatus(), ['active', 'trial', 'grace', 'manual']))
                ->requiresConfirmation()
                ->modalHeading("Mettre fin à l'abonnement ?")
                ->modalDescription("L'abonnement sera annulé immédiatement sur Stripe et localement. Cette action est irréversible.")
                ->modalSubmitActionLabel('Oui, annuler')
                ->action(function (): void {
                    $record   = $this->record;
                    $isStripe = filled($record->stripe_id)
                        && ! str_starts_with($record->stripe_id, 'manual_')
                        && $record->stripe_id !== 'manual';

                    if ($isStripe) {
                        try {
                            // Call Stripe API directly using the stripe_id — never use
                            // Cashier's subscription() lookup which can silently return null
                            \Stripe\Stripe::setApiKey(config('cashier.secret'));
                            \Stripe\Stripe::setMaxNetworkRetries(0);
                            $curlClient = new \Stripe\HttpClient\CurlClient();
                            $curlClient->setTimeout(15);
                            $curlClient->setConnectTimeout(8);
                            \Stripe\ApiRequestor::setHttpClient($curlClient);
                            $stripe = new \Stripe\StripeClient(config('cashier.secret'));
                            $stripe->subscriptions->cancel($record->stripe_id);

                            Log::info('[Admin] Stripe subscription canceled from edit', [
                                'subscription_id' => $record->id,
                                'stripe_id'       => $record->stripe_id,
                                'admin_id'        => auth()->id(),
                            ]);

                        } catch (\Stripe\Exception\InvalidRequestException $e) {
                            // Already canceled on Stripe — just sync locally
                            Log::warning('[Admin] Stripe cancel: already canceled', [
                                'subscription_id' => $record->id,
                                'stripe_id'       => $record->stripe_id,
                                'message'         => $e->getMessage(),
                            ]);

                        } catch (\Exception $e) {
                            Log::error('[Admin] Stripe cancel failed from edit', [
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
                        ->body("L'abonnement a été annulé avec succès.")
                        ->success()
                        ->send();
                }),

        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $withTrial = $data['with_trial'] ?? false;
        $trialDays = (int) ($data['trial_days'] ?? 0);
        unset($data['with_trial'], $data['trial_days'], $data['subscription_type']);

        if ($withTrial && $trialDays > 0 && $this->isTrialActive()) {
            $base                  = Carbon::parse($this->record->trial_ends_at);
            $data['trial_ends_at'] = $base->copy()->addDays($trialDays);
            $data['stripe_status'] = 'trialing';
        }

        // Manual reactivation from form (reactivation section)
        $manualDays = (int) ($data['manual_days'] ?? 0);
        unset($data['manual_days']);

        if ($manualDays > 0 && in_array($this->resolveStatus(), ['expired', 'canceled'])) {
            $data['stripe_id']     = 'manual_' . Str::uuid();
            $data['stripe_status'] = 'manual';
            $data['ends_at']       = Carbon::now()->addDays($manualDays)->endOfDay();
            $data['trial_ends_at'] = null;
        }

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Abonnement mis à jour';
    }
}
