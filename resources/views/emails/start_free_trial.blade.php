@component('mail::message')
    # Bonjour {{ $mailInfo['firstName'] }},

    Votre période d’essai de **14 jours** vient de commencer, et nous sommes ravis de vous compter parmi nos membres !

    Notre méthode Pilates, dispensée par des professeurs certifiés, n’aura plus aucun secret pour vous. Elle vous permettra de renforcer votre musculature tout en améliorant votre souplesse et votre posture.

    Une pratique reconnue pour un bien-être au quotidien !

    Profitez-en dès maintenant pour découvrir toutes nos vidéos.

    L’équipe {{ config('app.name') }}
@endcomponent
