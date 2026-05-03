@component('mail::message')

    # 📩 Nouveau message client

    Vous avez reçu un nouveau message depuis **BioCollabHub**.

    ---

    ## 👤 Informations client

    * **Nom :** {{ $mailInfo['name'] }}
    * **Email :** {{ $mailInfo['email'] }}

    ---

    ## 📝 Sujet

    {{ $mailInfo['subject'] }}

    ---

    ## 💬 Message

    {{ $mailInfo['question'] }}

    ---

    @component('mail::button', ['url' => url('/admin/appointments')])
        Voir les messages
    @endcomponent

    ---

    Merci,
    **{{ config('app.name') }}**

@endcomponent
