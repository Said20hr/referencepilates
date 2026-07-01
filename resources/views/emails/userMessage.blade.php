@component('mail::message')
    # Nouveau message client

    Vous avez reçu un nouveau message depuis **BioCollabHub**.

    ---

    **Nom :** {{ $mailInfo['name'] }}

    **Email :** {{ $mailInfo['email'] }}

    **Sujet :** {{ $mailInfo['subject'] }}

    ---

    **Message :**

    {{ $mailInfo['question'] }}

    @component('mail::button', ['url' => config('app.url') . '/admin/appointments'])
        Voir les messages
    @endcomponent

    Merci,
    {{ config('app.name') }}
@endcomponent
