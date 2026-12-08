{{-- Welcome pop-up: shown once, at a member's first visit, with the video chosen in the admin. --}}
@php
    try {
        $rpWelcome = app(\App\Settings\WelcomeSettings::class);
        $rpWelcomeShow = $rpWelcome->shouldShowTo(auth()->user());
    } catch (\Throwable $e) {
        $rpWelcomeShow = false;
    }
@endphp
@if($rpWelcomeShow)
    <div id="rp-welcome" class="rp-welcome" role="dialog" aria-modal="true" aria-labelledby="rp-welcome-title">
        <div class="rp-welcome__backdrop" data-close></div>
        <div class="rp-welcome__card">
            <button type="button" class="rp-welcome__x" data-close aria-label="Fermer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="rp-welcome__video">
                <video src="{{ $rpWelcome->videoUrl() }}" controls playsinline preload="metadata" controlsList="nodownload"></video>
            </div>
            <div class="rp-welcome__body">
                <p class="rp-welcome__label">Bienvenue, {{ auth()->user()->firstName ?: auth()->user()->name }}</p>
                <h2 id="rp-welcome-title" class="rp-welcome__title">{{ $rpWelcome->title ?: 'Bienvenue chez Référence Pilates' }}</h2>
                @if($rpWelcome->message)<p class="rp-welcome__text">{{ $rpWelcome->message }}</p>@endif
                <button type="button" class="rp-welcome__cta" data-close>Commencer ma pratique →</button>
            </div>
        </div>
    </div>
    <style>
        .rp-welcome { position: fixed; inset: 0; z-index: 100; display: grid; place-items: center; padding: 20px; }
        .rp-welcome__backdrop { position: absolute; inset: 0; background: rgba(28, 20, 15, .72); backdrop-filter: blur(4px); }
        .rp-welcome__card { position: relative; width: min(760px, 100%); max-height: calc(100vh - 40px); overflow: auto; background: #fff; border-radius: 22px;
            box-shadow: 0 40px 100px -30px rgba(0,0,0,.6); animation: rp-welcome-in .35s ease-out; }
        @keyframes rp-welcome-in { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }
        .rp-welcome__x { position: absolute; top: 12px; right: 12px; z-index: 2; width: 36px; height: 36px; border-radius: 50%; border: 0; background: rgba(255,255,255,.92); color: #322218; display: grid; place-items: center; cursor: pointer; }
        .rp-welcome__x svg { width: 18px; height: 18px; }
        .rp-welcome__video { background: #1c140f; aspect-ratio: 16 / 9; }
        .rp-welcome__video video { width: 100%; height: 100%; display: block; object-fit: contain; }
        .rp-welcome__body { padding: 22px 28px 26px; text-align: center; }
        .rp-welcome__label { font-size: 11px; letter-spacing: .2em; text-transform: uppercase; font-weight: 700; color: #3f7d74; margin-bottom: 6px; }
        .rp-welcome__title { font-family: 'Fraunces', Georgia, serif; font-size: 1.7rem; font-weight: 400; color: #2a2420; margin-bottom: 8px; }
        .rp-welcome__text { font-size: .95rem; line-height: 1.65; color: #5d534c; max-width: 560px; margin: 0 auto 18px; }
        .rp-welcome__cta { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 999px; border: 0; cursor: pointer;
            background: #3f7d74; color: #fff; font-weight: 700; font-size: .9rem; }
        .rp-welcome__cta:hover { background: #2f5f58; }
        html.rp-dark .rp-welcome__card { background: #24201c; }
        html.rp-dark .rp-welcome__title { color: #f3ede6; }
        html.rp-dark .rp-welcome__text { color: #c9bfb5; }
    </style>
    <script>
        (function () {
            var box = document.getElementById('rp-welcome');
            var video = box.querySelector('video');
            var saved = false;
            function seen() {
                if (saved) { return; }
                saved = true;
                var token = document.querySelector('meta[name="csrf-token"]');
                fetch(@json(route('dashboard.welcome.seen')), {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' }
                }).catch(function () {});
            }
            function close() { video.pause(); box.remove(); seen(); }
            box.querySelectorAll('[data-close]').forEach(function (el) { el.addEventListener('click', close); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && document.body.contains(box)) { close(); } });
            // Counts as seen once the video has started, even if the tab is closed.
            video.addEventListener('play', seen, { once: true });
        })();
    </script>
@endif
