<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\BraintreeSubscription;
use App\Models\Plan;
use App\Models\User;
use App\View\Components\layouts\auth;
use Illuminate\Http\Request;
use Laravel\Cashier\Subscription;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $user = auth()->user();
        // $plan =  Plan::first();
        //  $user = User::find(140);
        // if ($user->subscription($plan->stripe_name)->onTrial()) {
        //     echo 'trial';
        // }else if($user->subscription($plan->stripe_name)->cancelled()){
        //     echo 'cancled';

        // }else if ($user->subscribed($plan->stripe_name)) {
        //     echo 'success';
        // }else{
        //     echo 'fail';
        // }
        // die;
        $subscriptions = Subscription::where('user_id', auth()->user()->id)->get();
        $plan = Plan::first();

        // Loop through each subscription and check its status
        foreach ($subscriptions as $subscription) {
            // Output subscription object
            // print_r($subscription);
            $status = $subscription->stripe_status;
            $created_at = $subscription->created_at;
            $ends_at = $subscription->ends_at;
            $updated_at = $subscription->updated_at;
            $trial_ends_at = $subscription->trial_ends_at;
            $name = $subscription->name;
        }

        return view('client.subscription', compact('subscriptions', 'plan'));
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
    public function destroy($id)
    {
        //
    }
}
