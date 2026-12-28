<?php

namespace App\Actions\Jetstream;

use App\Services\StripeActionFailed;
use App\Services\StripeSubscriptions;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Delete the given user.
     *
     * @param  mixed  $user
     * @return void
     */
    public function delete($user)
    {
        // Stripe first: if it doesn't confirm, the account stays complete and the member is told.
        try {
            app(StripeSubscriptions::class)->endAllFor($user);
        } catch (StripeActionFailed) {
            throw ValidationException::withMessages([
                'password' => ['Votre abonnement n\'a pas pu être arrêté, donc votre compte n\'a pas été supprimé. Réessayez dans quelques minutes ou contactez-nous.'],
            ]);
        }

        $user->deleteProfilePhoto();
        $user->tokens->each->delete();
        $user->delete();
    }
}
