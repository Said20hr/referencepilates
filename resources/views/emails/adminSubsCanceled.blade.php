@component('mail::message')
    # Bonjour {{ $mailInfo['adminFirstName'] }},

    {{ $mailInfo['firstName'] }} {{ $mailInfo['lastName'] }} ({{ $mailInfo['email'] }}) a annulé son abonnement sur notre plateforme Référence Pilates.

    Merci de bien vouloir procéder à sa désinscription de la plateforme.

    Nous restons à votre disposition pour tout renseignement complémentaire.

    L’équipe {{ config('app.name') }}
@endcomponent
