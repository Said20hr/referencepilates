<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Plan;
use App\Models\User;
use App\Mail\SubsSuccess;
use App\Mail\SubsCanceled;
use App\Exceptions\Ontrail;
use Braintree\Subscription;
use App\Mail\startFreeTrial;
use Illuminate\Http\Request;
use App\Mail\AdminStartTrail;
use Illuminate\Support\Facades\Mail;
use App\Models\BraintreeSubscription;
use App\View\Components\layouts\auth;
use Laravel\Cashier\SubscriptionItem;
use Laravel\Cashier\Exceptions\IncompletePayment;

class Checkout extends Controller
{

    /**
     * @var \Braintree\Gateway
     */

    protected \Braintree\Gateway $gateway;

    /**
     * @var
     */
    protected $user;

    /**
     *
     */
    protected $firstPlan;

    public function __construct()
    {
        $this->middleware('auth');
        /*  $this->gateway = new \Braintree\Gateway([
            'environment' => env('BRAINTREE_ENVIRONMENT'),
            'merchantId' => env("BRAINTREE_MERCHANT_ID"),
            'publicKey' => env("BRAINTREE_PUBLIC_KEY"),
            'privateKey' => env("BRAINTREE_PRIVATE_KEY")
        ]); */
        $this->user = auth()->user();
        $this->firstPlan = Plan::first();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth()->user();
        if($user->vip > (Carbon::parse($user->created_at)->diffInDays(Carbon::now())))
        {
            return redirect()->route('dashboard.courses.index');
        }
        $plans = Plan::all();

        // $clientToken = $this->gateway->clientToken()->generate();
        // dd(auth()->user()->createSetupIntent());
        return view(
            'subscriptions.Checkout',
            [
                'intent' => auth()->user()->createSetupIntent(),
                'plans' => $plans,
                'firstPlan' => $this->firstPlan,
                //     'clientToken' => $clientToken,
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function paypal(Request $request)
    {
        $this->validate($request, [
            'payment_method_nonce' => 'string|required',
        ]);

        if ($request->input('payment_method_nonce') != null) {
            $plans = $this->gateway->plan()->all();

            // create costumer
            $customer =  $this->createBraintreeCustomer($this->gateway);

            if ($customer->success) {
                // create payment methode
                $paymentMethod = $this->createPaymentMethode($this->gateway, $customer, $request);

                // subscribe on braintree

                $payment = $this->newSubscriptionToBraintree($this->gateway, $paymentMethod, $plans);
                if ($payment->success) {
                    // test if subscription already exist
                    // get subscription
                    // New subscription to braintree
                    $subscription = BraintreeSubscription::create([
                        'user_id' => auth()->user()->id,
                        'name' => $plans[0]->name,
                        'braintree_id' => $payment->subscription->id,
                        'status' => $payment->subscription->trialPeriod ? 'trialing' : 'active',
                        'braintree_plan' => $plans[0]->id,
                        'quantity' => 1,
                        'trial_ends_at' => Carbon::now()->addDays($payment->subscription->trialDuration),
                    ]);

                    return redirect()->route('thank.you')->with('success_message', ['subscription' => $subscription]);
                    return route('dashboard');
                }
            }
        } else {
            $clientToken = $this->gateway->clientToken()->generate();
            return redirect()->back()->withErrors('Erreur! Un problème est survenu lors du traitement de votre demande de paiement paypal')
                ->with(['token' => $clientToken]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $admin = User::where('role_id', 1)->first();
        $plan =  Plan::first();
        try {
            if (!$user->onTrial($plan->stripe_name) || !$request->user()->subscribed($plan->stripe_name)) {
                if($user->trial_used == 0){
                $subscription = $user->newSubscription($plan->stripe_name, $plan->stripe_id)
                    ->trialDays(14)
                    ->create($request->payment_method);                    
                    $user->trial_used = 1;
                    $user->save();
                }else{
                $subscription = $user->newSubscription($plan->stripe_name,$plan->stripe_id)
                // ->trialDays(0)
                    ->create($request->payment_method);
                    $subscription->trial_ends_at = Carbon::now();
                    $subscription->save();
                    // return $user;
                // $user->subscription($plan->stripe_name)->asStripeSubscription()->current_period_end;

                }

                $mailInfo = [
                    'name' =>   $user->name,
                    'firstName' =>   $user->firstName,
                    'lastName' =>   $user->lastName,
                    'email' =>  $user->email,
                    'adminName' =>   $admin->name,
                    'adminFirstName' =>   $admin->firstName,
                    'adminLastName' =>   $admin->lastName,
                    'adminEmail' =>  $admin->email,
                ];
                Mail::send(new AdminStartTrail($mailInfo));
                Mail::to($user->email)->send(new startFreeTrial($mailInfo));

                return redirect()->route('thank.you')->with(
                    'success_message',
                    ['subscription' => $subscription]
                );
            } else {
                return redirect()->route('dashboard.index');
            }
        } catch (IncompletePayment $exception) {
            return redirect()->route(
                'checkout.index',
                [$exception->payment->id, 'redirect' => route('home')]
            );
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function thankYou()
    {
        if (session()->has('success_message')) {
            return view('subscriptions.thankyou');
        } else {
            return redirect()->route('dashboard.courses.index');
        }
    }

    private function createBraintreeCustomer(\Braintree\Gateway $gateway): \Braintree\Result\Error|\Braintree\Result\Successful
    {
        return $gateway->customer()->create([
            'firstName' => auth()->user()->firstName,
            'lastName' => auth()->user()->lastname,
            'email' => auth()->user()->email,
        ]);
    }
    private function createPaymentMethode(\Braintree\Gateway $gateway, $customer, Request $request): \Braintree\Result\Error|\Braintree\Result\Successful
    {
        return  $gateway->paymentMethod()->create([
            'customerId' => $customer->customer->id,
            'paymentMethodNonce' => $request->input('payment_method_nonce')
        ]);
    }

    private function newSubscriptionToBraintree(\Braintree\Gateway $gateway, $paymentMethod, $plans): \Braintree\Result\Error|\Braintree\Result\Successful
    {
        if ($paymentMethod) {
            return $gateway->subscription()->create(
                [
                    'paymentMethodToken' => $paymentMethod->paymentMethod->token,
                    'planId' => $plans[0]->id,
                ]
            );
        } else {
            abort(400);
        }
    }
    /**
     * Create the Eloquent Subscription.
     *
     * @param  \Stripe\Subscription  $stripeSubscription
     * @return \Laravel\Cashier\Subscription
     */
    protected function braintreeNewcreateSubscription(StripeSubscription $stripeSubscription)
    {

        /** @var \Stripe\SubscriptionItem $item */
        foreach ($stripeSubscription->items as $item) {
            $item->items()->create([
                'stripe_id' => $item->id,
                'stripe_product' => $item->price->product,
                'stripe_price' => $item->price->id,
                'quantity' => $item->quantity ?? null,
            ]);
        }

        return $item;
    }
}
