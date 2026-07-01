@component('mail::message')
    # Bonjour Admin,

    ## Informations de l'utilisateur

    - **Prénom :** {{ $mailInfo['firstName'] }}
    - **Nom :** {{ $mailInfo['lastName'] }}
    - **Email :** {{ $mailInfo['email'] }}
    - **Téléphone :** {{ $mailInfo['phone'] }}

    ---

    - **Sujet :** {{ $mailInfo['subject'] }}

    ## Question

    {{ $mailInfo['question'] }}

    ---

    L’équipe {{ config('app.name') }}
@endcomponent
