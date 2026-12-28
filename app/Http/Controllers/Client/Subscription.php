<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\AdminResumeSubscription;
use App\Mail\AdminSubsCanceled;
use App\Mail\SubsCanceled;
use App\Models\User;
use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Subscription extends Controller
{
    public function __construct()
    {
        // Members must always be able to cancel, whatever state the subscription is in.
        $this->middleware(['auth']);
    }

    // ── Cancel ────────────────────────────────────────────────────────

    public function cancel(int $id): RedirectResponse
    {
        $user = auth()->user();
        $subs = $user->subscriptions()->find($id);

        if (! $subs) {
            Log::warning('[Subscription] Cancel — subscription not found', ['id' => $id]);
            return redirect()->back()->withErrors(['error' => 'Abonnement introuvable.']);
        }

        $state = SubscriptionState::of($subs);

        if (! SubscriptionState::isOpenInStripe($subs) || $state === SubscriptionState::GRACE) {
            return redirect()->back()->withErrors(['error' => 'Cet abonnement est déjà résilié.']);
        }

        try {
            if (in_array($state, [SubscriptionState::PAST_DUE, SubscriptionState::UNPAID], true)) {
                // The current period was never paid: stop now, otherwise Stripe would
                // keep retrying the card of someone who asked to leave.
                app(StripeSubscriptions::class)->endNow($subs);
            } else {
                $subs->cancel();
            }

            Log::info('[Subscription] Canceled', ['user_id' => $user->id, 'subs_id' => $id]);

            $this->forgetNextCharge($subs);
            $this->sendCancellationMails($user, $subs->ends_at);

            return redirect()->back()->with('success', $subs->ends_at->isFuture()
                ? 'Votre abonnement a été résilié. Vous conservez l\'accès jusqu\'au '.$subs->ends_at->format('d/m/Y').' et ne serez plus prélevé.'
                : 'Votre abonnement a été résilié. Aucun nouveau prélèvement ne sera tenté.');

        } catch (\Throwable $e) {
            // Perhaps Stripe had already ended it and the site didn't know.
            if (app(StripeSubscriptions::class)->refresh($subs) && ! SubscriptionState::isOpenInStripe($subs)) {
                return redirect()->back()->with('success', 'Votre abonnement est déjà terminé. Vous ne serez plus prélevé.');
            }

            Log::error('[Subscription] Cancel failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->back()->withErrors(['error' => 'Une erreur est survenue lors de la résiliation. Veuillez réessayer.']);
        }
    }

    // ── Resume ────────────────────────────────────────────────────────

    public function resume(int $id): RedirectResponse
    {
        $user = auth()->user();
        $subs = $user->subscriptions()->find($id);

        if (! $subs) {
            Log::warning('[Subscription] Resume — subscription not found', ['id' => $id]);
            return redirect()->back()->withErrors(['error' => 'Abonnement introuvable.']);
        }

        // Same limit as Stripe: until the exact end time, and never a gift or a finished one.
        if (SubscriptionState::of($subs) !== SubscriptionState::GRACE || ! $subs->onGracePeriod()) {
            return redirect()->back()->withErrors(['error' => 'Cet abonnement ne peut pas être repris (période de grâce expirée).']);
        }

        try {
            $subs->resume();

            Log::info('[Subscription] Resumed', ['user_id' => $user->id, 'subs_id' => $id]);

            $this->forgetNextCharge($subs);
            $this->sendResumeMails($user);

            return redirect()->back()->with('success', 'Votre abonnement a été repris avec succès. 🎉');

        } catch (\Throwable $e) {
            Log::error('[Subscription] Resume failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->back()->withErrors(['error' => 'Une erreur est survenue lors de la reprise. Veuillez réessayer.']);
        }
    }
    // ── Private helpers ───────────────────────────────────────────────

    /** The billing page keeps the next charge for a few minutes. */
    private function forgetNextCharge($subs): void
    {
        Cache::forget('stripe_next_charge_'.$subs->id);
    }

    private function sendCancellationMails($user, $endsAt): void
    {
        try {
            $mailInfo = $this->buildMailInfo($user) + [
                'accessUntil' => $endsAt?->isFuture() ? $endsAt->format('d/m/Y') : null,
            ];
            Mail::to($user->email)->send(new SubsCanceled($mailInfo));
            Mail::send(new AdminSubsCanceled($mailInfo));
        } catch (\Throwable $e) {
            Log::warning('[Subscription] Cancellation mail failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function sendResumeMails($user): void
    {
        try {
            $mailInfo = $this->buildMailInfo($user);
            $user->notify(new \App\Notifications\MemberEmail(\App\Notifications\MemberEmail::SUBSCRIPTION_RESUMED));
            Mail::send(new AdminResumeSubscription($mailInfo));
        } catch (\Throwable $e) {
            Log::warning('[Subscription] Resume mail failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function buildMailInfo($user): array
    {
        $admin = User::where('role_id', 1)->first();

        return [
            'name'           => $user->name,
            'firstName'      => $user->firstName,
            'lastName'       => $user->lastName,
            'email'          => $user->email,
            'adminName'      => config('mail.admin_name', 'Saïda'),
            'adminFirstName' => config('mail.admin_name', 'Saïda'),
            'adminLastName'  => $admin?->lastName,
            'adminEmail'     => config('mail.admin_address') ?: $admin?->email,
        ];
    }
}
