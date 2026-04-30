<?php

namespace App\Livewire;

use App\Mail\NewsletterJoined;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class Newsletter extends Component
{
    public string $email     = '';
    public float  $formTime  = 0; // timestamp injected from frontend

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:newsletters,email',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email'    => 'Veuillez saisir une adresse email valide.',
            'email.unique'   => 'Cette adresse email est déjà inscrite à notre newsletter.',
        ];
    }

    public function submit()
    {
        // ── 1. Honeypot ──────────────────────────────────────────
        if (request()->filled('website')) {
            return;
        }

        // ── 2. Timing check — bots submit instantly (<3 seconds) ─
        if ($this->formTime && (microtime(true) - $this->formTime) < 3) {
            return;
        }

        // ── 3. Rate limiting — max 3 attempts per IP per 10 min ──
        $key = 'newsletter:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('email', 'Trop de tentatives. Veuillez réessayer dans quelques minutes.');
            return;
        }
        RateLimiter::hit($key, 600);

        // ── 4. Block disposable / throwaway email domains ─────────
        $disposableDomains = [
            'mailinator.com', 'guerrillamail.com', 'tempmail.com', 'throwam.com',
            'yopmail.com', 'sharklasers.com', 'trashmail.com', 'fakeinbox.com',
            'temp-mail.org', 'maildrop.cc', 'dispostable.com', 'spamgourmet.com',
        ];
        $domain = strtolower(substr(strrchr($this->email, '@'), 1));
        if (in_array($domain, $disposableDomains)) {
            $this->addError('email', 'Les adresses email temporaires ne sont pas acceptées.');
            return;
        }

        // ── 5. Validate ───────────────────────────────────────────
        $this->validate();

        // ── 6. Save ───────────────────────────────────────────────
        \App\Models\Newsletter::create([
            'email' => $this->email,
        ]);

        // ── 7. Send confirmation email ────────────────────────────
        $mailInfo = [];
        if (auth()->check()) {
            $user     = auth()->user();
            $mailInfo = [
                'name'      => $user->name,
                'firstName' => $user->firstName,
                'lastName'  => $user->lastName,
                'email'     => $user->email,
            ];
        }

        Mail::to($this->email)->send(new NewsletterJoined($mailInfo));

        // ── 8. Done ───────────────────────────────────────────────
        $this->email = '';
        session(['subscribed' => true]);
        $this->dispatch('subscribed');
    }

    public function render()
    {
        return view('livewire.newsletter');
    }
}
