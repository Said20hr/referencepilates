@component('mail::message')
# Bonjour {{ config('mail.admin_name', 'Saïda') }},

{{ $mailInfo['firstName'] }} {{ $mailInfo['lastName'] }} ({{ $mailInfo['email'] }}) a réintégré notre plateforme Référence Pilates.

Merci de bien vouloir procéder à la prolongation de son abonnement.

Nous restons à votre disposition pour tout renseignement complémentaire.

@component('mail::button', ['url' => url('/admin')])
Ouvrir l’administration
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
