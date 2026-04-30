<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\AdminResumeSubscription;
use App\Mail\AdminSubsCanceled;
use App\Mail\ResumeSubscription;
use App\Mail\SubsSuccess;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\SubsCanceled;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class Subscription extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth', 'checkout']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function destroy($plan)
    {
        //
    }

    /**
     * @param $plan
     * @return void
     */
    public function cancel($id)
    {
        $user = auth()->user();
        $admin = User::where('role_id', 1)->first();
        $plan = Plan::first();
        $subs = \App\Models\Subscription::find($id);
        if ($subs->name == $plan->stripe_name) {
            $user->subscription($plan->stripe_name)->cancel();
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
            Mail::to($user->email)->send(new SubsCanceled($mailInfo));
            Mail::send(new AdminSubsCanceled($mailInfo));

            return redirect()->back()->with('success_message', 'Great');
        }
    }
    /**
     * @param $plan
     * @return void
     */
    public function cancelPaypal($plan)
    {
        $gateway =  new \Braintree\Gateway([
            'environment' => env('BRAINTREE_ENVIRONMENT'),
            'merchantId' => env("BRAINTREE_MERCHANT_ID"),
            'publicKey' => env("BRAINTREE_PUBLIC_KEY"),
            'privateKey' => env("BRAINTREE_PRIVATE_KEY")
        ]);
        // get subscription plan
        $subscription = auth()->user()->braintreeSubscription($plan);
        // cancel from braintree
        try {
            $gateway->subscription()->cancel($subscription->braintree_id);
        } catch (Braintree\Result\Error $e) {
            $e->getMessage();
        }
        // cancel in subscription

        $result = $subscription->braintreeCancel();
        $mailInfo = [
            'name' =>   auth()->user()->name,
            'email' =>  auth()->user()->email,
        ];

        return redirect()->back()->with('success_message', 'Great');
    }


    /**
     * @param $plan
     * @return void
     */
    public function resume($id)
    {
        $user = auth()->user();
        $admin = User::where('role_id', 1)->first();
        $plan = Plan::first();
        $subs = \App\Models\Subscription::find($id);
        if ($subs->name == $plan->stripe_name) {
            if ($subs->onGracePeriod()) {
                $user->subscription($plan->stripe_name)->resume();
                $mailInfo = [
                    'name' => $user->name,
                    'firstName' => $user->firstName,
                    'lastName' => $user->lastName,
                    'email' => $user->email,
                    'adminName' => $admin->name,
                    'adminFirstName' => $admin->firstName,
                    'adminLastName' => $admin->lastName,
                    'adminEmail' => $admin->email,
                ];
                Mail::to($user->email)->send(new ResumeSubscription($mailInfo));
                Mail::send(new AdminResumeSubscription($mailInfo));
                return redirect()->back()->with('success_message');
            }
        }
    }
}
