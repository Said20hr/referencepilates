@component('mail::message')
<div class="text-center">
    <p>Bonjour Admin,

        Informations de l'utilisateur: 
        
         {{ $mailInfo['firstName'] }},
         
         {{
        $mailInfo['lastName'] }}, 
        {{ $mailInfo['email'] }} 
        {{ $mailInfo['phone'] }} 
        -------------------------------------------------------------------------------------------------------
        Sujet: {{ $mailInfo['subject'] }} 
        Votre Question: {!! $mailInfo['question'] !!}

        L’équipe {{ config('app.name') }}</p>
</div>

@endcomponent