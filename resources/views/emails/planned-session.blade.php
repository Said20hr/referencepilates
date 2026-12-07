@component('mail::message')
# Bonjour {{ $name }},

@if ($type === 'reminder')
Votre séance commence {{ $first->scheduled_at ? 'à '.substr($first->scheduled_at, 0, 5) : 'bientôt' }}. Installez votre tapis, on y va !
@elseif ($sessions->count() > 1)
Vous avez prévu **{{ $sessions->count() }} séances** aujourd'hui. Ne les manquez pas !
@else
Vous avez prévu cette séance aujourd'hui{{ $first->scheduled_at ? ', à '.substr($first->scheduled_at, 0, 5) : '' }}. Ne la manquez pas !
@endif

@foreach ($sessions as $session)
@if ($session->video)
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:18px 0 6px;border:1px solid #ece4da;border-radius:16px;overflow:hidden;">
<tr><td>
<a href="{{ route('dashboard.courses.show', $session->video->vimeo_link) }}" style="display:block;text-decoration:none;">
@if ($session->video->image)
<img src="{{ asset('storage/'.$session->video->image) }}" alt="{{ $session->video->title }}" width="100%" style="display:block;width:100%;max-width:100%;height:auto;border:0;">
@endif
</a>
</td></tr>
<tr><td style="padding:16px 18px;">
<div style="font-family:Helvetica,Arial,sans-serif;font-size:17px;font-weight:700;color:#322218;line-height:1.35;">{{ $session->video->title }}</div>
<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;color:#7a6558;margin-top:6px;">
@if ($session->scheduled_at)⏰ {{ substr($session->scheduled_at, 0, 5) }} &nbsp;·&nbsp; @endif
@if ($session->video->duration)⏱ {{ $session->video->duration }} min @endif
</div>
</td></tr>
</table>

@component('mail::button', ['url' => route('dashboard.courses.show', $session->video->vimeo_link)])
{{ $type === 'reminder' ? 'Commencer la séance' : 'Voir la séance' }}
@endcomponent
@endif
@endforeach

Une fois la vidéo regardée, elle est cochée automatiquement dans votre programme.

[Voir mon programme]({{ $calendar }})

À très vite sur le tapis,<br>
Saïda, Cyrille et l'équipe Référence Pilates
@endcomponent
