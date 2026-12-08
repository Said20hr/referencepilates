@component('mail::message')
# Bonjour {{ $mailInfo['adminFirstName'] }},

Nous avons le plaisir de vous informer qu’un nouveau client {{ $mailInfo['firstName'] }} {{ $mailInfo['lastName'] }} ({{ $mailInfo['email'] }}) vient de débuter sa période d’essai gratuite.

Merci, nous restons disponibles pour tout renseignement complémentaire.

@component('mail::button', ['url' => url('/admin')])
Ouvrir l’administration
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
