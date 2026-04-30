<?php

namespace App\Http\Middleware;

use App\Models\Plan;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Checkout
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $plans = Plan::all();
        if (\Auth::check()  )
        {
                  
            if (Auth::user()->role_id == 1){
                return $next($request);
            }
            
            if (Auth::user()->role_id == 2)
            {    
                 
                 $user = auth()->user();
               
                if ($user->vip < (Carbon::parse($user->created_at)->diffInDays(Carbon::now())) || $user->vip==0  )
                {
                    $subcount=$user->subs->count();
                    $plan =  Plan::first();
                    // echo $user->subscribed($plan->stripe_name);
                    // die;
                    if ($user->subscribed($plan->stripe_name)) {
                        return $next($request);
        
                        // break;
                    }else{
                        return redirect()->route('checkout.index');
                    }
                    // dd($subcount);
                    // if($subcount>0){
                    //     foreach($user->subs as $subscription){
                    //         // dd($subscription);
                    //         if(!$subscription->status=='canceled'){
                    //             if((!is_null($subscription->ends_at) && Carbon::parse($subscription->ends_at)>Carbon::now()) || (!is_null($subscription->trial_ends_at) && Carbon::parse($subscription->trial_ends_at)>Carbon::now())){
                    //                 return $next($request);
                    //                 break;
                    //             }
                    //         }
                    //     }
                    //     return redirect()->route('checkout.index');
                    // }
                    
                
                    foreach ((object) $plans as $product)
                    {
                        if (! $user->is_Stripe_subscribed($product) && ! $user->is_BrainTree_subscribed($product->stripe_name) ) {
                            return redirect()->route('checkout.index');
                        }
                    }
                }

            }
        }
        else
        {
            return abort(403);
        }
        return $next($request);
    }
}
