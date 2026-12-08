@component('mail::message')
# Bonjour {{ $mailInfo['firstName'] }},

La date de fin de votre période d’essai est prévue le (date).

Souhaitez-vous rester avec nous pour en apprendre davantage sur la méthode Pilates et continuer à progresser aux côtés de professeurs passionnés ?

Aucun problème ! Votre abonnement continue, et nous vous confirmons dès à présent votre inscription sur notre plateforme.

Vous pourrez ainsi approfondir la méthode Pilates tout en bénéficiant de conseils personnalisés contribuant au bien-être de votre corps et de votre esprit.

Nous restons à votre disposition pour tout renseignement complémentaire.

@component('mail::button', ['url' => route('dashboard.courses.index')])
Voir les vidéos
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
