@component('mail::message')
    # Bonjour {{ $mailInfo['firstName'] }},

    Nous avons le plaisir de vous annoncer qu’une nouvelle vidéo vient tout juste d’être ajoutée sur votre espace client.

    Nous espérons qu’elle vous plaira et qu’elle contribuera à votre progression dans la méthode Pilates.

    L’équipe {{ config('app.name') }}
@endcomponent
