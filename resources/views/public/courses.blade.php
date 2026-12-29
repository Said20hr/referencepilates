<x-layouts.guest
    title_page="{!! $seo ? $seo->title  : 'Nos vidéos' !!}"
    title="{!! $seo ?  $seo->seo_title : 'Nos vidéos de Pilates' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>
    @php
        $firstClip = $categories->flatMap(fn ($c) => $c->extracts->values()->map(fn ($x, $i) => [$c, $x, $i]))->first(fn ($row) => $row[1]->poster)
            ?? $categories->flatMap(fn ($c) => $c->extracts->values()->map(fn ($x, $i) => [$c, $x, $i]))->first();
        $joinUrl   = $isMember ? route('dashboard.courses.index') : route('register');
        $clipData  = [];
        foreach ($categories as $c) {
            $clipData[$c->id] = ['name' => $c->label, 'clips' => $c->extracts->map(fn ($x) => \App\Http\Controllers\Public\CoursesController::playerData($x))->values()];
        }
        // Visitors see a row per category that has free extracts; the others are listed at the end.
        $rows      = $isMember ? $categories : $categories->filter(fn ($c) => $c->extracts->isNotEmpty())->values();
        $others    = $isMember ? collect() : $categories->filter(fn ($c) => $c->extracts->isEmpty())->values();
        $user      = auth()->user();
        $trialDays = \App\Models\Plan::TRIAL_DAYS;
        $hasOffer  = ! $isMember && (! $user || $user->canHaveTrial()); // the free trial is for a first subscription
        $joinLabel = match (true) {
            $isMember     => 'Accéder à mes vidéos',
            $user !== null => "S'abonner maintenant",
            default       => "Essayer gratuitement pendant {$trialDays} jours",
        };
    @endphp

    <style>
        .rpv { --teal:#3d7b74; --teal-d:#336660; --teal-l:#90cdc5; --gold:#c8a96a; --ink:#2a2420; --muted:#6b5d53; --sand:#f5f0eb; --card:#fffdfa; }
        .rpv { background:var(--sand); }
        .rpv * { box-sizing:border-box; }

        /* Hero */
        .rpv-hero { position:relative; overflow:hidden; color:#fff; padding:7.5rem 0 3.5rem; }
        .rpv-hero__bg { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center 30%; transform:scale(1.04); }
        .rpv-hero__shade { position:absolute; inset:0; background:linear-gradient(100deg, rgba(28,22,18,.95) 0%, rgba(28,22,18,.86) 50%, rgba(28,22,18,.6) 100%); }
        .rpv-hero__grid { position:relative; display:grid; gap:3rem; align-items:center; }
        @media (min-width:768px){ .rpv-hero { padding:9rem 0 5rem; } }
        @media (min-width:1024px){ .rpv-hero__grid { grid-template-columns: 1.05fr .95fr; } }
        .rpv-kicker { display:inline-flex; align-items:center; gap:.6rem; font-size:11px; letter-spacing:.28em; text-transform:uppercase; color:var(--gold); font-weight:600; }
        .rpv-kicker::before { content:""; width:28px; height:1px; background:currentColor; }
        .rpv-hero h1 { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:clamp(2rem, 5vw, 3.8rem); line-height:1.05; margin:1rem 0 1.1rem; letter-spacing:-.01em; }
        .rpv-hero h1 em { color:var(--teal-l); font-style:italic; }
        .rpv-hero p.lead { color:rgba(255,255,255,.92); font-size:1.05rem; line-height:1.7; max-width:34rem; }
        .rpv-stats { display:flex; flex-wrap:wrap; gap:1.75rem; margin-top:2rem; }
        .rpv-stat b { display:block; font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:2rem; line-height:1; }
        .rpv-stat span { font-size:13px; color:rgba(255,255,255,.8); letter-spacing:.04em; }
        .rpv-cta { display:flex; flex-wrap:wrap; align-items:center; gap:1rem; margin-top:2.2rem; }
        .rpv-btn { display:inline-flex; align-items:center; gap:.6rem; border-radius:999px; padding:.95rem 1.6rem; font-weight:600; font-size:.92rem; transition:transform .25s ease, background .25s ease, box-shadow .25s ease; }
        .rpv-btn--gold { background:var(--gold); color:#1f1a16; box-shadow:0 10px 30px -10px rgba(200,169,106,.7); }
        .rpv-btn--gold:hover { transform:translateY(-2px); background:#d4b77c; }
        .rpv-btn--ghost { border:1px solid rgba(255,255,255,.35); color:#fff; }
        .rpv-btn--ghost:hover { background:rgba(255,255,255,.1); }
        @media (max-width:479px){ .rpv-cta .rpv-btn { width:100%; justify-content:center; text-align:center; padding-inline:1rem; } .rpv-cta .rpv-btn svg { display:none; } .rpv-stats { display:grid; grid-template-columns:repeat(3, auto); justify-content:space-between; gap:1rem; } .rpv-stat b { font-size:1.6rem; } }

        /* Featured extract */
        .rpv-feature { width:100%; }
        .rpv-feature .rp-session__thumb { border-radius:22px; box-shadow:0 30px 80px -25px rgba(0,0,0,.7); outline:1px solid rgba(255,255,255,.14); }
        .rpv-feature .rp-session__title { color:#fff; font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.35rem; margin-top:1rem; }
        .rpv-feature .rp-session__note { color:rgba(255,255,255,.8); font-size:.9rem; }
        .rpv-feature .rp-session__play { width:68px; height:68px; }

        /* Category menu, stays under the header */
        .rpv-chips { position:sticky; top:var(--rp-nav-h, 72px); z-index:30; background:rgba(245,240,235,.96); border-bottom:1px solid rgba(42,36,32,.07); }
        .rpv-chips__track { display:flex; gap:.5rem; overflow-x:auto; padding:.75rem 0; scrollbar-width:none; overscroll-behavior-x:contain; }
        .rpv-chips__track::-webkit-scrollbar { display:none; }
        .rpv-chip { position:relative; flex:none; display:inline-flex; align-items:center; min-height:44px; white-space:nowrap; padding:.5rem 1.1rem; border-radius:999px; font-size:.88rem; font-weight:600; color:#5c4a3e; background:#fff; border:1px solid rgba(42,36,32,.12); transition:background .25s ease, color .25s ease, border-color .25s ease; }
        .rpv-chip:hover { color:var(--ink); border-color:rgba(42,36,32,.35); }
        .rpv-chip.is-active { background:var(--teal-d); border-color:var(--teal-d); color:#fff; }
        .rpv-chip small { font-size:.78rem; font-weight:500; margin-left:.4rem; }
        .rpv :is(a, button):focus-visible { outline:3px solid var(--gold); outline-offset:3px; }

        /* Category section */
        .rpv-sec { padding:4rem 0 1rem; scroll-margin-top:calc(var(--rp-nav-h, 72px) + 69px); }
        .rpv-sec + .rpv-sec { border-top:1px solid rgba(42,36,32,.06); }
        .rpv-head { display:grid; gap:1.5rem; align-items:center; margin-bottom:1.75rem; }
        @media (min-width:768px){ .rpv-head { grid-template-columns: 180px 1fr auto; gap:2rem; } }
        .rpv-head__img { width:100%; aspect-ratio:4/3; border-radius:18px; object-fit:cover; background:#e8e0d8; box-shadow:0 14px 30px -18px rgba(42,36,32,.5); }
        @media (max-width:767px){ .rpv-head__img { display:none; } }
        .rpv-meta { font-size:11px; letter-spacing:.22em; text-transform:uppercase; color:var(--teal-d); font-weight:700; }
        .rpv-head h2 { font-family:'Fraunces', Georgia, serif; font-weight:400; color:var(--ink); font-size:clamp(1.6rem, 3vw, 2.2rem); line-height:1.15; margin:.4rem 0 .5rem; }
        .rpv-desc { color:var(--muted); font-size:.95rem; line-height:1.7; max-width:46rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .rpv-desc.is-open { -webkit-line-clamp:unset; }
        .rpv-full { color:var(--muted); font-size:.85rem; margin:-.2rem 0 .5rem; }
        .rpv-more { min-height:32px; font-size:.82rem; font-weight:600; color:var(--teal-d); margin-top:.3rem; }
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
        .rpv-all { align-self:start; scroll-snap-align:start; display:flex; flex-direction:column; justify-content:center; gap:.6rem; aspect-ratio:16/9; border-radius:16px; padding:1.4rem; background:linear-gradient(135deg, var(--teal), #2f5f58); color:#fff; transition:transform .45s cubic-bezier(.16,1,.3,1); }
        .rpv-all:hover { transform:translateY(-4px); }
        .rpv-all b { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.5rem; line-height:1.15; }
        .rpv-all span { font-size:.85rem; opacity:.85; display:inline-flex; align-items:center; gap:.4rem; }
        .rpv-soon { display:inline-block; margin-left:.5rem; font-size:10px; letter-spacing:.12em; text-transform:uppercase; padding:.3rem .6rem; border-radius:999px; background:rgba(200,169,106,.2); color:#8a6d33; vertical-align:middle; }

        /* Other categories */
        .rpv-others-title { font-family:'Fraunces', Georgia, serif; font-weight:400; color:var(--ink); font-size:clamp(1.6rem, 3vw, 2.2rem); margin:.4rem 0 1.5rem; }
        .rpv-others { display:grid; gap:1.1rem; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); padding-bottom:2rem; }
        .rpv-other { position:relative; display:block; aspect-ratio:4/3; border-radius:18px; overflow:hidden; background:#3a2f28; }
        .rpv-other img { width:100%; height:100%; object-fit:cover; transition:transform .9s cubic-bezier(.16,1,.3,1); }
        .rpv-other:hover img { transform:scale(1.05); }
        .rpv-other__shade { position:absolute; inset:0; background:linear-gradient(180deg, transparent 35%, rgba(20,16,13,.8)); }
        .rpv-other__text { position:absolute; left:1.1rem; right:1.1rem; bottom:1rem; color:#fff; }
        .rpv-other__text b { display:block; font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.25rem; line-height:1.2; }
        .rpv-other__text span { font-size:.8rem; opacity:.8; }

        /* Final band */
        .rpv-band { margin:3rem 0 0; padding:4.5rem 0; background:linear-gradient(120deg, #2a2420, #3a2f28); color:#fff; text-align:center; }
        .rpv-band h2 { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:clamp(1.8rem, 4vw, 2.8rem); line-height:1.15; }
        .rpv-band h2 em { color:var(--teal-l); }
        .rpv-band p { color:rgba(255,255,255,.75); margin:1rem auto 2rem; max-width:34rem; line-height:1.7; }

        /* Reveal: a light slide only. The content itself is never hidden, so a jump to a category shows no blank area. */
        .rpv-reveal { transform:translateY(16px); transition:transform .5s cubic-bezier(.16,1,.3,1); }
        .rpv-reveal.is-in { transform:none; }
        @media (prefers-reduced-motion: reduce){
            .rpv-reveal { transform:none; transition:none; }
            .rpv-track { scroll-behavior:auto; }
        }
    </style>

    <div class="rpv">

        {{-- ══════ HERO ══════ --}}
        <section class="rpv-hero">
            <x-edit-img key="videos.img1" web="videos-hero" sizes="100vw" src="{{ asset('guest/img/66d7e4284e1d90fb758.jpg') }}"  alt="" class="rpv-hero__bg" fetchpriority="high" />
            <div class="rpv-hero__shade"></div>

            <div class="container mx-auto px-6 xl:px-0">
                <div class="rpv-hero__grid">
                    <div>
                        <span class="rpv-kicker">Nos vidéos</span>
                        <h1><x-edit key="videos.h11">Le Pilates chez vous,<br><em>à votre rythme.</em></x-edit></h1>
                        <p class="lead">
                            <x-edit key="videos.p2">Gagnez en mobilité, renforcez votre corps et améliorez votre posture grâce à nos séances
                            de Pilates guidées par Saïda et Cyrille, accessibles où que vous soyez.</x-edit>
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
                            @if($rows->isNotEmpty())
                                <a href="#seances" class="rpv-btn rpv-btn--ghost">Découvrir les séances</a>
                            @endif
                        </div>
                        @unless($isMember)<x-offer dark class="mt-6"/>@endunless
                    </div>

                    @if($firstClip)
                        @php [$fc, $fx, $fi] = $firstClip; @endphp
                        <x-video-card class="rpv-feature" eager :title="$fx->title" :group="$fc->id" :index="$fi"
                                      :poster="$fx->poster" :poster-small="$fx->posterSmall" :coach="$fx->coach"
                                      :level="$fx->level" :duration="$fx->duration"/>
                    @endif
                </div>
            </div>
        </section>

        {{-- ══════ CATEGORY CHIPS ══════ --}}
        <nav class="rpv-chips" id="seances" aria-label="Catégories">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rpv-chips__track">
                    @foreach($rows as $category)
                        <a href="#cat-{{ $category->id }}" class="rpv-chip" data-chip="{{ $category->id }}">
                            {{ $category->label }}<small>{{ $category->count }}<span class="sr-only"> séances</span></small>
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        {{-- ══════ CATEGORIES ══════ --}}
        @foreach($rows as $category)
            <section id="cat-{{ $category->id }}" class="rpv-sec" data-section="{{ $category->id }}">
                <div class="container mx-auto px-6 xl:px-0">
                    <header class="rpv-head rpv-reveal">
                        @if($category->picture)
                            <img src="{{ $category->picture }}" alt="" width="180" height="135" class="rpv-head__img" loading="lazy" decoding="async">
                        @else
                            <div class="rpv-head__img"></div>
                        @endif

                        <div>
                            <span class="rpv-meta">
                                {{ $category->count }} {{ $category->count > 1 ? 'séances' : 'séance' }}
                                @if($category->minutes >= 60) · {{ round($category->minutes / 60) }} h de cours @elseif($category->minutes > 0) · {{ $category->minutes }} min @endif
                                @if($category->extracts->isNotEmpty()) · {{ $category->extracts->count() }} {{ $category->extracts->count() > 1 ? 'extraits des vidéos' : 'extrait de vidéo' }} @endif
                            </span>
                            <h2>{{ $category->label }} @if($category->closed)<span class="rpv-soon">Bientôt</span>@endif</h2>
                            @if($category->label !== $category->name)<p class="rpv-full">{{ $category->name }}</p>@endif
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
                                <x-video-card :title="$clip->title" :group="$category->id" :index="$loop->index"
                                              :poster="$clip->poster" :poster-small="$clip->posterSmall" :coach="$clip->coach"
                                              :level="$clip->level" :duration="$clip->duration"/>
                            @endforeach

                            @if($isMember)
                                @foreach($category->teasers as $video)
                                    <x-video-card :title="$video->title" :href="route('dashboard.courses.show', $video->vimeo_link)"
                                                  :poster="$video->image ? asset('storage/'.$video->image) : null" :duration="$video->length" note="Séance complète"/>
                                @endforeach
                            @endif

                            @if($category->count > 0)
                                <a href="{{ $joinUrl }}" class="rpv-all">
                                    <b>Les {{ $category->count }} séances<br>{{ $category->count > 1 ? 'vous attendent' : 'vous attend' }}</b>
                                    <span>{{ $isMember ? 'Voir dans mon espace' : ($hasOffer ? "Débloquer avec {$trialDays} jours offerts" : 'Débloquer toutes les séances') }}
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        {{-- ══════ OTHER CATEGORIES (no free extract yet) ══════ --}}
        @if($others->isNotEmpty())
            <section class="rpv-sec">
                <div class="container mx-auto px-6 xl:px-0 rpv-reveal">
                    <span class="rpv-meta"><x-edit key="videos.others.label">Et aussi, pour les membres</x-edit></span>
                    <h2 class="rpv-others-title"><x-edit key="videos.others.title">D'autres programmes complets</x-edit></h2>
                    <div class="rpv-others">
                        @foreach($others as $category)
                            <a href="{{ $joinUrl }}" class="rpv-other">
                                @if($category->picture)<img src="{{ $category->picture }}" alt="" loading="lazy" decoding="async">@endif
                                <div class="rpv-other__shade"></div>
                                <div class="rpv-other__text">
                                    <b>{{ $category->label }}</b>
                                    <span>{{ $category->count }} {{ $category->count > 1 ? 'séances' : 'séance' }}@if($category->minutes >= 60) · {{ round($category->minutes / 60) }} h de cours @endif</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ══════ FINAL CTA ══════ --}}
        @unless($isMember)
            <section class="rpv-band">
                <div class="container mx-auto px-6 xl:px-0 rpv-reveal">
                    <span class="rpv-kicker" style="justify-content:center;">Rejoignez-nous</span>
                    <h2 style="margin-top:1rem;"><x-edit key="videos.h25">Prêt·e à dérouler <em>votre tapis&nbsp;?</em></x-edit></h2>
                    <p><x-edit key="videos.p6">Toutes les séances, de nouvelles vidéos chaque mois, un programme à planifier et l'aide de Saïda et Cyrille.</x-edit></p>
                    <a href="{{ $joinUrl }}" class="rpv-btn rpv-btn--gold">{{ $joinLabel }}</a>
                    <x-offer dark class="mt-6"/>
                </div>
            </section>
        @endunless
    </div>

    @include('public.partials.clip-lightbox', ['clipData' => $clipData, 'joinUrl' => $isMember ? null : $joinUrl, 'joinLabel' => $joinLabel])

    <script>
        (function () {
            'use strict';


            /* Reveal on scroll */
            const io = new IntersectionObserver((entries) => entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
            }), { rootMargin: '0px 0px 25% 0px' });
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
                    if (prev) prev.parentElement.style.visibility = max > 0 ? '' : 'hidden';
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

            /* The menu follows the scroll: the active category is the last one whose title passed under the menu. */
            const bar = document.querySelector('.rpv-chips');
            const chips = [...document.querySelectorAll('[data-chip]')]
                .map(chip => ({ chip, section: document.getElementById('cat-' + chip.dataset.chip) }));
            let current = null;
            const follow = () => {
                const line = bar.getBoundingClientRect().bottom + 24;
                const next = chips.filter(c => c.section.getBoundingClientRect().top <= line).pop() || chips[0];
                if (!next || next === current) return;
                current = next;
                chips.forEach(c => {
                    c.chip.classList.toggle('is-active', c === next);
                    if (c === next) c.chip.setAttribute('aria-current', 'true'); else c.chip.removeAttribute('aria-current');
                });
                const track = next.chip.parentElement, cr = next.chip.getBoundingClientRect(), tr = track.getBoundingClientRect();
                if (cr.left < tr.left || cr.right > tr.right) track.scrollTo({ left: track.scrollLeft + cr.left - tr.left - 16 });
            };
            let queued = false;
            window.addEventListener('scroll', () => {
                if (queued) return;
                queued = true;
                requestAnimationFrame(() => { queued = false; follow(); });
            }, { passive: true });
            // The menu sits exactly under the header, whatever its height on this screen.
            const fit = () => {
                document.documentElement.style.setProperty('--rp-nav-h', document.querySelector('.rp-nav').offsetHeight + 'px');
                follow();
            };
            window.addEventListener('resize', fit);
            fit();

        })();
    </script>
</x-layouts.guest>
