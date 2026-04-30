@component('mail::message')

<p>
  Hello {{ $mailInfo['firstName'] ? $mailInfo['firstName'] : '' }},

  Bienvenue dans la newsletter de référence Pilâtes !

  Nous sommes ravis que vous ayez rejoint notre club privé référence Pilâtes !

  En vous inscrivant à notre newsletter, vous serez alors au courant des dernières nouveautés de notre plateforme et ce, en
  avant-première.

  L’occasion d’être informé de nos évolutions, de nos mises à jour mais aussi des dernières tendances Pilâtes !

  Bienvenue à vous et à très bientôt !

  L’équipe {{ config('app.name') }}</p>
@endcomponent