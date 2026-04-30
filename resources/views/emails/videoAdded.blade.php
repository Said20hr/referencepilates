@component('mail::message')

<p>Hello {{ $mailInfo['firstName'] }},

  Nous avons le plaisir de vous annoncer qu’une nouvelle vidéo vient tout juste d’être ajoutée sur votre espace client.

  Nous espérons que celle-ci vous plaira et continuera de participer à votre belle avancée de la méthode Pilates.

  L’équipe {{ config('app.name') }}</p>

@endcomponent