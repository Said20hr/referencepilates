<?php

namespace App\Http\Controllers;

use App\Mail\AdminStartTrail;
use App\Mail\StartFreeTrial;
use App\Models\Plan;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\StripeActionFailed;
use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Exceptions\IncompletePayment;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // No 'verified' here: a new member can pay right after signing up.
        $this->middleware(['auth']);
    }

    public function index(): View|RedirectResponse
    {
        $user  = auth()->user();
        $plans = Plan::all();

        if ($user->vipDaysLeft() > 0) {
            return redirect()->route('dashboard.courses.index');
        }

        $subscription = $user->currentSubscription();
        $state        = $subscription ? SubscriptionState::of($subscription) : null;
        $canSubscribe = ! in_array($state, [SubscriptionState::MANUAL, ...SubscriptionState::OPEN_IN_STRIPE], true);

        try {
            $intent = $canSubscribe ? $user->createSetupIntent() : null;
        } catch (\Exception $e) {
            Log::error('[Checkout] Could not prepare the payment form', ['user_id' => $user->id, 'message' => $e->getMessage()]);

            return redirect()->route('dashboard.billing.index')
                ->withErrors(['payment' => 'Le paiement est momentanément indisponible. Veuillez réessayer dans quelques minutes.']);
        }

        return view('subscriptions.checkout', [
            'intent'       => $intent,
            'plans'        => $plans,
            'firstPlan'    => $plans->first(),
            'subscription' => $subscription,
            'state'        => $state,
            'canSubscribe' => $canSubscribe,
            'givesTrial'   => $user->canHaveTrial(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'string', 'starts_with:pm_'],
            'plans'          => ['nullable', 'integer', 'exists:plans,id'],
            'coupon'         => ['nullable', 'string', 'max:64'],
        ]);

        $user  = auth()->user();
        $plan  = $request->filled('plans')
            ? Plan::findOrFail($request->plans)
            : Plan::firstOrFail();
        $admin = User::where('role_id', 1)->first();

        Log::info('[Checkout] Store started', [
            'user_id'        => $user->id,
            'user_email'     => $user->email,
            'plan_id'        => $plan->id,
            'plan_name'      => $plan->name,
            'stripe_name'    => $plan->stripe_name,
            'stripe_id'      => $plan->stripe_id,
            'payment_method' => $request->payment_method,
            'trial_used'     => $user->trial_used,
        ]);

        // A double click must not create two subscriptions.
        $lock = Cache::lock('checkout_'.$user->id, 90);
        if (! $lock->get()) {
            return redirect()->route('dashboard.billing.index')
                ->withErrors(['payment' => 'Votre inscription est déjà en cours. Actualisez cette page dans quelques instants.']);
        }

        try {
            return $this->alreadySubscribed($user) ?? $this->subscribe($request, $user, $plan, $admin);
        } finally {
            $lock->release();
        }
    }

    /** Where to send a member who already has a subscription Stripe can charge, or null when they can subscribe. */
    private function alreadySubscribed(User $user): ?RedirectResponse
    {
        $service = app(StripeSubscriptions::class);

        foreach ($user->subscriptions()->get() as $sub) {
            // A first payment left unconfirmed could still go through later: close it before starting again.
            if (SubscriptionState::of($sub) === SubscriptionState::INCOMPLETE) {
                $service->refresh($sub);

                if (SubscriptionState::of($sub) === SubscriptionState::INCOMPLETE) {
                    try {
                        $service->endNow($sub);
                    } catch (StripeActionFailed) {
                        return redirect()->route('checkout.index')
                            ->withErrors(['payment' => 'Un paiement précédent est encore en attente. Veuillez réessayer dans quelques minutes.']);
                    }
                }
            }

            if (SubscriptionState::isOpenInStripe($sub)) {
                Log::info('[Checkout] User already subscribed, redirecting', ['user_id' => $user->id]);

                return match (SubscriptionState::of($sub)) {
                    SubscriptionState::PAST_DUE, SubscriptionState::UNPAID => redirect()->route('dashboard.billing.index')
                        ->withErrors(['payment' => 'Vous avez déjà un abonnement. Mettez à jour votre carte pour régler le paiement en attente.']),
                    SubscriptionState::GRACE => redirect()->route('dashboard.billing.index')
                        ->withErrors(['payment' => 'Votre abonnement est encore en cours. Vous pouvez le reprendre ici, sans payer deux fois.']),
                    default => redirect()->route('dashboard.courses.index'),
                };
            }
        }

        return null;
    }

    private function subscribe(Request $request, User $user, Plan $plan, ?User $admin): RedirectResponse
    {
        try {
            $builder = $user->newSubscription($plan->stripe_name, $plan->stripe_id);
            $givesTrial = $user->canHaveTrial();

            if ($givesTrial) {
                Log::info('[Checkout] Applying the free trial', ['user_id' => $user->id, 'days' => Plan::TRIAL_DAYS]);
                $builder->trialDays(Plan::TRIAL_DAYS);
            }

            // Apply the promo code the member entered, if Stripe knows it.
            if ($request->filled('coupon')) {
                $promotionCode = $this->findPromotionCode($request->coupon);

                if (! $promotionCode) {
                    return redirect()->route('checkout.index')
                        ->withErrors(['payment' => 'Ce code promo est invalide ou a expiré.']);
                }

                $builder->withPromotionCode($promotionCode->id);
            }

            Log::info('[Checkout] Calling Stripe newSubscription->create()', [
                'user_id'              => $user->id,
                'stripe_customer_id'   => $user->stripe_id,
                'payment_method'       => $request->payment_method,
            ]);

            $subscription = $builder->create($request->payment_method);

            Log::info('[Checkout] Subscription created successfully', [
                'user_id'         => $user->id,
                'subscription_id' => $subscription->id,
                'stripe_status'   => $subscription->stripe_status,
                'trial_ends_at'   => $subscription->trial_ends_at,
            ]);

            if ($givesTrial) {
                $user->forceFill(['trial_used' => 1])->save();
                Log::info('[Checkout] Marked trial_used = 1', ['user_id' => $user->id]);
            }

            // Without a trial, the emails go out when Stripe confirms the payment (webhook).
            if ($givesTrial) {
                $this->sendSubscriptionEmails($user, $admin, $plan);
            }

            return redirect()->route('thank.you')->with(
                'success_message',
                ['subscription' => $subscription]
            );

        } catch (IncompletePayment $e) {
            Log::warning('[Checkout] IncompletePayment — 3DS required', [
                'user_id'    => $user->id,
                'payment_id' => $e->payment->id,
                'message'    => $e->getMessage(),
            ]);

            return redirect()->route(
                'cashier.payment',
                // The billing page asks Stripe whether the payment is confirmed.
                [$e->payment->id, 'redirect' => route('dashboard.billing.index')]
            );

        } catch (\Stripe\Exception\CardException $e) {
            Log::error('[Checkout] Stripe CardException', [
                'user_id'      => $user->id,
                'stripe_code'  => $e->getStripeCode(),
                'decline_code' => $e->getDeclineCode(),
                'message'      => $e->getMessage(),
            ]);

            return redirect()->route('checkout.index')
                ->withErrors(['payment' => $e->getMessage()]);

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            Log::error('[Checkout] Stripe InvalidRequestException', [
                'user_id'  => $user->id,
                'param'    => $e->getStripeParam(),
                'message'  => $e->getMessage(),
            ]);
            \App\Support\SiteAlert::send('checkout-invalid:'.$e->getStripeParam(), 'Un paiement a échoué à cause des réglages Stripe', [
                'Message Stripe : '.$e->getMessage(),
                'Membre : '.$user->email,
                'Vérifiez la formule (identifiant de prix Stripe) et les clés dans Paramètres Stripe.',
            ]);

            return redirect()->route('checkout.index')
                ->withErrors(['payment' => $e->getMessage()]);

        } catch (\Stripe\Exception\AuthenticationException $e) {
            Log::critical('[Checkout] Stripe AuthenticationException — check STRIPE_SECRET in .env', [
                'message' => $e->getMessage(),
            ]);
            \App\Support\SiteAlert::send('checkout-auth', 'Les clés Stripe du site sont refusées', [
                'Aucun membre ne peut payer tant que ce n\'est pas réglé.',
                'Vérifiez la clé secrète dans Paramètres Stripe.',
            ]);

            return redirect()->route('checkout.index')
                ->withErrors(['payment' => 'Erreur de configuration du paiement. Contactez le support.']);

        } catch (\Exception $e) {
            Log::error('[Checkout] Unexpected exception', [
                'user_id'   => $user->id,
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => $e->getTraceAsString(),
            ]);

            return redirect()->route('checkout.index')
                ->withErrors(['payment' => 'Un problème est survenu lors du paiement. Veuillez réessayer.']);
        }
    }

    public function thankYou(): View|RedirectResponse
    {
        // Only reachable right after a successful checkout.
        if (! session()->has('success_message')) {
            return redirect()->route('dashboard.courses.index');
        }

        $subscription = session('success_message')['subscription'] ?? null;

        return view('subscriptions.thankyou', ['hasTrial' => ! $subscription || $subscription->onTrial()]);
    }

    private function sendSubscriptionEmails(User $user, ?User $admin, Plan $plan): void
    {
        $mailInfo = [
            'name'           => $user->name,
            'firstName'      => $user->firstName,
            'lastName'       => $user->lastName,
            'email'          => $user->email,
            'planName'       => $plan->name,
            'adminName'      => config('mail.admin_name', 'Saïda'),
            'adminFirstName' => config('mail.admin_name', 'Saïda'),
            'adminLastName'  => $admin?->lastName,
            'adminEmail'     => config('mail.admin_address') ?: $admin?->email,
        ];

        try {
            Mail::to($user->email)->queue(new StartFreeTrial($mailInfo));

            if ($mailInfo['adminEmail']) {
                Mail::to($mailInfo['adminEmail'])->queue(new AdminStartTrail($mailInfo));
            }
        } catch (\Exception $e) {
            Log::warning('[Checkout] Subscription email failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Checks a promo code against the promotion codes set up in Stripe,
     * so the discount shown at checkout is the one actually applied.
     */
    public function validateCoupon(Request $request): \Illuminate\Http\JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code', '')));

        if ($code === '') {
            return response()->json([
                'valid'   => false,
                'message' => 'Veuillez saisir un code promo.',
            ], 422);
        }

        $promotionCode = $this->findPromotionCode($code);

        if (! $promotionCode) {
            return response()->json([
                'valid'   => false,
                'message' => 'Ce code promo est invalide ou a expiré.',
            ], 422);
        }

        $coupon = $promotionCode->coupon;
        $local  = PromoCode::where('code', $code)->first();

        return response()->json([
            'valid'          => true,
            'code'           => $code,
            'name'           => $local?->name ?: ($coupon->name ?: 'Code promo appliqué !'),
            'discount_label' => $local ? $local->summary() : $this->discountLabel($coupon),
        ]);
    }

    private function findPromotionCode(string $code): ?\Stripe\PromotionCode
    {
        $local = PromoCode::where('code', strtoupper(trim($code)))->first();

        if ($local && ! $local->isUsable()) {
            return null;
        }

        try {
            $codes = Cashier::stripe()->promotionCodes->all([
                'code'   => strtoupper(trim($code)),
                'active' => true,
                'limit'  => 1,
            ]);

            return $codes->data[0] ?? null;
        } catch (\Exception $e) {
            Log::warning('[Checkout] Promo code lookup failed', ['message' => $e->getMessage()]);

            return null;
        }
    }

    private function discountLabel(\Stripe\Coupon $coupon): string
    {
        $amount = $coupon->percent_off
            ? '−'.rtrim(rtrim(number_format($coupon->percent_off, 2, ',', ''), '0'), ',').'%'
            : '−'.number_format(($coupon->amount_off ?? 0) / 100, 2, ',', ' ').'€';

        return match ($coupon->duration) {
            'repeating' => $amount.' pendant '.$coupon->duration_in_months.' mois',
            'once'      => $amount.' sur le premier paiement',
            default     => $amount,
        };
    }
}
