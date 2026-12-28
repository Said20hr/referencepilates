<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Filament\Concerns\HandlesStripe;
use App\Models\Plan;
use App\Models\User;
use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Cashier\Exceptions\IncompletePayment;

class CreateSubscription extends CreateRecord
{
    use HandlesStripe;

    protected static string $resource = SubscriptionResource::class;

    protected static ?string $title = 'Créer un abonnement';

    // Flag set when Cashier already handled the DB insert (automatic path)
    private bool $stripeHandled = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $type      = $data['subscription_type'] ?? 'manual';
        $withTrial = (bool) ($data['with_trial'] ?? false);
        $trialDays = (int) ($data['trial_days']  ?? 14);

        // Strip virtual fields — not DB columns
        unset($data['subscription_type'], $data['with_trial'], $data['trial_days']);

        if ($type === 'automatic') {
            $data = $this->handleAutomaticSubscription($data, $withTrial, $trialDays);
        } else {
            // ── MANUAL: admin gift, no Stripe, no charge ──────────────────
            $data['stripe_id']     = 'manual_' . Str::uuid();
            $data['stripe_status'] = 'manual';
            $data['type']          = 'default'; // Cashier 15+ required field

            if ($withTrial && $trialDays > 0) {
                // A gift of X days: it needs an end date, nothing else would stop it.
                $data['ends_at'] ??= Carbon::now()->addDays($trialDays)->endOfDay();
            }
        }

        return $data;
    }

    // ── AUTOMATIC ────────────────────────────────────────────────────────────
    // Creates a real Stripe subscription using the user's stored card.
    // Cashier's create() writes the DB row — we must not let CreateRecord
    // insert a second row. We set $this->stripeHandled = true and skip in
    // beforeCreate().
    // ─────────────────────────────────────────────────────────────────────────
    private function handleAutomaticSubscription(array $data, bool $withTrial, int $trialDays): array
    {
        $user = User::find($data['user_id'] ?? null);
        $plan = Plan::where('stripe_id', $data['stripe_price'] ?? null)->first();

        if (! $user || ! $plan) {
            Notification::make()
                ->title('Erreur')
                ->body('Client ou plan introuvable.')
                ->danger()
                ->send();
            $this->halt();
        }

        if ($user->subscriptions()->get()->contains(fn ($sub) => SubscriptionState::isOpenInStripe($sub))) {
            Notification::make()
                ->title('Ce client a déjà un abonnement Stripe en cours')
                ->body('Un deuxième abonnement le ferait payer deux fois.')
                ->danger()
                ->persistent()
                ->send();
            $this->halt();
        }

        // ── 1. Verify a valid card is on file ─────────────────────────────
        try {
            $pm = $user->defaultPaymentMethod();
        } catch (\Exception $e) {
            $pm = null;
        }

        if (! $pm) {
            Notification::make()
                ->title('Aucune carte enregistrée')
                ->body(
                    "{$user->firstName} {$user->lastName} n'a pas de carte bancaire enregistrée. "
                    . "Utilisez le type Manuel, ou demandez au client d'ajouter sa carte depuis son espace personnel."
                )
                ->danger()
                ->persistent()
                ->send();
            $this->halt();
        }

        // ── 2. Ensure Stripe customer exists ─────────────────────────────
        if (! $user->stripe_id) {
            try {
                $user->createAsStripeCustomer([
                    'email' => $user->email,
                    'name'  => trim($user->firstName . ' ' . $user->lastName),
                ]);
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Erreur Stripe — création client')
                    ->body($e->getMessage())
                    ->danger()
                    ->persistent()
                    ->send();
                $this->halt();
            }
        }

        // ── 3. Build subscription on Stripe ──────────────────────────────
        try {
            $builder = $user->newSubscription($plan->stripe_name, $plan->stripe_id);

            // Trial: only if not already used
            if ($withTrial && $trialDays > 0) {
                if (! $user->trial_used) {
                    $builder->trialDays($trialDays);
                } else {
                    Notification::make()
                        ->title("Essai déjà utilisé")
                        ->body("Ce client a déjà bénéficié d'une période d'essai. L'abonnement est créé sans essai.")
                        ->warning()
                        ->send();
                }
            }

            // create() calls Stripe AND saves the local DB row via Cashier
            $cashierSub = $builder->create($pm->id);

            // Mark trial used
            if ($withTrial && ! $user->trial_used) {
                $user->forceFill(['trial_used' => 1])->save();
            }

            Log::info('[Admin] Automatic Stripe subscription created', [
                'admin_id'      => auth()->id(),
                'user_id'       => $user->id,
                'plan'          => $plan->stripe_name,
                'stripe_sub_id' => $cashierSub->stripe_id,
                'stripe_status' => $cashierSub->stripe_status,
                'with_trial'    => $withTrial,
            ]);

            // Cashier already inserted the row — tell beforeCreate() to skip
            $this->stripeHandled = true;

            Notification::make()
                ->title('Abonnement Stripe créé')
                ->body("Abonnement automatique créé pour {$user->firstName} {$user->lastName}.")
                ->success()
                ->send();

        } catch (IncompletePayment $e) {
            // The bank wants the member to confirm. Close it, or it could go through later unseen.
            $user->subscriptions()->where('stripe_status', 'incomplete')->get()
                ->each(fn ($sub) => self::tryStripe(fn () => app(StripeSubscriptions::class)->endNow($sub), 'Paiement encore en attente dans Stripe'));

            Notification::make()
                ->title('La banque demande une confirmation du client')
                ->body('Aucun abonnement créé. Demandez au client de s\'abonner lui-même depuis son espace.')
                ->danger()
                ->persistent()
                ->send();

            $this->halt();

        } catch (\Stripe\Exception\CardException $e) {
            Notification::make()
                ->title('Carte refusée')
                ->body($e->getMessage())
                ->danger()
                ->persistent()
                ->send();

            Log::warning('[Admin] Stripe card declined', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            $this->halt();

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            Notification::make()
                ->title('Requête Stripe invalide')
                ->body($e->getMessage())
                ->danger()
                ->persistent()
                ->send();

            Log::error('[Admin] Stripe invalid request', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            $this->halt();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Erreur Stripe')
                ->body("Impossible de créer l'abonnement : " . $e->getMessage())
                ->danger()
                ->persistent()
                ->send();

            Log::error('[Admin] Stripe subscription creation failed', [
                'user_id'   => $user->id,
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
            ]);

            $this->halt();
        }

        // Return dummy data — CreateRecord will try to insert with this,
        // but beforeCreate() will halt() before it gets there
        return $data;
    }

    // ── Prevent double-insert for automatic subs ─────────────────────────────
    // Cashier's create() already wrote the row. If stripeHandled is true,
    // we halt here so CreateRecord never calls Model::create().
    protected function beforeCreate(): void
    {
        if ($this->stripeHandled) {
            // Leave the form: saving it again would charge the member a second time.
            $this->redirect($this->getRedirectUrl());
            $this->halt();
        }
    }

    // ── After manual create ───────────────────────────────────────────────────
    protected function afterCreate(): void
    {
        // This only runs for manual subs (automatic ones halt in beforeCreate)
        $record = $this->record;
        $user   = User::find($record->user_id);

        Notification::make()
            ->title('Abonnement manuel créé')
            ->body("Accès offert créé pour {$user?->firstName} {$user?->lastName}.")
            ->success()
            ->send();
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return null; // We use afterCreate() for custom notification
    }
}
