@component('mail::message')
# Bonjour {{ $mailInfo['lastName'] ?: $mailInfo['firstName'] }},

Votre période d’essai de **{{ \App\Models\Plan::TRIAL_DAYS }} jours** vient de commencer, et nous sommes ravis de vous compter parmi nos membres !

Notre méthode Pilates, dispensée par des professeurs certifiés, n’aura plus aucun secret pour vous. Elle vous permettra de renforcer votre musculature tout en améliorant votre souplesse et votre posture.

Une pratique reconnue pour un bien-être au quotidien !

Profitez-en dès maintenant pour découvrir toutes nos vidéos.

@component('mail::button', ['url' => route('dashboard.courses.index')])
Voir les vidéos
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
