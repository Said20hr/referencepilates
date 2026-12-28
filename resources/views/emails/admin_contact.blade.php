@component('mail::message')
# Bonjour {{ config('mail.admin_name', 'Saïda') }},

Nouveau message reçu depuis le formulaire de contact, le {{ now()->timezone('Europe/Paris')->format('d/m/Y à H:i') }}.

- **Nom :** {{ trim(($mailInfo['firstName'] ?? '').' '.($mailInfo['lastName'] ?? '')) ?: '—' }}
- **Email :** {{ $mailInfo['email'] }}
- **Téléphone :** {{ $mailInfo['phone'] ?: '—' }}
- **Sujet :** {{ $mailInfo['subject'] ?: '—' }}

@component('mail::panel')
{{ $mailInfo['question'] }}
@endcomponent

@component('mail::button', ['url' => url('/admin/member-messages')])
Répondre dans l'administration
@endcomponent

Vous pouvez aussi répondre directement à cet email : la réponse partira vers {{ $mailInfo['email'] }}.
@endcomponent
