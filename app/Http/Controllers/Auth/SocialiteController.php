<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /*
       |--------------------------------------------------------------------------
       | Login Controller
       |--------------------------------------------------------------------------
       |
       | This controller handles authenticating users for the application and
       | redirecting them to your home screen. The controller uses a trait
       | to conveniently provide its functionality to your applications.
       |
       */
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    /**
     * @return mixed
     */
    public function redirectTo($provider)
    {
        if ($provider == 'facebook' || $provider == 'google')
        {
            return Socialite::driver($provider)->redirect();
        }
        else
        {
            return redirect()->back();
        }
    }
    /**
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /*
   * facebook callback
   */
    public function handleCallback($provider)
    {

        if (($provider == 'facebook' || $provider == 'google') && request()->has('code') && !request()->has('denied'))
        {
            try
            {
                $user = Socialite::driver($provider)->stateless()->user();
                $this->_registerOrLoginUser($user,$provider);
            }
            catch (GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $result =  $response->getBody();
                dd($e->getMessage());
            }
            catch (Exception $e )
            {
                dd($e->getMessage());
            }
            return redirect()->route('dashboard.index');
        }
        else
        {
            return redirect()->route('register');
        }

    }
    protected function _registerOrLoginUser($data,$provider)
    {

        $user = User::where('email', '=', $data->email)->first();
        if (!$user) {
            $user =  User::create([
                'firstName' => array_key_exists('given_name',$data->user) ? $data->user['given_name']: $data->user['name'],
                'lastName' => array_key_exists('family_name',$data->user) ? $data->user['family_name'] : '',
                'name' => array_key_exists('name',$data->user) ? $data->user['name'] : '',
                'email_verified_at' => array_key_exists('email_verified',$data->user) ? now() : null,
                'email' => $data->user['email'],
                'social_id' => $data->id,
                'social_type' => $provider,
                'password' =>Hash::make(rand(1,10000)),
            ]);
            Auth::login($user);
        }
        Auth::login($user);
    }
}
