<x-layouts.guest
    title_page="{!! $seo ? $seo->title  : '' !!}"
    title="{!! $seo ?  $seo->seo_title : '' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>
    <div class="rp-page">

        {{-- ══════════════════════════════════════════════
             HERO
        ══════════════════════════════════════════════ --}}
        <div class="rp-hero" id="heroRoot">

            <video class="rp-hero__video"
                   autoplay muted loop playsinline preload="metadata"
                   poster="{{ asset('guest/img/hero.png') }}">
                <source src="{{ asset('guest/video/bandreferencepilates.mp4') }}" type="video/mp4">
            </video>

            <div class="rp-grain"></div>
            <div class="rp-hero__overlay"></div>

            <div class="rp-hero__lines" aria-hidden="true">
                <div class="rp-hero__line" style="left:20%;animation-delay:0.10s;"></div>
                <div class="rp-hero__line" style="left:40%;animation-delay:0.25s;"></div>
                <div class="rp-hero__line" style="left:60%;animation-delay:0.15s;"></div>
                <div class="rp-hero__line" style="left:80%;animation-delay:0.35s;"></div>
            </div>

            <div class="container relative mx-auto z-10 px-8 xl:px-0">
                <div class="w-full xl:w-1/2 lg:w-7/12">

                    <div class="rp-hero__label">
                        <div class="rp-hero__label-line"></div>
                        <span class="rp-hero__label-text"><x-edit key="home.span26">Pilates en ligne</x-edit></span>
                    </div>

                    <h1 class="rp-hero__title text-5xl">
                        <x-edit key="home.h11"><span class="rp-hero__word">Des</span>
                        <span class="rp-hero__word"> Vidéos</span>
                        <em class="rp-hero__word rp-hero__word--gold"> de&nbsp;Pilates</em><br>
                        <span class="rp-hero__word">pour tous </span>
                        <span class="rp-hero__word rp-hero__word--dim">en illimité.</span></x-edit>
                    </h1>

                    <p class="rp-hero__desc text-3xl">
                        <x-edit key="home.p2"><span class="rp-hero__line-wrap"><span class="rp-hero__line-inner">Par des professeurs diplômés d'État consacrant</span></span>
                        <span class="rp-hero__line-wrap"><span class="rp-hero__line-inner">leur vie à la méthode Pilates — venez partager</span></span>
                        <span class="rp-hero__line-wrap"><span class="rp-hero__line-inner">leur expérience et leur passion.</span></span></x-edit>
                    </p>

                    {{-- ── Pricing highlight badge ── --}}
                    <div class="rp-hero__price-badge">
                        <span class="rp-hero__price-badge-dot"></span>
                        <span class="rp-hero__price-badge-amount">{{ \App\Models\Plan::displayPrice() }}</span>
                        <span class="rp-hero__price-badge-period"><x-edit key="home.hero.period">/ mois</x-edit></span>
                        <span class="rp-hero__price-badge-sep"></span>
                        <span class="rp-hero__price-badge-trial"><x-edit key="home.hero.trial">14 jours offerts</x-edit></span>
                    </div>

                    <div class="rp-hero__cta">
                        <a href="{{ route('register') }}" class="rp-btn rp-btn--light rp-btn--tall rp-hero__cta-main">
                            <span class="rp-btn__main"><x-edit key="home.hero.cta">Commencez dès à présent</x-edit></span>
                        </a>
                        <a href="{{ route('who-we-are') }}" class="rp-hero__link"><x-edit key="home.hero.more">En savoir plus</x-edit></a>
                    </div>

                </div>
            </div>

            <div class="rp-hero__scroll">
                <div class="rp-hero__scroll-mouse">
                    <div class="rp-hero__scroll-ball"></div>
                </div>
                <span class="rp-hero__scroll-text"><x-edit key="home.hero.scroll">Défiler</x-edit></span>
            </div>

        </div>


        {{-- ══════════════════════════════════════════════
             SECTION 2 — Force. Souplesse. Posture.
        ══════════════════════════════════════════════ --}}
        <section class="rp-section rp-section--stone">
            <div class="container mx-auto px-6 xl:px-0">

                <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-8 mb-16">
                    <div class="xl:w-1/2">
                        <p class="rp-label sr sr-d1 mb-5"><x-edit key="home.p3">Notre philosophie</x-edit></p>
                        <h2 class="rp-heading rp-heading--xl sr sr-d2">
                            <x-edit key="home.h24">Force.<br>Souplesse.<br>
                            <em class="rp-em rp-em--teal">Posture.</em></x-edit>
                        </h2>
                    </div>
                    <div class="xl:w-5/12 xl:pb-3">
                        <p class="rp-body-text sr sr-d3">
                            <x-edit key="home.p5">Nous pensons que le mouvement doit être une source de bien-être et d'équilibre.
                            Notre studio accueille chaque niveau avec une approche bienveillante qui
                            accompagne votre progression, dans le corps comme dans l'esprit.</x-edit>
                        </p>
                    </div>
                </div>

                <div class="flex flex-col xl:flex-row gap-6 items-end">

                    <div class="xl:w-4/12 w-full sr-left sr-d2 rp-img-wrap rp-img-wrap--tall">
                        <x-edit-img key="home.img1" src="{{ asset('guest/img/section2-2.jpg') }}"  alt="Pilates group"
                             class="rp-img rp-img--bottom" />
                    </div>

                    <div class="xl:w-8/12 w-full sr-right sr-d3">
                        <div class="rp-img-wrap rp-img-wrap--medium">
                            <x-edit-img key="home.img2" src="{{ asset('guest/img/lesindispensable.jpg') }}"  alt="Pilates reformer"
                                 class="rp-img rp-img--right" />
                        </div>
                        <div class="flex justify-start mt-7">
                            <a href="{{ route('register') }}" class="rp-btn rp-btn--outline">Nous rejoindre</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        {{-- ══════════════════════════════════════════════
             SECTION 3 — Vidéos / Catégories
        ══════════════════════════════════════════════ --}}
        <section class="rp-section rp-section--white">
            <div class="container mx-auto px-6 xl:px-0">

                <div class="text-center mb-16">
                    <p class="rp-label rp-label--center sr sr-d1 mb-5"><x-edit key="home.p6">Nos cours</x-edit></p>
                    <h3 class="rp-heading rp-heading--lg sr sr-d2">
                        <x-edit key="home.h37">Découvrez nos vidéos<br>
                        <em class="rp-em rp-em--teal">créées spécialement pour vous</em></x-edit>
                    </h3>
                    <div class="rp-divider sr sr-d2 mt-8 mb-5"><x-edit key="home.cats.divider">Toutes disciplines</x-edit></div>
                    <p class="rp-body-text rp-body-text--center rp-body-text--capped sr sr-d3">
                        <x-edit key="home.p8">Des aperçus de nos cours pour vous donner un avant-goût de notre pédagogie et de notre passion du Pilates.</x-edit>
                    </p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 lg:grid-cols-3 gap-8">
                    @foreach($categories as $i => $category)
                        <div class="rp-cat-card sr sr-d{{ min($i + 2, 5) }}">
                            <img src="{{ $category->picture ? Storage::url($category->picture) : asset('guest/img/hero.png') }}"
                                 alt="{{ $category->name }}"
                                 onerror="this.onerror=null;this.src='{{ asset('guest/img/hero.png') }}'"
                                 class="rp-cat-card__img">
                            <div class="rp-cat-card__gradient"></div>
                            <div class="rp-cat-card__info">
                                <h4 class="rp-cat-card__title">{{ $category->name }}</h4>
                                <p class="rp-cat-card__desc">{{ Str::words($category->description, 12, '…') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-center mt-14">
                    <a href="{{ route('videos') }}" class="rp-btn rp-btn--outline sr"><x-edit key="home.cats.all">Voir toutes les vidéos</x-edit></a>
                </div>

            </div>
        </section>


        {{-- ══════════════════════════════════════════════
             Free extracts: anyone can watch them, no account needed
        ══════════════════════════════════════════════ --}}
        @if($clips->isNotEmpty())
            <section class="rp-section rph-clips">
                <style>
                    .rph-clips { background:#f5f0eb; }
                    .rph-head { display:flex; align-items:flex-end; justify-content:space-between; gap:1.5rem; margin-bottom:2rem; flex-wrap:wrap; }
                    .rph-arrows { display:flex; gap:.5rem; }
                    .rph-arrow { width:46px; height:46px; border-radius:50%; display:grid; place-items:center; background:#fff; border:1px solid rgba(42,36,32,.1); color:#2a2420; transition:all .2s ease; }
                    .rph-arrow:hover { background:#2a2420; color:#fff; }
                    .rph-arrow svg { width:18px; height:18px; }
                    .rph-track { display:grid; grid-auto-flow:column; grid-auto-columns:80%; gap:1.1rem; overflow-x:auto; scroll-snap-type:x mandatory; scroll-behavior:smooth; padding:.5rem 0 1.5rem; scrollbar-width:none; }
                    .rph-track::-webkit-scrollbar { display:none; }
                    @media (min-width:640px){ .rph-track { grid-auto-columns:calc((100% - 1.1rem) / 2); } }
                    @media (min-width:1024px){ .rph-track { grid-auto-columns:calc((100% - 3.3rem) / 4); } }
                    .rph-card { scroll-snap-align:start; text-align:left; }
                    .rph-thumb { position:relative; aspect-ratio:16/10; border-radius:16px; overflow:hidden; background:#e8e0d8; box-shadow:0 12px 28px -18px rgba(42,36,32,.55); transition:transform .45s cubic-bezier(.16,1,.3,1); }
                    .rph-thumb img { width:100%; height:100%; object-fit:cover; transition:transform .9s cubic-bezier(.16,1,.3,1); }
                    .rph-card:hover .rph-thumb { transform:translateY(-4px); }
                    .rph-card:hover .rph-thumb img { transform:scale(1.06); }
                    .rph-play { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); width:54px; height:54px; border-radius:50%; display:grid; place-items:center; background:rgba(255,255,255,.92); color:#2a2420; box-shadow:0 10px 30px rgba(0,0,0,.35); }
                    .rph-play svg { width:22px; height:22px; margin-left:3px; }
                    .rph-badge { position:absolute; left:.75rem; top:.75rem; font-size:10px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; padding:.35rem .6rem; border-radius:999px; background:rgba(255,255,255,.92); color:#3f7d74; }
                    .rph-card h3 { margin-top:.85rem; font-weight:600; font-size:.95rem; color:#2a2420; }
                    .rph-card p { font-size:.8rem; color:#7a6e66; margin-top:.15rem; }
                </style>
                <div class="container mx-auto px-6 xl:px-0">
                    <div class="rph-head">
                        <div>
                            <p class="rp-label sr sr-d1 mb-5"><x-edit key="home.clips.label">Extraits des vidéos</x-edit></p>
                            <h2 class="rp-heading rp-heading--md sr sr-d2"><x-edit key="home.clips.title">Regardez un avant-goût<br><em class="rp-em rp-em--teal">de nos séances</em></x-edit></h2>
                        </div>
                        <div class="rph-arrows">
                            <button type="button" class="rph-arrow" data-rph="-1" aria-label="Précédent"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 6l-6 6 6 6"/></svg></button>
                            <button type="button" class="rph-arrow" data-rph="1" aria-label="Suivant"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg></button>
                        </div>
                    </div>
                    <div class="rph-track" id="rph-track">
                        @foreach($clips as $clip)
                            <button type="button" class="rph-card" data-open-clip="{{ $clip->group }}" data-index="{{ $clip->index }}">
                                <div class="rph-thumb">
                                    <img src="{{ $clip->poster }}" alt="{{ $clip->title }}" loading="lazy" decoding="async">
                                    <span class="rph-badge"><x-edit key="home.clips.badge">Gratuit</x-edit></span>
                                    <span class="rph-play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                                </div>
                                <h3>{{ $clip->title }}</h3>
                                <p>{{ $clip->coach ? 'Avec '.$clip->coach.' · ' : '' }}{{ \Illuminate\Support\Str::limit($clip->category, 32) }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
                <script>
                    document.querySelectorAll('[data-rph]').forEach(b => b.addEventListener('click', () => {
                        const t = document.getElementById('rph-track');
                        t.scrollBy({ left: t.clientWidth * 0.9 * parseInt(b.dataset.rph, 10) });
                    }));
                </script>
            </section>
            @include('public.partials.clip-lightbox', ['clipData' => $clipData, 'joinUrl' => auth()->check() ? null : route('register')])
        @endif


        {{-- ══════════════════════════════════════════════
             SECTION 4 — Coaches
        ══════════════════════════════════════════════ --}}
        <section class="rp-section rp-section--teal">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="flex flex-col xl:flex-row items-center gap-16 xl:gap-24">

                    <div class="xl:w-3/5 w-full">
                        <p class="rp-label rp-label--brown sr sr-d1 mb-5"><x-edit key="home.p9">Nos instructeurs</x-edit></p>
                        <h2 class="rp-heading rp-heading--lg rp-heading--brown sr sr-d2 mb-5">
                            <x-edit key="home.h210">Une expertise passionnée,<br>
                            <em class="rp-em">à vos côtés</em></x-edit>
                        </h2>
                        <div class="rp-rule sr sr-d2 mb-5"></div>
                        <p class="rp-body-text rp-body-text--brown rp-body-text--faded sr sr-d3">
                            <x-edit key="home.p11">Un encadrement expert, une attention aux détails et une approche consciente
                            pour révéler le potentiel de votre corps.
                            Chaque séance est pensée pour renforcer en profondeur, améliorer la posture
                            et développer une connexion durable entre mouvement et respiration.</x-edit>
                        </p>
                    </div>

                    <div class="xl:w-2/5 w-full flex gap-5">

                        <div class="rp-coach-card sr-left sr-d2">
                            <x-edit-img key="home.img3" src="{{ asset('/guest/img/coaches/Cyrille.webp') }}"  alt="Cyrille PESCHER"
                                 class="rp-coach-card__photo" />
                            <div class="rp-coach-card__label">
                                <p class="rp-coach-card__name"><x-edit key="home.p12">Cyrille PESCHER</x-edit></p>
                                <p class="rp-coach-card__role"><x-edit key="home.p13">Formateur & Instructeur Pilates</x-edit></p>
                            </div>
                            <div class="rp-coach-card__overlay">
                                <x-edit-img key="home.img4" src="{{ asset('guest/img/icons/quotes.png') }}"  alt="quotes" class="mb-6 h-4 w-6" />
                                <p class="rp-coach-card__quote"><x-edit key="home.p14">"Le Pilates m'a appris que la force vient de l'intérieur. Je transmets cette conviction à chaque séance."</x-edit></p>
                                <a href="{{ route('who-we-are') }}#Cyrille" class="rp-coach-card__link"><x-edit key="home.coach1.more">Voir plus</x-edit></a>
                            </div>
                        </div>

                        <div class="rp-coach-card sr-right sr-d3">
                            <x-edit-img key="home.img5" src="{{ asset('/guest/img/coaches/Saida.webp') }}"  alt="Saïda SOLA"
                                 class="rp-coach-card__photo" />
                            <div class="rp-coach-card__label">
                                <p class="rp-coach-card__name"><x-edit key="home.p15">Saïda SOLA</x-edit></p>
                                <p class="rp-coach-card__role"><x-edit key="home.p16">Instructrice Pilates</x-edit></p>
                            </div>
                            <div class="rp-coach-card__overlay">
                                <x-edit-img key="home.img6" src="{{ asset('guest/img/icons/quotes.png') }}"  alt="quotes" class="mb-6 h-4 w-6" />
                                <p class="rp-coach-card__quote"><x-edit key="home.p17">"Chaque corps est unique. Mon rôle est de vous accompagner avec bienveillance vers votre meilleure version."</x-edit></p>
                                <a href="{{ route('who-we-are') }}#Saida" class="rp-coach-card__link"><x-edit key="home.coach2.more">Voir plus</x-edit></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>


        {{-- Testimonies --}}
        @livewire('public.index.testimonies')


        {{-- ══════════════════════════════════════════════
             SECTION 5 — Pricing
        ══════════════════════════════════════════════ --}}
        <section class="rp-section rp-section--sand">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="flex flex-col xl:flex-row items-start gap-12 xl:gap-16">

                    <div class="xl:w-5/12 w-full">
                        <p class="rp-label sr sr-d1 mb-5"><x-edit key="home.p18">Abonnement</x-edit></p>
                        <h2 class="rp-heading rp-heading--md sr sr-d2 mb-5">
                            <x-edit key="home.h219">Accédez à tous nos cours avec
                            <em class="rp-em rp-em--teal">un seul abonnement.</em></x-edit>
                        </h2>
                        <p class="rp-body-text sr sr-d3 mb-8">
                            <x-edit key="home.p20">Transformez votre pratique avec un accès complet à tous nos cours Pilates.
                            Développez votre force, améliorez votre souplesse et retrouvez un équilibre durable.</x-edit>
                        </p>

                        <div class="rp-trial-box sr sr-d3">
                            <p class="rp-trial-box__label">
                                <svg class="rp-trial-box__icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <x-edit key="home.trial.title">Pendant vos 14 jours gratuits</x-edit>
                            </p>
                            <ul class="rp-trial-box__list">
                                @foreach([
                                    "Accès complet à toutes les vidéos sans restriction",
                                    "Tous niveaux : débutant, intermédiaire, avancé",
                                    "Vidéos au sol, sur reformer, avec ou sans matériel",
                                    "Séances spéciales : dos, périnée, équilibre, respiration",
                                    "Programmes : femme enceinte, séniors, sportifs",
                                    "Aucune carte débitée avant la fin de l'essai",
                                    "Annulation en un clic, aucun engagement",
                                ] as $f)
                                    <li class="rp-trial-box__item">
                                        <svg class="rp-trial-box__check" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="rp-trial-box__text"><x-edit :key="'home.trial.item'.$loop->iteration">{{ $f }}</x-edit></span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="xl:w-5/12 w-full mx-auto sr-right sr-d2">
                        <div class="rp-price-card">

                            <div class="rp-price-card__badge-wrap">
                        <span class="rp-price-card__badge">
                            <svg class="rp-price-card__badge-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                            </svg>
                            <x-edit key="home.price.badge">Offre unique</x-edit>
                        </span>
                            </div>

                            <div class="rp-price-card__header">
                                <p class="rp-price-card__amount">
                                    {{ \App\Models\Plan::displayPrice() }}<span class="rp-price-card__period"><x-edit key="home.price.period">/mois</x-edit></span>
                                </p>
                                <p class="rp-price-card__subtitle"><x-edit key="home.p22">Accès illimité à tous les cours</x-edit></p>
                            </div>

                            <div class="rp-price-card__divider"></div>

                            <ul class="rp-price-card__features">
                                @foreach([
                                    "14 jours d'essai gratuit",
                                    "Accès illimité à toutes les vidéos",
                                    "Tapis, matériel, tous niveaux — pour tous",
                                    "Nouvelles vidéos chaque mois",
                                    "Annulation facile en ligne à tout moment",
                                    "Renouvellement automatique",
                                ] as $feat)
                                    <li class="rp-price-card__feature">
                                        <svg class="rp-price-card__check" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="rp-price-card__feature-text"><x-edit :key="'home.price.item'.$loop->iteration">{{ $feat }}</x-edit></span>
                                    </li>
                                @endforeach
                            </ul>

                            @guest
                                <a href="{{ route('register') }}" class="rp-btn rp-btn--teal rp-btn--full">
                                    <span class="rp-btn__main"><x-edit key="home.price.cta.guest">Commencer maintenant</x-edit></span>
                                    <span class="rp-btn__sub"><x-edit key="home.price.cta.guest.sub">14 jours gratuits · Sans engagement</x-edit></span>
                                </a>
                            @endguest

                            @auth
                                @notSubscribed('Monthly')
                                <a href="{{ route('checkout.index') }}" class="rp-btn rp-btn--teal rp-btn--full">
                                    <span class="rp-btn__main"><x-edit key="home.price.cta.user">Rejoindre maintenant</x-edit></span>
                                    <span class="rp-btn__sub"><x-edit key="home.price.cta.user.sub">14 jours gratuits · Sans engagement</x-edit></span>
                                </a>
                                @else
                                <a href="{{ route('dashboard.courses.index') }}" class="rp-btn rp-btn--teal rp-btn--full">
                                    <span class="rp-btn__main"><x-edit key="home.price.cta.member">Accéder aux cours</x-edit></span>
                                    <span class="rp-btn__sub"><x-edit key="home.price.cta.member.sub">Toutes les vidéos disponibles</x-edit></span>
                                </a>
                                @endnotSubscribed
                            @endauth

                            <p class="rp-price-card__note">
                                <x-edit key="home.p23">Vous ne serez pas facturé pendant votre essai gratuit</x-edit>
                            </p>

                        </div>
                    </div>

                </div>
            </div>
        </section>


        {{-- ══════════════════════════════════════════════
             SECTION 6 — FAQ
        ══════════════════════════════════════════════ --}}
        <section class="rp-section rp-section--white">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="flex flex-col xl:flex-row gap-14 xl:gap-20 items-start">

                    <div class="xl:w-2/6 w-full">
                        <p class="rp-label sr sr-d1 mb-5"><x-edit key="home.p24">Questions fréquentes</x-edit></p>
                        <h2 class="rp-heading rp-heading--sm sr sr-d2 mb-8">
                            <x-edit key="home.h225">On répond à vos
                            <em class="rp-em rp-em--teal">questions</em></x-edit>
                        </h2>
                        <div class="rp-img-wrap rp-img-wrap--faq sr-scale sr-d2">
                            <x-edit-img key="home.img7" src="{{ asset('guest/img/fa.jpg') }}"  alt="FAQ Pilates"
                                 class="rp-img rp-img--top" />
                        </div>
                    </div>

                    <div class="xl:w-3/5 w-full" x-data="{ open: 1 }">
                        <div class="space-y-3">
                            @php
                                $rpHomeFaqs = \App\Models\Faq::tableReady() && \App\Models\Faq::query()->exists()
                                    ? \App\Models\Faq::forHome()->get()->values()->map(fn ($f, $i) => ['id' => $i + 1, 'q' => $f->question, 'a' => $f->answer, 'db' => true])->all()
                                    : [
                                ['id'=>1,'q'=>'Le Pilates est-il adapté aux débutants ?',               'a'=>'Absolument ! Le Pilates est accessible à tous les niveaux. Nos cours débutants sont conçus pour vous initier en douceur aux fondamentaux, avec des exercices progressifs adaptés à votre rythme.'],
                                ['id'=>2,'q'=>'À quoi dois-je m\'attendre lors de ma première séance ?','a'=>'Vous découvrirez les principes de base : la respiration, l\'alignement et les mouvements fondamentaux. Nos instructeurs diplômés vous guideront pas à pas dès le départ.'],
                                ['id'=>3,'q'=>'Combien de séances par semaine sont recommandées ?',     'a'=>'Pour des résultats optimaux, 2 à 3 séances par semaine. Même une séance hebdomadaire apporte des bénéfices notables sur la posture, la souplesse et le renforcement musculaire.'],
                                ['id'=>4,'q'=>'De quel équipement ai-je besoin ?',                      'a'=>'Un simple tapis de yoga suffit pour commencer. Certaines vidéos utilisent des accessoires (ballon, theraband, petits haltères), mais nous proposons toujours des alternatives sans matériel.'],
                                ['id'=>5,'q'=>'Puis-je annuler mon abonnement à tout moment ?',        'a'=>'Oui, annulation en un seul clic depuis votre espace membre, sans justification. Aucun engagement, aucune pénalité.'],
                            ];
                            @endphp
                            @foreach($rpHomeFaqs as $faq)
                                <div class="rp-faq-item sr sr-d{{ min($faq['id'], 5) }}"
                                     :class="open === {{ $faq['id'] }} ? 'rp-faq-item--open' : ''">
                                    <button class="rp-faq-item__btn"
                                            @click="open = open === {{ $faq['id'] }} ? null : {{ $faq['id'] }}">
                            <span class="rp-faq-item__question"
                                  :class="open === {{ $faq['id'] }} ? 'rp-faq-item__question--open' : ''">
                                @if(! empty($faq['db'])){{ $faq['q'] }}@else<x-edit :key="'home.faq.q'.$faq['id']">{{ $faq['q'] }}</x-edit>@endif
                            </span>
                                        <span class="rp-faq-item__toggle"
                                              :class="open === {{ $faq['id'] }} ? 'rp-faq-item__toggle--open' : ''">
                                <svg class="rp-faq-item__toggle-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </span>
                                    </button>
                                    <div x-show="open === {{ $faq['id'] }}" x-collapse>
                                        @if(! empty($faq['db']))<div class="rp-faq-item__answer">{!! $faq['a'] !!}</div>@else<p class="rp-faq-item__answer"><x-edit :key="'home.faq.a'.$faq['id']">{{ $faq['a'] }}</x-edit></p>@endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="rp-faq-footer sr sr-d5">
                            <span class="rp-body-text rp-body-text--sm"><x-edit key="home.faq.more">Vous avez d'autres questions ?</x-edit></span>
                            <a href="{{ route('contact') }}" class="rp-btn rp-btn--outline"><x-edit key="home.faq.contact">Contactez-nous</x-edit></a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>{{-- /.rp-page --}}


    {{-- ── Hero entrance JS ── --}}
    <script>
        (function(){
            const label  = document.querySelector('.rp-hero__label');
            const line   = document.querySelector('.rp-hero__label-line');
            const text   = document.querySelector('.rp-hero__label-text');
            const words  = document.querySelectorAll('.rp-hero__word');
            const pLines = document.querySelectorAll('.rp-hero__line-inner');
            const cta    = document.querySelector('.rp-hero__cta');

            setTimeout(() => {
                label.style.opacity = '1';
                line.style.width = '28px';
                setTimeout(() => {
                    text.style.opacity = '1';
                    text.style.transform = 'translateX(0)';
                }, 420);
            }, 220);

            words.forEach((w, i) => {
                w.style.transition = `opacity 0.7s cubic-bezier(0.16,1,0.3,1) ${0.5 + i * 0.09}s,
                              transform 0.7s cubic-bezier(0.16,1,0.3,1) ${0.5 + i * 0.09}s`;
                setTimeout(() => {
                    w.style.opacity = '1';
                    w.style.transform = 'translateY(0) rotate(0deg)';
                }, 40);
            });

            pLines.forEach((l, i) => {
                l.style.transition = `opacity 0.65s ease ${1.25 + i * 0.15}s,
                              transform 0.65s ease ${1.25 + i * 0.15}s`;
                setTimeout(() => {
                    l.style.opacity = '1';
                    l.style.transform = 'translateY(0)';
                }, 40);
            });

            cta.style.transition = 'opacity 0.7s ease 1.85s, transform 0.7s ease 1.85s';
            setTimeout(() => {
                cta.style.opacity = '1';
                cta.style.transform = 'translateY(0)';
            }, 40);
        })();
    </script>

    {{-- ── Scroll-reveal JS ── --}}
    <script>
        (function(){
            const io = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('visible');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('.sr, .sr-left, .sr-right, .sr-scale')
                .forEach(el => io.observe(el));
        })();
    </script>


    @push('modals')
        <script>
            const Slider = document.getElementById('slider');
            function videoselector(videoLink, Parmuted) {
                Slider.src = videoLink;
                Slider.muted = Parmuted != 1;
            }
        </script>
        <script src="https://vjs.zencdn.net/7.19.2/video.min.js"></script>
    @endpush

</x-layouts.guest>
