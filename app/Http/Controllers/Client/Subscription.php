<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\AdminResumeSubscription;
use App\Mail\AdminSubsCanceled;
use App\Mail\SubsCanceled;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Subscription extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkout']);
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

        if ($subs->canceled()) {
            return redirect()->back()->withErrors(['error' => 'Cet abonnement est déjà résilié.']);
        }

        try {
            $subs->cancel();

            Log::info('[Subscription] Canceled', ['user_id' => $user->id, 'subs_id' => $id]);

            $this->sendCancellationMails($user);

            return redirect()->back()->with('success', 'Votre abonnement a été résilié. Vous conservez l\'accès jusqu\'à la fin de la période payée.');

        } catch (\Throwable $e) {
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


        if (! $subs->onGracePeriod()) {
            return redirect()->back()->withErrors(['error' => 'Cet abonnement ne peut pas être repris (période de grâce expirée).']);
        }

        try {
            $subs->resume();

            Log::info('[Subscription] Resumed', ['user_id' => $user->id, 'subs_id' => $id]);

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
    // ──────────────────────────────────────────────��──────────────────
    //  Private helpers
    // ─────────────────────────────────────────────────────────────────

    private function sendCancellationMails($user): void
    {
        try {
            $mailInfo = $this->buildMailInfo($user);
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
