<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Email the admins when something goes wrong on the site (security or
 * payment problem, server error). Each kind of alert is sent at most once
 * an hour, and a failure to send never breaks the page that raised it.
 */
class SiteAlert
{
    public static function send(string $key, string $subject, array $lines = [], int $everyMinutes = 60): void
    {
        try {
            if (! Cache::add('site-alert:'.md5($key), 1, now()->addMinutes($everyMinutes))) {
                return; // already sent recently
            }

            $to = config('mail.admin_address')
                ?: User::where('role_id', 1)->pluck('email')->filter()->all();
            if (empty($to)) {
                return;
            }

            $mail = (new MailMessage)
                ->subject('[Alerte site] '.$subject)
                ->greeting('Bonjour '.config('mail.admin_name', 'Saïda').',')
                ->line($subject);
            foreach ($lines as $line) {
                $mail->line($line);
            }
            $mail->line('Heure : '.now()->timezone('Europe/Paris')->format('d/m/Y H:i').' · Site : '.config('app.url'))
                ->line('Vous ne recevrez pas d\'autre alerte de ce type pendant '.$everyMinutes.' minutes.')
                ->action('Ouvrir l\'administration', url('/admin'));

            Mail::to($to)->send(new \App\Mail\RenderedEmail('[Alerte site] '.$subject, (string) $mail->render()));
        } catch (\Throwable $e) {
            Log::warning('[SiteAlert] could not send', ['key' => $key, 'error' => $e->getMessage()]);
        }
    }
}
