<?php



namespace App\Http\Middleware;




use Closure;
use App\Models\Plan;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



class Paused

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

        if (Auth::check()) {
            $user = auth()->user();

            // Check if the user is an admin
            if ($user->role_id==1) {
                // Allow the admin to proceed without any restrictions
                return $next($request);
            }


            $subcount = $user->subs->count();
            $plan =  Plan::first();
            // echo 'test it here';
            // die;
            if ($user->subscribed($plan->stripe_name)) {
                return $next($request);
                // break;
            } else {
                return redirect()->route('dashboard.billing.index');
            }
            // dd($subcount);

            // if($subcount>0){

            //     foreach($user->subs as $subscription){

            //         // dd($subscription);

            //         if(!$subscription->status=='past_due' && !$subscription->onGracePeriod()){

            //             if((!is_null($subscription->ends_at) && Carbon::parse($subscription->ends_at)>Carbon::now()) || (!is_null($subscription->trial_ends_at) && Carbon::parse($subscription->trial_ends_at)>Carbon::now())){

            //                 return $next($request);

            //                 break;

            //             }

            //         }else{
            //             if((!is_null($subscription->ends_at) && Carbon::parse($subscription->ends_at)>Carbon::now()) || (!is_null($subscription->trial_ends_at) && Carbon::parse($subscription->trial_ends_at)>Carbon::now())){

            //                 return $next($request);

            //                 break;

            //             }

            //         }

            //     }

            //     return redirect()->route('dashboard.billing.index');

            // }

        } else {

            return abort(403);
        }

        return $next($request);
    }
}
