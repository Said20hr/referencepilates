<?php

namespace App\Http\Controllers;

use App\Mail\AdminStartTrail;
use App\Mail\startFreeTrial;
use App\Models\Plan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Laravel\Cashier\Exceptions\IncompletePayment;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(): View|RedirectResponse
    {
        $user  = auth()->user();
        $plans = Plan::all();

        if ($user->vip && $user->vip > Carbon::parse($user->created_at)->diffInDays(Carbon::now())) {
            return redirect()->route('dashboard.courses.index');
        }

        return view('subscriptions.Checkout', [
            'intent'    => $user->createSetupIntent(),
            'plans'     => $plans,
            'firstPlan' => $plans->first(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'string', 'starts_with:pm_'],
            'plans'          => ['nullable', 'integer', 'exists:plans,id'],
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

        if ($user->subscribed($plan->stripe_name) && !$user->subscription($plan->stripe_name)->ended()) {
            Log::info('[Checkout] User already subscribed, redirecting', [
                'user_id' => $user->id,
            ]);
            return redirect()->route('dashboard.courses.index');
        }

        try {
            $builder = $user->newSubscription($plan->stripe_name, $plan->stripe_id);

            if (!$user->trial_used) {
                Log::info('[Checkout] Applying 14-day trial', ['user_id' => $user->id]);
                $builder->trialDays(14);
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

            if (!$user->trial_used) {
                $user->forceFill(['trial_used' => 1])->save();
                Log::info('[Checkout] Marked trial_used = 1', ['user_id' => $user->id]);
            }

            if ($user->trial_used && $subscription->onTrial()) {
                $subscription->forceFill(['trial_ends_at' => Carbon::now()])->save();
                Log::info('[Checkout] Skipped trial, set trial_ends_at to now', ['user_id' => $user->id]);
            }

            $this->sendSubscriptionEmails($user, $admin, $plan);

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
                [$e->payment->id, 'redirect' => route('dashboard.courses.index')]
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

            return redirect()->route('checkout.index')
                ->withErrors(['payment' => $e->getMessage()]);

        } catch (\Stripe\Exception\AuthenticationException $e) {
            Log::critical('[Checkout] Stripe AuthenticationException — check STRIPE_SECRET in .env', [
                'message' => $e->getMessage(),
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
        if (session()->has('success_message')) {
            return redirect()->route('dashboard.courses.index');
        }

        return view('subscriptions.thankyou');
    }

    private function sendSubscriptionEmails(User $user, ?User $admin, Plan $plan): void
    {
        $mailInfo = [
            'name'           => $user->name,
            'firstName'      => $user->firstName,
            'lastName'       => $user->lastName,
            'email'          => $user->email,
            'planName'       => $plan->name,
            'adminName'      => $admin?->name,
            'adminFirstName' => $admin?->firstName,
            'adminLastName'  => $admin?->lastName,
            'adminEmail'     => $admin?->email,
        ];

        try {
            Mail::to($user->email)->queue(new startFreeTrial($mailInfo));

            if ($admin) {
                Mail::to($admin->email)->queue(new AdminStartTrail($mailInfo));
            }
        } catch (\Exception $e) {
            Log::warning('[Checkout] Subscription email failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function validateCoupon(Request $request): \Illuminate\Http\JsonResponse
    {
        $code = strtoupper(trim($request->input('code', '')));

        if (empty($code)) {
            return response()->json([
                'valid'   => false,
                'message' => 'Veuillez saisir un code promo.',
            ], 422);
        }

        $coupons = [
            'PILATES14' => [
                'name'           => 'Bienvenue chez Référence Pilates !',
                'type'           => 'percent',
                'value'          => 100,
                'discount_label' => '−100%',
            ],
            'WELCOME50' => [
                'name'           => '50% de réduction sur le premier mois',
                'type'           => 'percent',
                'value'          => 50,
                'discount_label' => '−50%',
            ],
            'SUMMER10' => [
                'name'           => '10€ de réduction',
                'type'           => 'fixed',
                'value'          => 10,
                'discount_label' => '−10,00€',
            ],
            'VIP2024' => [
                'name'           => 'Accès VIP — 3 mois offerts',
                'type'           => 'months',
                'value'          => 3,
                'discount_label' => '3 mois offerts',
            ],
        ];

        if (!array_key_exists($code, $coupons)) {
            return response()->json([
                'valid'   => false,
                'message' => 'Ce code promo est invalide ou a expiré.',
            ], 422);
        }

        $coupon = $coupons[$code];

        return response()->json([
            'valid'          => true,
            'code'           => $code,
            'name'           => $coupon['name'],
            'type'           => $coupon['type'],
            'value'          => $coupon['value'],
            'discount_label' => $coupon['discount_label'],
        ]);
    }
}
