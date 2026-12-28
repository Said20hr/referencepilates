@php
    /** @var \App\Models\Appointment $message */
    $rows = [
        'Nom' => $message->senderName(),
        'Email' => $message->senderEmail(),
        'Téléphone' => $message->senderPhone(),
        'Reçu le' => $message->created_at?->timezone('Europe/Paris')->format('d/m/Y à H:i'),
        'Origine' => ($message->user_id ? 'Membre' : 'Visiteur').' · '.$message->sourceLabel(),
        'Sujet' => $message->subject,
    ];
    $line = 'border-top:1px solid rgba(127,127,127,.18);';
@endphp
{{-- Inline styles: the admin panel has no compiled Tailwind for custom views. --}}
<div style="border:1px solid rgba(127,127,127,.25);border-radius:12px;overflow:hidden;font-size:14px;">
    @foreach(array_filter($rows, 'filled') as $label => $value)
        <div style="display:flex;gap:12px;padding:9px 16px;{{ $loop->first ? '' : $line }}">
            <div style="flex:0 0 110px;opacity:.65;font-weight:500;">{{ $label }}</div>
            <div style="flex:1;min-width:0;overflow-wrap:anywhere;">
                @if($label === 'Email')
                    <a href="mailto:{{ $value }}" style="color:#3d7b74;text-decoration:underline;">{{ $value }}</a>
                @elseif($label === 'Téléphone')
                    <a href="tel:{{ preg_replace('/\s+/', '', $value) }}" style="color:#3d7b74;text-decoration:underline;">{{ $value }}</a>
                @else
                    {{ $value }}
                @endif
            </div>
        </div>
    @endforeach
    <div style="padding:12px 16px;background:rgba(127,127,127,.08);{{ $line }}">
        <div style="opacity:.65;font-weight:500;margin-bottom:6px;">Message</div>
        <div style="white-space:pre-line;overflow-wrap:anywhere;">{{ $message->question }}</div>
    </div>
    @if($message->answer && $message->answered_at)
        <div style="padding:9px 16px;opacity:.8;{{ $line }}">
            Répondu le {{ $message->answered_at->timezone('Europe/Paris')->format('d/m/Y à H:i') }}
            @if($message->answeredBy) par {{ $message->answeredBy->name }} @endif
            @if($message->answer_emailed_at)
                · email envoyé
            @elseif($message->answer_email_error)
                · <span style="color:#c0392b;">email non envoyé ({{ \Illuminate\Support\Str::limit($message->answer_email_error, 120) }})</span>
            @endif
        </div>
    @endif
</div>
