@component('mail::message')
    # Bonjour {{ $mailInfo['firstName'] ?? '' }},

    Bienvenue dans la newsletter de référence Pilates !

    Nous sommes ravis que vous ayez rejoint notre club privé référence Pilates.

    En vous inscrivant à notre newsletter, vous serez informé en avant-première des dernières nouveautés de notre plateforme.

    L’occasion de découvrir nos évolutions, nos mises à jour, ainsi que les dernières tendances Pilates !

    Bienvenue à vous et à très bientôt !

    L’équipe {{ config('app.name') }}
@endcomponent
