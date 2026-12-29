{{-- Player window for the free extracts. Needs $clipData: [groupId => ['name' => .., 'clips' => [...]]]
     (see CoursesController::playerData). Behaviour: resources/js/clip-player.js. No login needed. --}}
<div class="rp-clipbox" id="rp-clipbox" role="dialog" aria-modal="true" aria-labelledby="rp-clipbox-title" hidden>
    <div class="rp-clipbox__box">
        <button type="button" class="rp-clipbox__btn rp-clipbox__close" data-player-close aria-label="Fermer le lecteur">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <div class="rp-clipbox__screen">
            <video controls playsinline preload="none" controlslist="nodownload noplaybackrate" disablepictureinpicture aria-label="Extrait de vidéo"></video>
            <div class="rp-clipbox__loader" aria-hidden="true"><span></span></div>
            <div class="rp-clipbox__error" role="alert">
                <p>Cette vidéo n’a pas pu être chargée. Veuillez réessayer.</p>
                <button type="button" class="rp-clipbox__retry" data-player-retry>Réessayer</button>
            </div>
        </div>
        <p class="sr-only" role="status" data-player-status></p>
        <div class="rp-clipbox__bar">
            <div class="rp-clipbox__text" aria-live="polite">
                <small data-player-kicker></small>
                <h2 id="rp-clipbox-title" data-player-title></h2>
                <p data-player-meta></p>
            </div>
            <div class="rp-clipbox__nav">
                <button type="button" class="rp-clipbox__btn" data-player-prev aria-label="Extrait précédent"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                <button type="button" class="rp-clipbox__btn" data-player-next aria-label="Extrait suivant"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
            </div>
            @if($joinUrl)
                <div class="rp-clipbox__join">
                    <a href="{{ $joinUrl }}">{{ $joinLabel }}</a>
                    <p>{{ \App\Models\Plan::offer(auth()->user()) }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
<script type="application/json" id="rp-clipbox-data">{!! json_encode($clipData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
