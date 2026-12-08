@component('mail::message')
# Nouvelle question d'un membre

**{{ $mailInfo['name'] }}** ({{ $mailInfo['email'] }}) a posé une question que l'assistant n'a pas pu résoudre.

**Sujet :** {{ $mailInfo['subject'] }}

@component('mail::panel')
{{ $mailInfo['question'] }}
@endcomponent

@component('mail::button', ['url' => url('/admin/member-messages')])
Répondre dans l'administration
@endcomponent

Votre réponse sera envoyée au membre par email et visible dans son espace.
@endcomponent
