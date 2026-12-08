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

@component('mail::button', ['url' => url('/admin')])
Ouvrir l’administration
@endcomponent

À très vite sur le tapis,  
Saïda, Cyrille et l’équipe Référence Pilates
@endcomponent
