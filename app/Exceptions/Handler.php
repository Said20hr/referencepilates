<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // Email the admins about real server errors on the live site
            // (at most once an hour for the same error).
            if (! app()->environment('production')) {
                return;
            }
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                || $e instanceof \Illuminate\Validation\ValidationException
                || $e instanceof \Illuminate\Auth\AuthenticationException
                || $e instanceof \Illuminate\Session\TokenMismatchException
                || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return;
            }

            \App\Support\SiteAlert::send(
                'error:'.get_class($e).':'.$e->getFile().':'.$e->getLine(),
                'Erreur sur le site : '.\Illuminate\Support\Str::limit($e->getMessage() ?: class_basename($e), 120),
                [
                    'Type : '.class_basename($e),
                    'Fichier : '.str_replace(base_path().'/', '', $e->getFile()).' ligne '.$e->getLine(),
                    'Adresse : '.(app()->runningInConsole() ? 'tâche planifiée / commande' : request()->fullUrl()),
                    'Le détail complet est dans storage/logs.',
                ],
            );
        });

        // Stripe webhook refused: wrong signing secret, or someone forging payment events.
        // (HTTP errors are never "reported", so this hooks into rendering and
        // returns null to let Laravel answer as usual.)
        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e, $request) {
            if ($request->is('stripe/*')) {
                \App\Support\SiteAlert::send('stripe-webhook-denied', 'Un appel Stripe (webhook) a été refusé', [
                    'La signature du webhook ne correspond pas. Soit la clé de signature du webhook (STRIPE_WEBHOOK_SECRET) est fausse, soit quelqu\'un essaie d\'envoyer de faux événements de paiement.',
                    'Tant que ce n\'est pas réglé, les paiements ne sont pas mis à jour sur le site.',
                    'Adresse IP : '.$request->ip(),
                ]);
            }

            return null;
        });
    }
}
