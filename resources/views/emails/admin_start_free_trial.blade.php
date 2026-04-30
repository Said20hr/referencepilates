@component('mail::message')
<div class="text-center">
    <p>Bonjour {{ $mailInfo['adminFirstName'] }},

        Nous avons le plaisir de t'informer qu’un nouveau client ({{ $mailInfo['firstName'] }}, {{
        $mailInfo['lastName'] }}, {{ $mailInfo['email'] }}) vient de commencer la
        période
        d’essai gratuite.

        <!-- Il s’agit alors de l’inscrire sur la plateforme. -->

        Merci, nous restons disponibles pour tout renseignement complémentaire.

        L’équipe {{ config('app.name') }}</p>
</div>

@endcomponent