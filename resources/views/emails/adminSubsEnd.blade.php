@component('mail::message')

<p>Bonjour {{ $mailInfo['adminFirstName'] }},

  ({{ $mailInfo['firstName'] }}, {{ $mailInfo['lastName'] }}, {{ $mailInfo['email'] }}) termine sa
  sa période d’essai au (date) et s’apprête à commencer son abonnement au sein
  de
  notre plateforme Référence Pilates.

  Il s’agit alors de débuter son abonnement, s’il vous plaît !

  Merci encore, nous restons disponibles pour tout renseignement complémentaire.

  L’équipe {{ config('app.name') }}</p>


@endcomponent