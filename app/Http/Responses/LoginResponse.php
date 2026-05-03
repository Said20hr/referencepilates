<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * @param  $request
     * @return mixed
     */
    public function toResponse($request)
    {
        if(auth()->user()->role_id == 1)
        {
            return redirect()->intended('/admin');
        }
        if(auth()->user()->role_id == 2)
        {
            return redirect()->intended('/mon-espace');
        }






    }
}
