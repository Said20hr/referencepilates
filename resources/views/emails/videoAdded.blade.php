@component('mail::message')
# Bonjour {{ $mailInfo['firstName'] }},

Nous avons le plaisir de vous annoncer qu’une nouvelle vidéo vient tout juste d’être ajoutée sur votre espace client.

Nous espérons qu’elle vous plaira et qu’elle contribuera à votre progression dans la méthode Pilates.

@component('mail::button', ['url' => route('dashboard.courses.index')])
Voir la nouvelle vidéo
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
