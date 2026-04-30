<x-layouts.guest
    title_page="{!! $seo ? $seo->title  : '' !!}"
    title="{!! $seo ?  $seo->seo_title : '' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>

    <style>
        .rp-lazy {
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .rp-lazy.rp-lazy--loaded { opacity: 1; }

        .rp-vpage-section {
            content-visibility: auto;
            contain-intrinsic-size: 0 600px;
        }

        .rp-player__poster,
        .rp-reel__video,
        .rp-player__video { display: block; width: 100%; }

        .rp-player      { background: #e8e0d8; }
        .rp-catcard img { background: #e8e0d8; }
    </style>

    {{-- ══════ HERO ══════ --}}
    <div class="rp-videos-hero rp-about-hero">
        <img src="{{ asset('guest/img/66d7e4284e1d90fb758.jpg') }}"
             alt="Nos vidéos" class="rp-videos-hero__bg">
        <div class="rp-videos-hero__overlay"></div>
        <div class="rp-grain"></div>

        <div class="container relative z-10 mx-auto px-6 xl:px-0 text-center xl:py-16">
            <p class="rp-label rp-label--center mb-4" style="color:black;">Nos cours</p>

            <h1 class="rp-videos-hero__title">
                Découvrez nos<br><em class="rp-em">vidéos de Pilates</em>
            </h1>

            <p class="rp-videos-hero__desc">
                Débutant ou confirmé, chaque séance est pensée pour vous accompagner<br>
                à votre rythme et soutenir votre progression.
            </p>
        </div>
    </div>

    <div style="background:#f5f0eb;">

        {{-- ══════ COURS À LA UNE ══════ --}}
        <section class="rp-vpage-section">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-vpage-header">
                    <h2 class="rp-vpage-title">Cours à la une</h2>
                    <p class="rp-vpage-subtitle">
                        Découvrez un aperçu de nos séances. Même lorsqu'un travail spécifique est proposé,
                        le Pilates reste une méthode complète qui engage tout le corps.
                    </p>
                </div>

                {{-- Desktop --}}
                <div class="xl:grid-cols-4 gap-8 hidden md:grid">
                    @foreach($categories as $category)
                        @if($category->shortVideos->isNotEmpty())
                            @php $v = $category->shortVideos->first(); @endphp
                            <div class="rp-vcard">
                                <div class="rp-player" data-player>
                                    <img
                                        src="{{ asset('storage/' . $v->thumbnail) }}"
                                        alt="{{ $v->title ?? $category->name }}"
                                        class="rp-player__poster rp-lazy"
                                        data-poster
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <div class="rp-player__idle" data-idle-play>
                                        <div class="rp-player__idle-ring"></div>
                                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                    <video {{ $v->son ? '' : 'muted' }} poster="{{ asset('storage/' . $v->thumbnail) }}" class="rp-player__video" data-video preload="none" playsinline style="opacity:0">
                                        <source data-src="{{ asset('storage/' . $v->video) }}" type="video/mp4">
                                    </video>
                                    <div class="rp-player__controls" data-controls>
                                        <div class="rp-player__progress-wrap" data-progress-wrap>
                                            <div class="rp-player__progress-track">
                                                <div class="rp-player__progress-buffer" data-buffer></div>
                                                <div class="rp-player__progress-fill" data-progress-fill></div>
                                                <div class="rp-player__progress-thumb" data-progress-thumb></div>
                                            </div>
                                        </div>
                                        <div class="rp-player__bar">
                                            <button class="rp-player__btn rp-player__btn--play" data-play-btn aria-label="Play">
                                                <svg class="rp-player__icon rp-player__icon--play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                                <svg class="rp-player__icon rp-player__icon--pause" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                            </button>
                                            <span class="rp-player__time" data-time>0:00 / 0:00</span>
                                            <div class="rp-player__spacer"></div>
                                            <button class="rp-player__btn" data-mute-btn aria-label="Mute">
                                                <svg class="rp-player__icon rp-player__icon--vol" viewBox="0 0 24 24" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                                <svg class="rp-player__icon rp-player__icon--mute" viewBox="0 0 24 24" fill="currentColor"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                                            </button>
                                            <button class="rp-player__btn" data-fs-btn aria-label="Fullscreen">
                                                <svg class="rp-player__icon rp-player__icon--expand" viewBox="0 0 24 24" fill="currentColor"><path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/></svg>
                                                <svg class="rp-player__icon rp-player__icon--shrink" viewBox="0 0 24 24" fill="currentColor"><path d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Mobile reels --}}
                <div class="rp-reels md:hidden">
                    @foreach($categories as $category)
                        @if($category->shortVideos->isNotEmpty())
                            @php $v = $category->shortVideos->first(); @endphp
                            <div class="rp-reel" data-reel style="transform: translateY({{ $loop->index * 100 }}%)">
                                <video loop {{ $v->son ? '' : 'muted' }} poster="{{ asset('storage/' . $v->thumbnail) }}" class="rp-reel__video" preload="none" playsinline>
                                    <source data-src="{{ asset('storage/' . $v->video) }}" type="video/mp4">
                                </video>
                                <div class="rp-reel__overlay">
                                    <div class="rp-reel__info">
                                        <p class="rp-reel__category">{{ $category->name }}</p>
                                        <p class="rp-reel__title">{{ $v->title ?? $category->name }}</p>
                                        <p class="rp-reel__author">{{ $v->instructor ?? '' }}</p>
                                    </div>
                                    <button class="rp-reel__play-btn" data-play>
                                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                    </button>
                                </div>
                                <div class="rp-reel__progress"><div class="rp-reel__progress-bar" data-progress></div></div>
                            </div>
                        @endif
                    @endforeach
                    <div class="rp-reels__dots">
                        @foreach($categories as $category)
                            @if($category->shortVideos->isNotEmpty())
                                <span class="rp-reels__dot {{ $loop->first ? 'rp-reels__dot--active' : '' }}"></span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>


        {{-- ══════ EXPLORER NOS CATÉGORIES ══════ --}}
        <section class="rp-vpage-section" style="background:#fff;">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-vpage-header">
                    <h2 class="rp-vpage-title">Explorer nos catégories</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-12">
                    @foreach($categories as $category)
                        <a href="#category-{{ $category->id }}" class="rp-catcard">
                            <div class="relative rounded-sm overflow-hidden group cursor-pointer">
                                <img
                                    src="{{ asset('storage/' . $category->picture) }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-72 object-cover transition-transform duration-300 group-hover:scale-105 rp-lazy"
                                    loading="lazy"
                                    decoding="async"
                                >
                                @if($category->closed)
                                    <span class="absolute top-3 right-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 shadow">
                                        Disponible bientôt
                                    </span>
                                @endif
                                <div class="absolute bottom-20 left-1/2 -translate-x-1/2 w-[90%]">
                                    <div class="bg-white/90 backdrop-blur-sm rounded-full px-4 py-2 text-center shadow-md">
                                        <span class="text-gray-800 font-semibold text-sm whitespace-nowrap">
                                            {{ $category->name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>


        {{-- ══════ CATEGORY LOOPS ══════ --}}
        @foreach($categories as $category)

            <section id="category-{{ $category->id }}" class="rp-vpage-section {{ $loop->odd ? '' : 'rp-vpage-section--alt' }}">
                <div class="container mx-auto px-6 xl:px-0">

                    <div class="rp-vpage-header">
                        <p class="rp-label rp-label--center mb-3">{{ $category->shortVideos->count() }} {{ $category->shortVideos->count() > 1 ? 'séances' : 'séance' }}</p>
                        <h2 class="rp-vpage-title">{{ $category->name }}</h2>
                        @if($category->description)
                            <p class="rp-vpage-subtitle">{{ $category->description }}</p>
                        @endif
                        @if($category->closed)
                            <span class="rp-vclosed-badge">Disponible bientôt</span>
                        @endif
                    </div>

                    @if($category->shortVideos->isNotEmpty())

                        {{-- Desktop --}}
                        <div class="rp-vcards rp-vcards--4 hidden md:grid gap-6">
                            @foreach($category->shortVideos as $video)
                                <div class="rp-vcard">
                                    <div class="rp-player" data-player>
                                        <img
                                            src="{{ asset('storage/' . $video->thumbnail) }}"
                                            alt="{{ $video->title ?? $category->name }}"
                                            class="rp-player__poster rp-lazy"
                                            data-poster
                                            loading="lazy"
                                            decoding="async"
                                        >
                                        <div class="rp-player__idle" data-idle-play>
                                            <div class="rp-player__idle-ring"></div>
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        <video {{ $video->son ? '' : 'muted' }} poster="{{ asset('storage/' . $video->thumbnail) }}" class="rp-player__video" data-video preload="none" playsinline style="opacity:0">
                                            <source data-src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                                        </video>
                                        <div class="rp-player__controls" data-controls>
                                            <div class="rp-player__progress-wrap" data-progress-wrap>
                                                <div class="rp-player__progress-track">
                                                    <div class="rp-player__progress-buffer" data-buffer></div>
                                                    <div class="rp-player__progress-fill" data-progress-fill></div>
                                                    <div class="rp-player__progress-thumb" data-progress-thumb></div>
                                                </div>
                                            </div>
                                            <div class="rp-player__bar">
                                                <button class="rp-player__btn rp-player__btn--play" data-play-btn aria-label="Play">
                                                    <svg class="rp-player__icon rp-player__icon--play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                                    <svg class="rp-player__icon rp-player__icon--pause" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                                </button>
                                                <span class="rp-player__time" data-time>0:00 / 0:00</span>
                                                <div class="rp-player__spacer"></div>
                                                <button class="rp-player__btn" data-mute-btn aria-label="Mute">
                                                    <svg class="rp-player__icon rp-player__icon--vol" viewBox="0 0 24 24" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                                    <svg class="rp-player__icon rp-player__icon--mute" viewBox="0 0 24 24" fill="currentColor"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                                                </button>
                                                <button class="rp-player__btn" data-fs-btn aria-label="Fullscreen">
                                                    <svg class="rp-player__icon rp-player__icon--expand" viewBox="0 0 24 24" fill="currentColor"><path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/></svg>
                                                    <svg class="rp-player__icon rp-player__icon--shrink" viewBox="0 0 24 24" fill="currentColor"><path d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Mobile reels --}}
                        <div class="rp-reels md:hidden">
                            @foreach($category->shortVideos as $video)
                                <div class="rp-reel" data-reel style="transform: translateY({{ $loop->index * 100 }}%)">
                                    <video loop {{ $video->son ? '' : 'muted' }} poster="{{ asset('storage/' . $video->thumbnail) }}" class="rp-reel__video" preload="none" playsinline>
                                        <source data-src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                                    </video>
                                    <div class="rp-reel__overlay">
                                        <div class="rp-reel__info">
                                            <p class="rp-reel__category">{{ $category->name }}</p>
                                            <p class="rp-reel__title">{{ $video->title ?? $category->name }}</p>
                                            <p class="rp-reel__author">{{ $video->instructor ?? '' }}</p>
                                        </div>
                                        <button class="rp-reel__play-btn" data-play>
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        </button>
                                    </div>
                                    <div class="rp-reel__progress"><div class="rp-reel__progress-bar" data-progress></div></div>
                                </div>
                            @endforeach
                            <div class="rp-reels__dots">
                                @foreach($category->shortVideos as $video)
                                    <span class="rp-reels__dot {{ $loop->first ? 'rp-reels__dot--active' : '' }}"></span>
                                @endforeach
                            </div>
                        </div>

                    @else

                        <div class="py-10 text-center">
                            <p class="text-base font-semibold text-gray-700 mb-2">Aucun extrait disponible pour le moment.</p>
                            <p class="text-sm text-gray-500 max-w-md mx-auto leading-relaxed">
                                Abonnez-vous pour accéder à l'intégralité des séances de cette catégorie —
                                un accès complet à tout notre contenu Pilates, à votre rythme.
                            </p>
                            <a href="{{ route('register') }}" class="inline-block mt-5 px-6 py-2.5 bg-gray-800 text-white text-sm font-semibold rounded-full hover:bg-gray-900 transition-colors">
                                Rejoindre la communauté
                            </a>
                        </div>

                    @endif
                </div>
            </section>

            @if($loop->iteration === 2)
                <section class="rp-vpage-cta">
                    <div class="container mx-auto px-6 xl:px-0">
                        <div class="rp-vpage-cta__inner">
                            <div class="rp-vpage-cta__img-wrap">
                                <img src="{{ asset('guest/img/section2-2.jpg') }}" alt="Accès complet" class="rp-vpage-cta__img rp-lazy" loading="lazy" decoding="async">
                            </div>
                            <div class="rp-vpage-cta__content">
                                <p class="rp-label mb-4">Abonnement</p>
                                <h2 class="rp-vpage-cta__heading">Accédez aux séances<br>complètes</h2>
                                <p class="rp-vpage-cta__desc">Profitez de l'intégralité de nos cours et progressez à votre rythme.</p>
                                <a href="{{ route('register') }}" class="rp-vpage-cta__btn">Rejoindre la communauté</a>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

        @endforeach

    </div>

    {{-- ══════ PLAYER + REEL JS ══════ --}}
    <script>
        (function () {
            'use strict';

            /* ── REVEAL ───────────────────────────────────────────────── */
            const revealIO = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    obs.unobserve(el);
                    if (el.tagName === 'IMG' && !el.complete) {
                        el.addEventListener('load',  () => el.classList.add('rp-lazy--loaded'), { once: true });
                        el.addEventListener('error', () => el.classList.add('rp-lazy--loaded'), { once: true });
                    } else {
                        el.classList.add('rp-lazy--loaded');
                    }
                });
            }, { rootMargin: '0px 0px -30px 0px', threshold: 0.04 });

            document.querySelectorAll('.rp-lazy').forEach(el => revealIO.observe(el));

            /* ── HELPERS ──────────────────────────────────────────────── */
            function fmt(s) {
                if (!s || isNaN(s)) return '0:00';
                return Math.floor(s / 60) + ':' + String(Math.floor(s % 60)).padStart(2, '0');
            }

            /* Inject src only on first play — zero bytes fetched until click */
            function activateSources(video) {
                let needsLoad = false;
                video.querySelectorAll('source[data-src]').forEach(s => {
                    if (!s.src) { s.src = s.dataset.src; needsLoad = true; }
                });
                if (needsLoad) video.load();
            }

            /* Cache NodeLists once */
            const allPlayers = document.querySelectorAll('[data-player]');
            const allReels   = document.querySelectorAll('[data-reel]');

            function pauseAll(except) {
                allPlayers.forEach(wrap => {
                    const v = wrap.querySelector('[data-video]');
                    if (v && v !== except && !v.paused) {
                        v.pause();
                        wrap.classList.remove('rp-player--playing');
                    }
                });
                allReels.forEach(reel => {
                    const v = reel.querySelector('video');
                    if (v && v !== except && !v.paused) v.pause();
                });
            }

            /* ── CUSTOM PLAYER ────────────────────────────────────────── */
            function initPlayer(wrap) {
                const poster       = wrap.querySelector('[data-poster]');
                const idle         = wrap.querySelector('[data-idle-play]');
                const video        = wrap.querySelector('[data-video]');
                const controls     = wrap.querySelector('[data-controls]');
                const playBtn      = wrap.querySelector('[data-play-btn]');
                const muteBtn      = wrap.querySelector('[data-mute-btn]');
                const fsBtn        = wrap.querySelector('[data-fs-btn]');
                const timeEl       = wrap.querySelector('[data-time]');
                const progressWrap = wrap.querySelector('[data-progress-wrap]');
                const fill         = wrap.querySelector('[data-progress-fill]');
                const thumb        = wrap.querySelector('[data-progress-thumb]');
                const buffer       = wrap.querySelector('[data-buffer]');
                if (!video) return;

                let started = false, scrubbing = false, hideTimer = null, rafId = null;

                /* rAF loop replaces timeupdate — smooth bar, zero jank */
                function rafLoop() {
                    if (video.paused) { rafId = null; return; }
                    if (video.duration) {
                        const p = video.currentTime / video.duration;
                        fill.style.width   = (p * 100) + '%';
                        thumb.style.left   = (p * 100) + '%';
                        timeEl.textContent = fmt(video.currentTime) + ' / ' + fmt(video.duration);
                    }
                    rafId = requestAnimationFrame(rafLoop);
                }
                function startRaf() { if (!rafId) rafId = requestAnimationFrame(rafLoop); }
                function stopRaf()  { if (rafId) { cancelAnimationFrame(rafId); rafId = null; } }

                function start() {
                    if (started) return;
                    started = true;
                    activateSources(video);
                    poster.style.opacity     = '0';
                    idle.style.opacity       = '0';
                    idle.style.pointerEvents = 'none';
                    video.style.opacity      = '1';
                    pauseAll(video);
                    video.play().then(startRaf).catch(() => {});
                    setPlaying(true);
                    scheduleHide();
                }
                function toggle() {
                    if (video.paused) { pauseAll(video); video.play().then(startRaf).catch(() => {}); setPlaying(true); }
                    else              { video.pause(); stopRaf(); setPlaying(false); }
                }
                function setPlaying(p) { wrap.classList.toggle('rp-player--playing', p); }

                poster.addEventListener('click', start);
                idle.addEventListener('click', start);
                video.addEventListener('click', () => started ? toggle() : start());
                playBtn.addEventListener('click', e => { e.stopPropagation(); started ? toggle() : start(); resetHide(); });

                video.addEventListener('ended', () => { stopRaf(); setPlaying(false); fill.style.width = '100%'; });
                video.addEventListener('loadedmetadata', () => { timeEl.textContent = '0:00 / ' + fmt(video.duration); });
                video.addEventListener('progress', () => {
                    if (!video.duration || !buffer) return;
                    const b = video.buffered;
                    if (b.length) buffer.style.width = (b.end(b.length - 1) / video.duration * 100) + '%';
                });

                muteBtn.addEventListener('click', e => {
                    e.stopPropagation();
                    video.muted = !video.muted;
                    wrap.classList.toggle('rp-player--muted', video.muted);
                    resetHide();
                });
                if (video.muted) wrap.classList.add('rp-player--muted');

                fsBtn.addEventListener('click', e => {
                    e.stopPropagation();
                    if (!document.fullscreenElement) {
                        (wrap.requestFullscreen || wrap.webkitRequestFullscreen)?.call(wrap);
                        wrap.classList.add('rp-player--fs');
                    } else {
                        (document.exitFullscreen || document.webkitExitFullscreen)?.call(document);
                        wrap.classList.remove('rp-player--fs');
                    }
                    resetHide();
                });
                document.addEventListener('fullscreenchange', () => {
                    if (!document.fullscreenElement) wrap.classList.remove('rp-player--fs');
                });

                function seekAt(x) {
                    const r = progressWrap.getBoundingClientRect();
                    const p = Math.max(0, Math.min(1, (x - r.left) / r.width));
                    if (video.duration) video.currentTime = p * video.duration;
                    fill.style.width = (p * 100) + '%';
                    thumb.style.left = (p * 100) + '%';
                }
                progressWrap.addEventListener('mousedown',  e => { scrubbing = true; seekAt(e.clientX); resetHide(); });
                document.addEventListener('mousemove',      e => { if (scrubbing) seekAt(e.clientX); });
                document.addEventListener('mouseup',        ()=> { scrubbing = false; });
                progressWrap.addEventListener('touchstart', e => { scrubbing = true; seekAt(e.touches[0].clientX); }, { passive: true });
                document.addEventListener('touchmove',      e => { if (scrubbing) seekAt(e.touches[0].clientX); }, { passive: true });
                document.addEventListener('touchend',       ()=> { scrubbing = false; });

                function scheduleHide() {
                    clearTimeout(hideTimer);
                    hideTimer = setTimeout(() => {
                        if (!video.paused) controls.classList.add('rp-player__controls--hidden');
                    }, 3000);
                }
                function resetHide() {
                    controls.classList.remove('rp-player__controls--hidden');
                    scheduleHide();
                }
                wrap.addEventListener('mousemove',  resetHide);
                wrap.addEventListener('touchstart', resetHide, { passive: true });
            }

            allPlayers.forEach(initPlayer);

            /* ── REELS ────────────────────────────────────────────────── */
            function initReels(container) {
                const reels = Array.from(container.querySelectorAll('[data-reel]'));
                const dots  = Array.from(container.querySelectorAll('.rp-reels__dot'));
                if (!reels.length) return;

                let current = 0, startY = 0, rafId = null;

                /* Set initial positions without transition — no flash on load */
                reels.forEach((r, i) => {
                    r.style.transition = 'none';
                    r.style.transform  = `translateY(${i * 100}%)`;
                });

                function layout() {
                    reels.forEach((r, i) => {
                        r.style.transition = 'transform 0.38s cubic-bezier(0.16,1,0.3,1)';
                        r.style.transform  = `translateY(${(i - current) * 100}%)`;
                    });
                }

                function trackProg(video, bar) {
                    if (!bar) return;
                    cancelAnimationFrame(rafId);
                    (function step() {
                        if (video.duration) bar.style.width = (video.currentTime / video.duration * 100) + '%';
                        rafId = requestAnimationFrame(step);
                    })();
                }

                function setReelBtn(reel, playing) {
                    const btn = reel.querySelector('[data-play]');
                    if (btn) btn.style.opacity = playing ? '0' : '1';
                }

                function activate(index) {
                    if (index < 0 || index >= reels.length) return;
                    reels[current].querySelector('video')?.pause();
                    current = index;
                    layout();
                    dots.forEach((d, i) => d.classList.toggle('rp-reels__dot--active', i === current));
                    const vid = reels[current].querySelector('video');
                    if (vid) {
                        activateSources(vid);
                        pauseAll(vid);
                        vid.currentTime = 0;
                        vid.play().catch(() => {});
                        setReelBtn(reels[current], true);
                        trackProg(vid, reels[current].querySelector('[data-progress]'));
                    }
                }

                reels.forEach(reel => {
                    const video = reel.querySelector('video');
                    const btn   = reel.querySelector('[data-play]');
                    [video, btn].forEach(el => {
                        if (!el) return;
                        el.addEventListener('click', () => {
                            if (video.paused) {
                                activateSources(video);
                                pauseAll(video);
                                video.play().catch(() => {});
                                setReelBtn(reel, true);
                            } else {
                                video.pause();
                                setReelBtn(reel, false);
                            }
                        });
                    });
                });

                container.addEventListener('touchstart', e => { startY = e.touches[0].clientY; }, { passive: true });
                container.addEventListener('touchend',   e => {
                    const diff = startY - e.changedTouches[0].clientY;
                    if (Math.abs(diff) > 45) diff > 0 ? activate(current + 1) : activate(current - 1);
                }, { passive: true });

                const io = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        const idx = reels.indexOf(entry.target);
                        const vid = entry.target.querySelector('video');
                        if (entry.isIntersecting && idx === current) {
                            activateSources(vid);
                            pauseAll(vid);
                            vid?.play().catch(() => {});
                            setReelBtn(entry.target, true);
                            if (vid) trackProg(vid, entry.target.querySelector('[data-progress]'));
                        } else {
                            vid?.pause();
                        }
                    });
                }, { threshold: 0.75 });

                reels.forEach(r => io.observe(r));
            }

            document.querySelectorAll('.rp-reels').forEach(initReels);

        })();
    </script>

    @push('modals')
        <script>
            function videoselector(videoLink, Parmuted) {
                const Slider = document.getElementById('slider');
                if (!Slider) return;
                Slider.src   = videoLink;
                Slider.muted = Parmuted != 1;
            }
        </script>
        <script src="https://vjs.zencdn.net/7.19.2/video.min.js"></script>
    @endpush

</x-layouts.guest>
