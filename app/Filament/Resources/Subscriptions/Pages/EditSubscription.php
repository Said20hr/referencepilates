<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Filament\Concerns\HandlesStripe;
use App\Models\Plan;
use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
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
    use HandlesStripe;

    protected static string $resource = SubscriptionResource::class;

    protected static ?string $title = "Modifier l'abonnement";

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    private function state(): string
    {
        return SubscriptionState::of($this->record);
    }

    private function isTrialActive(): bool
    {
        return $this->state() === SubscriptionState::TRIAL;
    }

    private function isExpiredOrCanceled(): bool
    {
        return in_array($this->state(), [SubscriptionState::ENDED, SubscriptionState::MANUAL_ENDED, SubscriptionState::CANCELED], true);
    }

    /** Adds days to the running trial, in Stripe first. Null when Stripe refused. */
    private function extendTrialBy(int $days): ?Carbon
    {
        $until = Carbon::parse($this->record->trial_ends_at)->addDays($days);

        return self::tryStripe(
            fn () => app(StripeSubscriptions::class)->extendTrial($this->record, $until),
            "L'essai n'est pas prolongé",
        ) ? $until : null;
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
                    $newTrialEnd = $this->extendTrialBy((int) $data['days']);
                    if (! $newTrialEnd) {
                        return;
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

                        // The row is about to lose its Stripe number: be sure Stripe has ended it.
                        if ($this->state() === SubscriptionState::ENDED
                            && ! self::tryStripe(fn () => app(StripeSubscriptions::class)->endNow($record), "L'accès n'est pas créé")) {
                            return;
                        }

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

                        if ($user->subscriptions()->get()->contains(fn ($sub) => SubscriptionState::isOpenInStripe($sub))) {
                            Notification::make()
                                ->title('Ce client a déjà un abonnement Stripe en cours')
                                ->body('Un deuxième abonnement le ferait payer deux fois.')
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
                            if ($this->state() !== SubscriptionState::CANCELED) {
                                $record->forceFill([
                                    'stripe_status' => 'canceled',
                                    'ends_at'       => $record->ends_at ?? Carbon::now(),
                                ])->save();
                            }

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
                ->visible(fn () => SubscriptionState::isOpenInStripe($this->record) || in_array($this->state(), [SubscriptionState::MANUAL, SubscriptionState::INCOMPLETE], true))
                ->requiresConfirmation()
                ->modalHeading("Mettre fin à l'abonnement ?")
                ->modalDescription("L'abonnement sera annulé immédiatement sur Stripe et localement. Cette action est irréversible.")
                ->modalSubmitActionLabel('Oui, annuler')
                ->action(function (): void {
                    if (! self::tryStripe(fn () => app(StripeSubscriptions::class)->endNow($this->record), "L'abonnement n'est pas annulé")) {
                        return;
                    }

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

        if ($withTrial && $trialDays > 0 && $this->isTrialActive() && ! $this->extendTrialBy($trialDays)) {
            $this->halt();
        }

        // Stripe decides the dates and status of its own subscriptions.
        if (! SubscriptionState::isManual($this->record)) {
            unset($data['ends_at'], $data['stripe_status'], $data['trial_ends_at']);
        }

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Abonnement mis à jour';
    }
}
