{{-- Floating "Parler à un coach" button on every member page. It opens the same chat as the
     Contact page, in a side panel, so members can ask a question without leaving their video. --}}
<div id="rp-coach" class="rp-coach">
    <button type="button" id="rp-coach-open" class="rp-coach__btn" aria-controls="rp-coach-panel" aria-expanded="false">
        <span class="rp-coach__faces" aria-hidden="true">
            <img src="{{ asset('guest/img/coaches/Saida.webp') }}" alt="">
            <img src="{{ asset('guest/img/coaches/Cyrille.webp') }}" alt="">
        </span>
        <span class="rp-coach__label">Parler à un coach</span>
        <span class="rp-coach__dot" aria-hidden="true"></span>
    </button>

    <div id="rp-coach-panel" class="rp-coach__panel" role="dialog" aria-label="Parler à un coach" hidden>
        <div class="rp-coach__bar">
            <span>Saïda &amp; Cyrille vous répondent</span>
            <span style="display:flex;gap:6px;">
                <a href="{{ route('dashboard.contacts.index') }}" class="rp-coach__icon" title="Ouvrir en grand" aria-label="Ouvrir en grand">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/></svg>
                </a>
                <button type="button" id="rp-coach-close" class="rp-coach__icon" aria-label="Fermer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </span>
        </div>
        <iframe id="rp-coach-frame" title="Parler à un coach" data-src="{{ route('dashboard.contacts.index', ['embed' => 1]) }}"></iframe>
    </div>
</div>

<style>
    .rp-coach { position: fixed; right: 22px; bottom: 22px; z-index: 60; font-family: 'Manrope', system-ui, sans-serif; }
    .rp-coach__btn { display: flex; align-items: center; gap: 10px; padding: 8px 18px 8px 8px; border-radius: 999px; border: 0; cursor: pointer;
        background: linear-gradient(135deg, #322218, #0f4c4c); color: #fff; font-size: 14px; font-weight: 700;
        box-shadow: 0 14px 34px -12px rgba(15, 76, 76, .7); transition: transform .2s ease, box-shadow .2s ease; position: relative; }
    .rp-coach__btn:hover { transform: translateY(-2px); box-shadow: 0 18px 40px -12px rgba(15, 76, 76, .8); }
    .rp-coach__faces { display: flex; }
    .rp-coach__faces img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; background: #e8dfd5; }
    .rp-coach__faces img + img { margin-left: -10px; }
    .rp-coach__dot { position: absolute; top: 6px; left: 34px; width: 10px; height: 10px; border-radius: 50%; background: #4ade80; border: 2px solid #1d3b37; }
    .rp-coach__panel { position: fixed; right: 22px; bottom: 90px; width: 390px; height: min(620px, calc(100vh - 120px));
        background: #fff; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;
        box-shadow: 0 30px 80px -20px rgba(0,0,0,.45); border: 1px solid #ece4da; }
    .rp-coach__panel[hidden] { display: none; }
    .rp-coach__bar { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px 10px 16px;
        background: #f5f0eb; color: #322218; font-size: 12px; font-weight: 700; letter-spacing: .02em; }
    .rp-coach__icon { width: 30px; height: 30px; border-radius: 10px; border: 0; background: #fff; color: #322218; display: grid; place-items: center; cursor: pointer; }
    .rp-coach__icon svg { width: 15px; height: 15px; }
    .rp-coach__panel iframe { flex: 1; width: 100%; border: 0; }
    .rp-coach.is-open .rp-coach__label { display: none; }
    .rp-coach.is-open .rp-coach__btn { padding-right: 8px; }
    @media (max-width: 640px) {
        .rp-coach { right: 14px; bottom: 14px; }
        .rp-coach__label { display: none; }
        .rp-coach__btn { padding-right: 8px; }
        .rp-coach__panel { right: 0; left: 0; bottom: 0; top: 0; width: auto; height: auto; border-radius: 0; z-index: 70; }
    }
    html.rp-dark .rp-coach__panel { border-color: rgba(255,255,255,.08); }
</style>

<script>
    (function () {
        var root = document.getElementById('rp-coach');
        var panel = document.getElementById('rp-coach-panel');
        var frame = document.getElementById('rp-coach-frame');
        var btn = document.getElementById('rp-coach-open');
        function toggle(open) {
            if (open && !frame.src) { frame.src = frame.dataset.src; }
            panel.hidden = !open;
            root.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        btn.addEventListener('click', function () { toggle(panel.hidden); });
        document.getElementById('rp-coach-close').addEventListener('click', function () { toggle(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { toggle(false); } });
    })();
</script>
