@component('mail::message')
# Bonjour {{ $mailInfo['firstName'] }},

Nous sommes tristes de vous voir partir, mais nous ne perdons pas espoir de vous revoir très prochainement.

Si la pratique du Pilates vous manque, sachez que vous pouvez reprendre votre abonnement à tout moment.

Nous vous souhaitons une très belle continuation et vous disons à très bientôt !

@component('mail::button', ['url' => route('dashboard.billing.index')])
Gérer mon abonnement
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
