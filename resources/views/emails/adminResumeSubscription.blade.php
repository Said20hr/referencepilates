@component('mail::message')
    # Bonjour {{ $mailInfo['adminFirstName'] }},

    {{ $mailInfo['firstName'] }} {{ $mailInfo['lastName'] }} ({{ $mailInfo['email'] }}) a réintégré notre plateforme Référence Pilates.

    Merci de bien vouloir procéder à la prolongation de son abonnement.

    Nous restons à votre disposition pour tout renseignement complémentaire.

    L’équipe {{ config('app.name') }}
@endcomponent
