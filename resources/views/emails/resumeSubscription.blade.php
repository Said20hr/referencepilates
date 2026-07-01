@component('mail::message')
    # Bonjour {{ $mailInfo['firstName'] }},

    Vous venez de reprendre votre abonnement à notre méthode Pilates, et nous sommes très heureux de vous retrouver parmi nous !

    Sachez que nous ne vous avons pas oublié et que notre plateforme est de nouveau à votre disposition, avec de nombreux cours et conseils pour faciliter votre progression.

    Nous restons à votre disposition si vous avez la moindre question.

    L’équipe {{ config('app.name') }}
@endcomponent
