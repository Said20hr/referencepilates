{{-- One video card for every public list. With "group" it opens the player window, with "href" it is a link.
     The picture always keeps a 16:9 frame; without a picture a brand background is shown instead. --}}
@props([
    'title',
    'group' => null, 'index' => 0, 'href' => null,
    'poster' => null, 'posterSmall' => null,
    'coach' => null, 'level' => null, 'duration' => null, 'note' => null,
    'eager' => false,
])
@php $tag = $href ? 'a' : 'button'; @endphp
<{{ $tag }} {{ $attributes->class('rp-session') }}
    @if($href) href="{{ $href }}" @else type="button" data-open-clip="{{ $group }}" data-index="{{ $index }}" @endif>
    @unless($href)<span class="sr-only">Lire l'extrait</span>@endunless
    <span class="rp-session__thumb">
        @if($poster)
            <img src="{{ $posterSmall ?? $poster }}"
                 @if($posterSmall && $posterSmall !== $poster) srcset="{{ $posterSmall }} 640w, {{ $poster }} 960w" sizes="(min-width:1024px) 300px, (min-width:640px) 46vw, 78vw" @endif
                 alt="" width="480" height="270" decoding="async"
                 @unless($eager) loading="lazy" @endunless
                 onerror="this.remove()">
        @endif
        @if($level)<span class="rp-session__level">{{ $level }}</span>@endif
        @if($duration)<span class="rp-session__time"><span class="sr-only">Durée : </span>{{ $duration }}</span>@endif
        <span class="rp-session__play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
    </span>
    <span class="rp-session__title">{{ $title }}</span>
    @if($coach || $note)<span class="rp-session__note">{{ $coach ? 'Avec '.$coach : '' }}{{ $coach && $note ? ' · ' : '' }}{{ $note }}</span>@endif
</{{ $tag }}>
