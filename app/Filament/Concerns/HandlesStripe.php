<?php

namespace App\Filament\Concerns;

use App\Services\StripeActionFailed;
use Filament\Notifications\Notification;

/** Runs an admin action that needs Stripe's agreement and explains a refusal. */
trait HandlesStripe
{
    /** True when it went through. False when Stripe did not confirm: nothing was changed. */
    protected static function tryStripe(callable $action, string $refusedTitle): bool
    {
        try {
            $action();

            return true;
        } catch (StripeActionFailed $e) {
            Notification::make()
                ->danger()
                ->persistent()
                ->title($refusedTitle)
                ->body('Stripe n\'a pas confirmé, donc rien n\'a été modifié sur le site. Réessayez dans quelques minutes. Détail : '.$e->getMessage())
                ->send();

            return false;
        }
    }
}
