@component('mail::message')

<p>Bonjour {{ $mailInfo['adminFirstName'] }},

  A notre grand regret, ({{ $mailInfo['firstName'] }}, {{ $mailInfo['lastName'] }}, {{ $mailInfo['email']
  }}) a annulé son abonnement sur notre plateforme Référence Pilates.

  Le but étant alors de le désinscrire de la plateforme, s’il vous plaît !

  Merci encore, nous restons disponibles pour tout renseignement complémentaire.

  L’équipe {{ config('app.name') }}</p>

@endcomponent