<x-layouts.guest
    title_page="{!! $seo ? $seo->title  : 'Nos vidéos' !!}"
    title="{!! $seo ?  $seo->seo_title : 'Nos vidéos de Pilates' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>
    @php
        $firstClip = $categories->flatMap(fn ($c) => $c->extracts->map(fn ($x) => [$c, $x]))->first();
        $joinUrl   = $isMember ? route('dashboard.courses.index') : route('register');
        $clipData  = [];
        foreach ($categories as $c) {
            $clipData[$c->id] = ['name' => $c->name, 'clips' => $c->extracts->map(fn ($x) => ['title' => $x->title, 'coach' => $x->coach, 'src' => $x->src, 'poster' => $x->poster, 'sound' => $x->sound])->values()];
        }
        $joinLabel = $isMember ? 'Accéder à mes vidéos' : (auth()->check() ? "S'abonner maintenant" : 'Commencer mes 14 jours offerts');
    @endphp

    <style>
        .rpv, .rpv-lb { --teal:#3f7d74; --teal-l:#90cdc5; --gold:#c8a96a; --ink:#2a2420; --muted:#7a6e66; --sand:#f5f0eb; --card:#fffdfa; }
        .rpv { background:var(--sand); }
        .rpv * { box-sizing:border-box; }

        /* Hero */
        .rpv-hero { position:relative; overflow:hidden; color:#fff; padding:8.5rem 0 4.5rem; }
        .rpv-hero__bg { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center 30%; transform:scale(1.04); }
        .rpv-hero__shade { position:absolute; inset:0; background:linear-gradient(100deg, rgba(28,22,18,.92) 0%, rgba(28,22,18,.78) 45%, rgba(28,22,18,.45) 100%); }
        .rpv-hero__grid { position:relative; display:grid; gap:3rem; align-items:center; }
        @media (min-width:1024px){ .rpv-hero__grid { grid-template-columns: 1.05fr .95fr; } }
        .rpv-kicker { display:inline-flex; align-items:center; gap:.6rem; font-size:11px; letter-spacing:.28em; text-transform:uppercase; color:var(--gold); font-weight:600; }
        .rpv-kicker::before { content:""; width:28px; height:1px; background:currentColor; }
        .rpv-hero h1 { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:clamp(2.3rem, 5vw, 3.8rem); line-height:1.05; margin:1rem 0 1.1rem; letter-spacing:-.01em; }
        .rpv-hero h1 em { color:var(--teal-l); font-style:italic; }
        .rpv-hero p.lead { color:rgba(255,255,255,.82); font-size:1.05rem; line-height:1.7; max-width:34rem; }
        .rpv-stats { display:flex; flex-wrap:wrap; gap:1.75rem; margin-top:2rem; }
        .rpv-stat b { display:block; font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:2rem; line-height:1; }
        .rpv-stat span { font-size:12px; color:rgba(255,255,255,.65); letter-spacing:.04em; }
        .rpv-cta { display:flex; flex-wrap:wrap; align-items:center; gap:1rem; margin-top:2.2rem; }
        .rpv-btn { display:inline-flex; align-items:center; gap:.6rem; border-radius:999px; padding:.95rem 1.6rem; font-weight:600; font-size:.92rem; transition:transform .25s ease, background .25s ease, box-shadow .25s ease; }
        .rpv-btn--gold { background:var(--gold); color:#1f1a16; box-shadow:0 10px 30px -10px rgba(200,169,106,.7); }
        .rpv-btn--gold:hover { transform:translateY(-2px); background:#d4b77c; }
        .rpv-btn--ghost { border:1px solid rgba(255,255,255,.35); color:#fff; }
        .rpv-btn--ghost:hover { background:rgba(255,255,255,.1); }
        .rpv-price { font-size:.9rem; color:rgba(255,255,255,.75); }
        .rpv-price b { color:#fff; font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.35rem; }

        /* Showreel card */
        .rpv-reel { position:relative; border-radius:22px; overflow:hidden; aspect-ratio:16/10; background:#1d1814; box-shadow:0 30px 80px -25px rgba(0,0,0,.7); border:1px solid rgba(255,255,255,.12); cursor:pointer; }
        .rpv-reel img { width:100%; height:100%; object-fit:cover; transition:transform 1.2s cubic-bezier(.16,1,.3,1); }
        .rpv-reel:hover img { transform:scale(1.05); }
        .rpv-reel__shade { position:absolute; inset:0; background:linear-gradient(180deg, transparent 45%, rgba(0,0,0,.75)); }
        .rpv-reel__meta { position:absolute; left:1.4rem; right:1.4rem; bottom:1.2rem; display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; }
        .rpv-reel__meta small { font-size:11px; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); }
        .rpv-reel__meta p { font-family:'Fraunces', Georgia, serif; font-size:1.35rem; margin-top:.2rem; }

        .rpv-play { display:grid; place-items:center; width:64px; height:64px; border-radius:50%; background:rgba(255,255,255,.92); color:var(--ink); box-shadow:0 10px 30px rgba(0,0,0,.35); transition:transform .3s ease; flex:none; }
        .rpv-play svg { width:24px; height:24px; margin-left:3px; }
        .rpv-play--center { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); }
        .rpv-play--pulse::after { content:""; position:absolute; inset:-8px; border-radius:50%; border:2px solid rgba(255,255,255,.55); animation:rpvPulse 2.2s ease-out infinite; }
        @keyframes rpvPulse { from { transform:scale(.9); opacity:1; } to { transform:scale(1.35); opacity:0; } }

        /* Sticky chips */
        .rpv-chips { position:sticky; top:72px; z-index:30; background:rgba(245,240,235,.88); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border-bottom:1px solid rgba(42,36,32,.07); }
        .rpv-chips__track { display:flex; gap:.5rem; overflow-x:auto; padding:.85rem 0; scrollbar-width:none; }
        .rpv-chips__track::-webkit-scrollbar { display:none; }
        .rpv-chip { flex:none; white-space:nowrap; padding:.5rem 1rem; border-radius:999px; font-size:.82rem; font-weight:600; color:var(--muted); background:#fff; border:1px solid rgba(42,36,32,.08); transition:all .25s ease; }
        .rpv-chip:hover { color:var(--ink); border-color:rgba(42,36,32,.2); }
        .rpv-chip.is-active { background:var(--teal); border-color:var(--teal); color:#fff; }
        .rpv-chip small { opacity:.7; font-weight:500; margin-left:.3rem; }

        /* Category section */
        .rpv-sec { padding:4rem 0 1rem; scroll-margin-top:130px; }
        .rpv-sec + .rpv-sec { border-top:1px solid rgba(42,36,32,.06); }
        .rpv-head { display:grid; gap:1.5rem; align-items:center; margin-bottom:1.75rem; }
        @media (min-width:768px){ .rpv-head { grid-template-columns: 180px 1fr auto; gap:2rem; } }
        .rpv-head__img { width:100%; aspect-ratio:4/3; border-radius:18px; object-fit:cover; background:#e8e0d8; box-shadow:0 14px 30px -18px rgba(42,36,32,.5); }
        @media (max-width:767px){ .rpv-head__img { display:none; } }
        .rpv-meta { font-size:11px; letter-spacing:.22em; text-transform:uppercase; color:var(--teal); font-weight:700; }
        .rpv-head h2 { font-family:'Fraunces', Georgia, serif; font-weight:400; color:var(--ink); font-size:clamp(1.6rem, 3vw, 2.2rem); line-height:1.15; margin:.4rem 0 .5rem; }
        .rpv-desc { color:var(--muted); font-size:.95rem; line-height:1.7; max-width:46rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .rpv-desc.is-open { -webkit-line-clamp:unset; }
        .rpv-more { font-size:.82rem; font-weight:600; color:var(--teal); margin-top:.3rem; }
        .rpv-arrows { display:none; gap:.5rem; }
        @media (min-width:768px){ .rpv-arrows { display:flex; } }
        .rpv-arrow { width:44px; height:44px; border-radius:50%; display:grid; place-items:center; background:#fff; border:1px solid rgba(42,36,32,.1); color:var(--ink); transition:all .2s ease; }
        .rpv-arrow:hover:not(:disabled) { background:var(--ink); color:#fff; }
        .rpv-arrow:disabled { opacity:.35; cursor:default; }
        .rpv-arrow svg { width:18px; height:18px; }

        /* Row of cards */
        .rpv-row { position:relative; }
        .rpv-track { display:grid; grid-auto-flow:column; grid-auto-columns:78%; gap:1.1rem; overflow-x:auto; scroll-snap-type:x mandatory; scroll-behavior:smooth; padding:.5rem 0 2.5rem; scrollbar-width:none; overscroll-behavior-x:contain; }
        .rpv-track::-webkit-scrollbar { display:none; }
        @media (min-width:640px){ .rpv-track { grid-auto-columns:calc((100% - 1.1rem) / 2); } }
        @media (min-width:1024px){ .rpv-track { grid-auto-columns:calc((100% - 3.3rem) / 4); } }
        .rpv-card { scroll-snap-align:start; display:block; text-align:left; color:inherit; }
        .rpv-thumb { position:relative; aspect-ratio:16/10; border-radius:16px; overflow:hidden; background:#e8e0d8; box-shadow:0 12px 28px -18px rgba(42,36,32,.55); transition:transform .45s cubic-bezier(.16,1,.3,1), box-shadow .45s ease; }
        .rpv-thumb img { width:100%; height:100%; object-fit:cover; transition:transform .9s cubic-bezier(.16,1,.3,1), filter .4s ease; }
        .rpv-card:hover .rpv-thumb { transform:translateY(-4px); box-shadow:0 22px 40px -20px rgba(42,36,32,.6); }
        .rpv-card:hover .rpv-thumb img { transform:scale(1.06); }
        .rpv-card .rpv-play { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%) scale(.9); width:54px; height:54px; opacity:.95; }
        .rpv-card:hover .rpv-play { transform:translate(-50%,-50%) scale(1); }
        .rpv-badge { position:absolute; left:.75rem; top:.75rem; font-size:10px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; padding:.35rem .6rem; border-radius:999px; background:rgba(255,255,255,.92); color:var(--teal); }
        .rpv-dur { position:absolute; right:.75rem; bottom:.75rem; font-size:11px; font-weight:600; padding:.25rem .5rem; border-radius:6px; background:rgba(20,16,13,.72); color:#fff; }
        .rpv-lock { position:absolute; inset:0; background:linear-gradient(180deg, rgba(20,16,13,.05), rgba(20,16,13,.55)); display:grid; place-items:center; opacity:0; transition:opacity .35s ease; }
        .rpv-lock span { display:inline-flex; align-items:center; gap:.4rem; font-size:.78rem; font-weight:600; color:#fff; background:rgba(20,16,13,.6); padding:.45rem .8rem; border-radius:999px; backdrop-filter:blur(6px); }
        .rpv-card:hover .rpv-lock { opacity:1; }
        .rpv-lockicon { position:absolute; right:.75rem; top:.75rem; width:30px; height:30px; border-radius:50%; display:grid; place-items:center; background:rgba(255,255,255,.9); color:var(--ink); }
        .rpv-lockicon svg { width:14px; height:14px; }
        .rpv-card h3 { margin-top:.85rem; font-weight:600; font-size:.95rem; color:var(--ink); line-height:1.35; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .rpv-card p { font-size:.8rem; color:var(--muted); margin-top:.2rem; }
        .rpv-all { scroll-snap-align:start; display:flex; flex-direction:column; justify-content:center; gap:.6rem; aspect-ratio:16/10; border-radius:16px; padding:1.4rem; background:linear-gradient(135deg, var(--teal), #2f5f58); color:#fff; transition:transform .45s cubic-bezier(.16,1,.3,1); }
        .rpv-all:hover { transform:translateY(-4px); }
        .rpv-all b { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.5rem; line-height:1.15; }
        .rpv-all span { font-size:.85rem; opacity:.85; display:inline-flex; align-items:center; gap:.4rem; }
        .rpv-soon { display:inline-block; margin-left:.5rem; font-size:10px; letter-spacing:.12em; text-transform:uppercase; padding:.3rem .6rem; border-radius:999px; background:rgba(200,169,106,.2); color:#8a6d33; vertical-align:middle; }

        /* Final band */
        .rpv-band { margin:3rem 0 0; padding:4.5rem 0; background:linear-gradient(120deg, #2a2420, #3a2f28); color:#fff; text-align:center; }
        .rpv-band h2 { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:clamp(1.8rem, 4vw, 2.8rem); line-height:1.15; }
        .rpv-band h2 em { color:var(--teal-l); }
        .rpv-band p { color:rgba(255,255,255,.75); margin:1rem auto 2rem; max-width:34rem; line-height:1.7; }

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

        /* Reveal */
        .rpv-reveal { opacity:0; transform:translateY(22px); transition:opacity .8s ease, transform .8s cubic-bezier(.16,1,.3,1); }
        .rpv-reveal.is-in { opacity:1; transform:none; }
        @media (prefers-reduced-motion: reduce){
            .rpv-reveal { opacity:1; transform:none; transition:none; }
            .rpv-track { scroll-behavior:auto; }
            .rpv-play--pulse::after { animation:none; }
        }
    </style>

    <div class="rpv">

        {{-- ══════ HERO ══════ --}}
        <section class="rpv-hero">
            <x-edit-img key="videos.img1" src="{{ asset('guest/img/66d7e4284e1d90fb758.jpg') }}"  alt="" class="rpv-hero__bg" fetchpriority="high" />
            <div class="rpv-hero__shade"></div>

            <div class="container mx-auto px-6 xl:px-0">
                <div class="rpv-hero__grid">
                    <div>
                        <span class="rpv-kicker">Nos vidéos</span>
                        <h1><x-edit key="videos.h11">Le Pilates chez vous,<br><em>à votre rythme.</em></x-edit></h1>
                        <p class="lead">
                            <x-edit key="videos.p2">Des séances guidées par Saïda et Cyrille, du premier enroulé aux
                            circuits les plus toniques. Regardez quelques extraits offerts ci-dessous.</x-edit>
                        </p>

                        <div class="rpv-stats">
                            <div class="rpv-stat"><b>{{ $totals['videos'] }}</b><span>séances complètes</span></div>
                            <div class="rpv-stat"><b>{{ $totals['categories'] }}</b><span>univers de pratique</span></div>
                            @if($totals['hours'] > 0)
                                <div class="rpv-stat"><b>{{ $totals['hours'] }} h</b><span>de cours à suivre</span></div>
                            @endif
                        </div>

                        <div class="rpv-cta">
                            <a href="{{ $joinUrl }}" class="rpv-btn rpv-btn--gold">
                                {{ $joinLabel }}
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                            @unless($isMember)
                                <span class="rpv-price"><b>{{ \App\Models\Plan::displayPrice() }}</b> / mois · sans engagement</span>
                            @endunless
                        </div>
                    </div>

                    @if($firstClip)
                        @php [$fc, $fx] = $firstClip; @endphp
                        <div class="rpv-reel" role="button" tabindex="0" aria-label="Lire l'extrait {{ $fx->title }}"
                             data-open-clip="{{ $fc->id }}" data-index="0">
                            <img src="{{ $fx->poster }}" alt="{{ $fx->title }}">
                            <div class="rpv-reel__shade"></div>
                            <span class="rpv-play rpv-play--center rpv-play--pulse">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <div class="rpv-reel__meta">
                                <div>
                                    <small>Extrait offert</small>
                                    <p>{{ $fx->title }}</p>
                                </div>
                                @if($fx->coach)
                                    <span style="font-size:.85rem;color:rgba(255,255,255,.8);">avec {{ $fx->coach }}</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ══════ CATEGORY CHIPS ══════ --}}
        <nav class="rpv-chips" aria-label="Catégories">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rpv-chips__track">
                    @foreach($categories as $category)
                        <a href="#cat-{{ $category->id }}" class="rpv-chip" data-chip="{{ $category->id }}">
                            {{ \Illuminate\Support\Str::limit($category->name, 34) }}<small>{{ $category->count }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        {{-- ══════ CATEGORIES ══════ --}}
        @foreach($categories as $category)
            <section id="cat-{{ $category->id }}" class="rpv-sec" data-section="{{ $category->id }}">
                <div class="container mx-auto px-6 xl:px-0">
                    <header class="rpv-head rpv-reveal">
                        @if($category->picture)
                            <img src="{{ $category->picture }}" alt="{{ $category->name }}" class="rpv-head__img" loading="lazy" decoding="async">
                        @else
                            <div class="rpv-head__img"></div>
                        @endif

                        <div>
                            <span class="rpv-meta">
                                {{ $category->count }} {{ $category->count > 1 ? 'séances' : 'séance' }}
                                @if($category->minutes >= 60) · {{ round($category->minutes / 60) }} h de cours @elseif($category->minutes > 0) · {{ $category->minutes }} min @endif
                                @if($category->extracts->isNotEmpty()) · {{ $category->extracts->count() }} {{ $category->extracts->count() > 1 ? 'extraits offerts' : 'extrait offert' }} @endif
                            </span>
                            <h2>{{ $category->name }} @if($category->closed)<span class="rpv-soon">Bientôt</span>@endif</h2>
                            @if($category->description)
                                <p class="rpv-desc" data-desc>{{ $category->description }}</p>
                                <button type="button" class="rpv-more" data-more hidden>Lire la suite</button>
                            @endif
                        </div>

                        <div class="rpv-arrows">
                            <button type="button" class="rpv-arrow" data-prev aria-label="Précédent"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 6l-6 6 6 6"/></svg></button>
                            <button type="button" class="rpv-arrow" data-next aria-label="Suivant"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg></button>
                        </div>
                    </header>

                    <div class="rpv-row rpv-reveal">
                        <div class="rpv-track" data-track>
                            @foreach($category->extracts as $clip)
                                <button type="button" class="rpv-card" data-open-clip="{{ $category->id }}" data-index="{{ $loop->index }}">
                                    <div class="rpv-thumb">
                                        <img src="{{ $clip->poster }}" alt="{{ $clip->title }}" loading="lazy" decoding="async">
                                        <span class="rpv-badge">Extrait offert</span>
                                        <span class="rpv-play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                                    </div>
                                    <h3>{{ $clip->title }}</h3>
                                    <p>{{ $clip->coach ? 'Avec '.$clip->coach : 'Extrait de cours' }}</p>
                                </button>
                            @endforeach

                            @unless($isMember)
                                @foreach($category->teasers as $video)
                                    <a href="{{ $joinUrl }}" class="rpv-card" aria-label="{{ $video->title }}, réservé aux membres">
                                        <div class="rpv-thumb">
                                            <img src="{{ asset('storage/'.$video->image) }}" alt="" loading="lazy" decoding="async">
                                            <span class="rpv-lockicon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg></span>
                                            @if($video->length)<span class="rpv-dur">{{ $video->length }}</span>@endif
                                            <div class="rpv-lock"><span>Réservé aux membres</span></div>
                                        </div>
                                        <h3>{{ $video->title }}</h3>
                                        <p><x-edit key="videos.p3">Séance complète</x-edit></p>
                                    </a>
                                @endforeach
                            @else
                                @foreach($category->teasers as $video)
                                    <a href="{{ route('dashboard.courses.show', $video->vimeo_link) }}" class="rpv-card">
                                        <div class="rpv-thumb">
                                            <img src="{{ asset('storage/'.$video->image) }}" alt="" loading="lazy" decoding="async">
                                            @if($video->length)<span class="rpv-dur">{{ $video->length }}</span>@endif
                                            <span class="rpv-play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                                        </div>
                                        <h3>{{ $video->title }}</h3>
                                        <p><x-edit key="videos.p4">Séance complète</x-edit></p>
                                    </a>
                                @endforeach
                            @endunless

                            @if($category->count > 0)
                                <a href="{{ $joinUrl }}" class="rpv-all">
                                    <b>Les {{ $category->count }} séances<br>{{ $category->count > 1 ? 'vous attendent' : 'vous attend' }}</b>
                                    <span>{{ $isMember ? 'Voir dans mon espace' : 'Débloquer avec 14 jours offerts' }}
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        {{-- ══════ FINAL CTA ══════ --}}
        @unless($isMember)
            <section class="rpv-band">
                <div class="container mx-auto px-6 xl:px-0 rpv-reveal">
                    <span class="rpv-kicker" style="justify-content:center;">Rejoignez-nous</span>
                    <h2 style="margin-top:1rem;"><x-edit key="videos.h25">Prêt·e à dérouler <em>votre tapis&nbsp;?</em></x-edit></h2>
                    <p><x-edit key="videos.p6">Toutes les séances, de nouvelles vidéos chaque mois, un programme à planifier et l'aide de Saïda et Cyrille. 14 jours offerts, puis</x-edit> {{ \App\Models\Plan::displayPrice() }} <x-edit key="videos.p6b">par mois, sans engagement.</x-edit></p>
                    <a href="{{ $joinUrl }}" class="rpv-btn rpv-btn--gold">{{ $joinLabel }}</a>
                </div>
            </section>
        @endunless
    </div>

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
                    @unless($isMember)
                        <a href="{{ $joinUrl }}" class="rpv-btn rpv-btn--gold rpv-lb__join" style="padding:.7rem 1.2rem;">Voir la séance complète</a>
                    @endunless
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

            /* Reveal on scroll */
            const io = new IntersectionObserver((entries) => entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
            }), { rootMargin: '0px 0px -60px 0px', threshold: 0.05 });
            document.querySelectorAll('.rpv-reveal').forEach(el => io.observe(el));

            /* Rows: arrows + state */
            document.querySelectorAll('.rpv-sec').forEach(sec => {
                const track = sec.querySelector('[data-track]');
                const prev = sec.querySelector('[data-prev]'), next = sec.querySelector('[data-next]');
                if (!track) return;
                const step = () => track.clientWidth * 0.9;
                const update = () => {
                    const max = track.scrollWidth - track.clientWidth - 4;
                    if (prev) prev.disabled = track.scrollLeft <= 4;
                    if (next) next.disabled = track.scrollLeft >= max;
                };
                prev?.addEventListener('click', () => track.scrollBy({ left: -step() }));
                next?.addEventListener('click', () => track.scrollBy({ left: step() }));
                track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
                window.addEventListener('resize', update);
                update();

                const desc = sec.querySelector('[data-desc]'), more = sec.querySelector('[data-more]');
                if (desc && more && desc.scrollHeight > desc.clientHeight + 4) {
                    more.hidden = false;
                    more.addEventListener('click', () => {
                        const open = desc.classList.toggle('is-open');
                        more.textContent = open ? 'Réduire' : 'Lire la suite';
                    });
                }
            });

            /* Active chip follows the scroll */
            const chips = new Map([...document.querySelectorAll('[data-chip]')].map(c => [c.dataset.chip, c]));
            const secIO = new IntersectionObserver((entries) => entries.forEach(e => {
                if (!e.isIntersecting) return;
                chips.forEach(c => c.classList.remove('is-active'));
                const chip = chips.get(e.target.dataset.section);
                if (chip) {
                    chip.classList.add('is-active');
                    const track = chip.parentElement, cr = chip.getBoundingClientRect(), tr = track.getBoundingClientRect();
                    if (cr.left < tr.left || cr.right > tr.right) track.scrollBy({ left: cr.left - tr.left - 16, behavior: 'smooth' });
                }
            }), { rootMargin: '-40% 0px -55% 0px' });
            document.querySelectorAll('[data-section]').forEach(s => secIO.observe(s));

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
</x-layouts.guest>
