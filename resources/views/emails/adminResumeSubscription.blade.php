@component('mail::message')


<p>Bonjour {{ $mailInfo['adminFirstName'] }},

  Nous avons le plaisir de voir ({{ $mailInfo['firstName'] }}, {{ $mailInfo['lastName'] }}, {{
  $mailInfo['email'] }}) réintégrer notre plateforme Référence Pilates.

  Il s’agit alors de prolonger son abonnement.

  Merci encore, nous restons disponibles pour tout renseignement complémentaire.

  L’équipe {{ config('app.name') }}</p>



@endcomponent