@component('mail::message')
<p>Hello {{ $mailInfo['firstName'] }},

 Vous venez de reprendre votre abonnement à notre méthode Pilâtes et nous sommes très heureux que vous soyez de retour parmi nous !

  Sachez que nous ne vous avons pas oublié et que notre plateforme est de nouveau à votre  disposition avec son lot de cours et de bons conseils pour faciliter votre progression dans cette pratique.

  Nous restons à votre disposition si vous avez la moindre question.

  L’équipe {{ config('app.name') }}</p>
@endcomponent