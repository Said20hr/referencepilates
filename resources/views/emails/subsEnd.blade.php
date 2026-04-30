@component('mail::message')
<p>Hello {{ $mailInfo['firstName'] }},

  La date de la fin de votre période d’essai se termine le (date).

  vous désirez rester avec nous pour en savoir plus sur la méthode Pilates et continuer à apprendre aux côtés de
  professeurs
  passionnés ?

  Aucun problème ! votre abonnement continue et nous vous informons de votre inscription dès à présent au sein de notre
  plateforme ;)

  vous pourrez ainsi en apprendre davantage sur la méthode Pilates tout en profitant de conseils personnalisés participant
  au bien-être de votre corps et de votre esprit !

  Nous restons à votre disposition pour tout renseignement complémentaire.

  L’équipe {{ config('app.name') }}</p>
@endcomponent