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
        if (! in_array($provider, ['facebook', 'google'], true) || ! request()->has('code') || request()->has('denied')) {
            return redirect()->route('login');
        }

        try {
            $user = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors(['email' => 'La connexion avec '.ucfirst($provider).' a échoué. Réessayez ou utilisez votre email et mot de passe.']);
        }

        if (! $user->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte '.ucfirst($provider).' ne partage pas d\'adresse email. Utilisez votre email et mot de passe.']);
        }

        $this->_registerOrLoginUser($user, $provider);

        return redirect()->intended(route('dashboard.dashboard'));
    }

    protected function _registerOrLoginUser($data,$provider)
    {

        $user = User::where('email', '=', $data->getEmail())->first();
        if (!$user) {
            $user =  User::create([
                'firstName' => array_key_exists('given_name',$data->user) ? $data->user['given_name']: $data->user['name'],
                'lastName' => array_key_exists('family_name',$data->user) ? $data->user['family_name'] : '',
                'name' => array_key_exists('name',$data->user) ? $data->user['name'] : '',
                'email_verified_at' => array_key_exists('email_verified',$data->user) ? now() : null,
                'email' => $data->getEmail(),
                'social_id' => $data->id,
                'social_type' => $provider,
                'password' => Hash::make(\Illuminate\Support\Str::random(40)),
            ]);
            Auth::login($user);
        }
        Auth::login($user);
    }
}
