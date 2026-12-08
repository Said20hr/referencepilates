{{-- Full-screen player for the free extracts. Needs $clipData: [groupId => ['name' => .., 'clips' => [[title, coach, src, poster, sound]]]].
     Any element with data-open-clip="groupId" data-index="n" opens it. Free for everyone, no login. --}}
<style>
    .rpv-lb { --gold:#c8a96a; }
        /* Lightbox */
        .rpv-lb { position:fixed; inset:0; z-index:100; display:none; align-items:center; justify-content:center; padding:1rem; background:rgba(14,11,9,.9); backdrop-filter:blur(8px); opacity:0; transition:opacity .3s ease; }
        .rpv-lb.is-open { display:flex; }
        .rpv-lb.is-visible { opacity:1; }
        .rpv-lb__box { width:min(1100px, 100%); transform:translateY(14px) scale(.98); transition:transform .4s cubic-bezier(.16,1,.3,1); }
        .rpv-lb.is-visible .rpv-lb__box { transform:none; }
        .rpv-lb video { width:100%; max-height:78vh; border-radius:16px; background:#000; display:block; }
        .rpv-lb__bar { display:flex; align-items:center; justify-content:space-between; gap:1rem; color:#fff; margin-top:1rem; }
        .rpv-lb__bar small { font-size:11px; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); }
        .rpv-lb__bar h4 { font-family:'Fraunces', Georgia, serif; font-size:1.3rem; font-weight:400; margin-top:.15rem; }
        .rpv-lb__nav { display:flex; gap:.5rem; align-items:center; }
        .rpv-lb__btn { width:44px; height:44px; border-radius:50%; display:grid; place-items:center; color:#fff; border:1px solid rgba(255,255,255,.25); transition:background .2s ease; }
        .rpv-lb__btn:hover:not(:disabled) { background:rgba(255,255,255,.12); }
        .rpv-lb__btn:disabled { opacity:.3; }
        .rpv-lb__btn svg { width:18px; height:18px; }
        .rpv-lb__close { position:absolute; top:1rem; right:1rem; }
        .rpv-lb__join { display:none; }
        @media (min-width:640px){ .rpv-lb__join { display:inline-flex; } }

    .rpv-lb__join { align-items:center; border-radius:999px; padding:.7rem 1.2rem; background:var(--gold); color:#1f1a16; font-weight:600; font-size:.85rem; }
</style>

    {{-- ══════ LIGHTBOX ══════ --}}
    <div class="rpv-lb" id="rpv-lb" role="dialog" aria-modal="true" aria-label="Lecteur vidéo" hidden>
        <button type="button" class="rpv-lb__btn rpv-lb__close" data-lb-close aria-label="Fermer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <div class="rpv-lb__box">
            <video id="rpv-lb-video" controls playsinline preload="none" controlslist="nodownload noplaybackrate" disablepictureinpicture></video>
            <div class="rpv-lb__bar">
                <div>
                    <small id="rpv-lb-kicker"></small>
                    <h4 id="rpv-lb-title"></h4>
                </div>
                <div class="rpv-lb__nav">
                    @if($joinUrl)
                        <a href="{{ $joinUrl }}" class="rpv-lb__join">Rejoindre Référence Pilates</a>
                    @endif
                    <button type="button" class="rpv-lb__btn" data-lb-prev aria-label="Extrait précédent"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <button type="button" class="rpv-lb__btn" data-lb-next aria-label="Extrait suivant"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg></button>
                </div>
            </div>
        </div>
    </div>

<script>
    (function () {
        'use strict';
        const CLIPS = {!! json_encode($clipData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!};
            /* Lightbox: the video file only loads when a visitor presses play */
            const lb = document.getElementById('rpv-lb');
            const video = document.getElementById('rpv-lb-video');
            const kicker = document.getElementById('rpv-lb-kicker');
            const title = document.getElementById('rpv-lb-title');
            const btnPrev = lb.querySelector('[data-lb-prev]'), btnNext = lb.querySelector('[data-lb-next]');
            let cat = null, idx = 0, lastFocus = null;

            function load() {
                const group = CLIPS[cat]; const clip = group?.clips[idx];
                if (!clip) return;
                video.pause();
                video.poster = clip.poster || '';
                video.src = clip.src;
                video.muted = !clip.sound;
                kicker.textContent = group.name + ' · extrait ' + (idx + 1) + '/' + group.clips.length;
                title.textContent = clip.title + (clip.coach ? ' avec ' + clip.coach : '');
                btnPrev.disabled = idx === 0;
                btnNext.disabled = idx >= group.clips.length - 1;
                video.play().catch(() => {});
            }
            function open(c, i) {
                cat = c; idx = i; lastFocus = document.activeElement;
                lb.hidden = false; lb.classList.add('is-open');
                document.documentElement.style.overflow = 'hidden';
                requestAnimationFrame(() => lb.classList.add('is-visible'));
                load();
                lb.querySelector('[data-lb-close]').focus();
            }
            function close() {
                video.pause(); video.removeAttribute('src'); video.load();
                lb.classList.remove('is-visible');
                document.documentElement.style.overflow = '';
                setTimeout(() => { lb.classList.remove('is-open'); lb.hidden = true; }, 250);
                lastFocus?.focus();
            }
            document.querySelectorAll('[data-open-clip]').forEach(el => {
                const go = () => open(el.dataset.openClip, parseInt(el.dataset.index, 10) || 0);
                el.addEventListener('click', go);
                el.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
            });
            lb.querySelector('[data-lb-close]').addEventListener('click', close);
            lb.addEventListener('click', e => { if (e.target === lb) close(); });
            btnPrev.addEventListener('click', () => { if (idx > 0) { idx--; load(); } });
            btnNext.addEventListener('click', () => { if (idx < CLIPS[cat].clips.length - 1) { idx++; load(); } });
            video.addEventListener('contextmenu', e => e.preventDefault());
            document.addEventListener('keydown', e => {
                if (lb.hidden) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowRight' && !btnNext.disabled) btnNext.click();
                if (e.key === 'ArrowLeft' && !btnPrev.disabled) btnPrev.click();
            });
    })();
</script>
