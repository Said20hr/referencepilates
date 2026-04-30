@component('mail::message')
<div class="text-center">
    <p>
        Hello {{$mailInfo['firstName']}},

        votre période d’essai de 14 jours vient de commencer et sachez que nous sommes ravis de pouvoir vous compter parmi nos membres !
        
Notre méthode Pilates, dispensée par des professeurs certifiés, n’aura plus aucun secret pour vous, vous permettant à la fois de renforcer votre musculature et d’améliorer à la fois votre souplesse ainsi que votre posture.
Une pratique reconnue pour un bien-être au quotidien !

        Profitez-en, sans plus attendre, pour découvrir toutes nos vidéos.

        L’équipe {{ config('app.name') }}
    </p>
</div>


@endcomponent