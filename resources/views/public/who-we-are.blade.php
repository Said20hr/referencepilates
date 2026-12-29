<x-layouts.guest
    title_page="Qui sommes-nous"
    title="Qui sommes-nous | Référence Pilates"
    description="Découvrez l'équipe de Référence Pilates — Cyrille et Saïda, instructeurs passionnés au service de votre progression."
>

    {{-- ══════ HERO ══════ --}}
    <div class="rp-videos-hero rp-about-hero">
        <x-edit-img key="about.img1" web="hero" fetchpriority="high" sizes="100vw" src="{{ asset('guest/img/hero.png') }}" 
             alt="Qui sommes-nous" class="rp-videos-hero__bg" />
        <div class="absolute inset-0 bg-black/55"></div>
        <div class="rp-grain"></div>
        <div class="container relative z-10 mx-auto px-6 xl:px-0 text-center xl:py-16">
            <p class="rp-label rp-label--center mb-4" style="color:#e8dfd5;"><x-edit key="about.p1">Notre histoire</x-edit></p>
            <h1 class="rp-videos-hero__title" style="color:#fff;">
                <x-edit key="about.h12">À propos de<br><em class="rp-em" style="color:#90cdc5;">Référence Pilates</em></x-edit>
            </h1>
            <p class="rp-videos-hero__desc" style="color:rgba(255,255,255,0.85);">
                <x-edit key="about.p3">Nous accompagnons chaque personne vers une pratique plus consciente,<br>plus forte et plus équilibrée.</x-edit>
            </p>

            {{-- ══════ Conditional pricing + CTA ══════ --}}
            @guest
                <div class="inline-flex items-center gap-4 bg-white/10 border-2 border-[#c8a96a]/70
                            backdrop-blur-sm rounded-full px-8 py-4 mt-7 mx-auto shadow-lg shadow-black/30">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#c8a96a] shrink-0"></span>
                    <span class="rp-heading" style="font-size:2.1rem;line-height:1;color:#fff;">{{ \App\Models\Plan::displayPrice() }}</span>
                    <span class="rp-body-text" style="font-size:16px;color:rgba(255,255,255,0.8);">/ mois</span>
                    <span class="w-px h-6 bg-white/25"></span>
                    <span class="rp-label" style="font-size:12px;margin:0;color:#c8a96a;">{{ \App\Models\Plan::TRIAL_DAYS }} jours offerts</span>
                </div>

                <div class="flex justify-center mt-6">
                    <a href="{{ route('register') }}" class="rp-btn rp-btn--light rp-btn--tall">
                        <span class="rp-btn__main">Commencer dès maintenant</span>
                    </a>
                </div>

            @else
                @php
                    $user         = auth()->user();
                    $hasActiveSub = $user->hasAccess();
                @endphp

                @unless($hasActiveSub)
                    <div class="inline-flex items-center gap-4 bg-white/10 border-2 border-[#c8a96a]/70
                                backdrop-blur-sm rounded-full px-8 py-4 mt-7 mx-auto shadow-lg shadow-black/30">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#c8a96a] shrink-0"></span>
                        <span class="rp-heading" style="font-size:2.1rem;line-height:1;color:#fff;">{{ \App\Models\Plan::displayPrice() }}</span>
                        <span class="rp-body-text" style="font-size:16px;color:rgba(255,255,255,0.8);">/ mois</span>
                        <span class="w-px h-6 bg-white/25"></span>
                        <span class="rp-label" style="font-size:12px;margin:0;color:#c8a96a;">Accès illimité</span>
                    </div>

                    <div class="flex justify-center mt-6">
                        <a href="{{ route('checkout.index') }}" class="rp-btn rp-btn--light rp-btn--tall">
                            <span class="rp-btn__main">S'abonner maintenant</span>
                        </a>
                    </div>
                @endunless
            @endguest

        </div>
    </div>


    <div style="background:#f5f0eb;">

        {{-- ══════ SECTION 1 — Notre approche ══════ --}}
        <section class="rp-about-section">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-about-split">
                    <div class="rp-about-split__text">
                        <p class="rp-label mb-4"><x-edit key="about.p4">Notre philosophie</x-edit></p>
                        <h2 class="rp-heading rp-heading--xl mb-6"><x-edit key="about.h25">Notre approche<br>du mouvement</x-edit></h2>
                        <p class="rp-body-text mb-4">
                            <x-edit key="about.p6">Nous croyons en un Pilates fondé sur la précision, la compréhension et le respect de
                            l'intégrité physique. Chaque séance est conçue pour renforcer les muscles profonds,
                            améliorer l'alignement et développer une conscience corporelle durable.</x-edit>
                        </p>
                        <p class="rp-body-text">
                            <x-edit key="about.p7">Notre objectif n'est pas seulement de vous faire bouger, mais de vous apprendre à
                            bouger mieux.</x-edit>
                        </p>
                    </div>
                    <div class="rp-about-split__img-wrap">
                        <x-edit-img key="about.img2" web="mouvement" loading="lazy" sizes="(min-width:1024px) 600px, 92vw" src="{{ asset('guest/img/sec2-1.jpg') }}" 
                             alt="Approche du mouvement" class="rp-about-split__img" />
                    </div>
                </div>
            </div>
        </section>


        {{-- ══════ SECTION 2 — Passion / large image ══════ --}}
        <section class="rp-about-section" style="background:#fff; padding-bottom:0;">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-about-passion max-w-7xl">
                    <div class="rp-about-passion__text">
                        <p class="rp-label mb-4"><x-edit key="about.p8">Notre histoire</x-edit></p>
                        <h2 class="rp-heading rp-heading--xl mb-6"><x-edit key="about.h29">Une passion transmise<br>depuis des décennies</x-edit></h2>
                        <p class="rp-body-text rp-body-text--faded mb-4 max-w-7xl">
                            <x-edit key="about.p10">Notre parcours s'est construit autour d'une même conviction : le mouvement est un outil puissant lorsqu'il est enseigné avec intelligence.</x-edit>
                        </p>
                        <p class="rp-body-text rp-body-text--faded">
                            <x-edit key="about.p11">De la préparation physique à l'enseignement spécialisé du Pilates, nous avons développé une approche pédagogique structurée, accessible et exigeante, destinée à accompagner chaque pratiquant dans sa progression.</x-edit>
                        </p>
                    </div>
                </div>
            </div>
            <div class="rp-about-fullimg-wrap">
                <x-edit-img key="about.img3" src="{{ asset('guest/img/c81125a9f35e4ad402b39c5e36025be7091c6f3e.jpg') }}" 
                     alt="Studio Pilates" class="rp-about-fullimg" />
            </div>
        </section>


        {{-- ══════ SECTION 3 — Cyrille ══════ --}}
        <section class="rp-about-section">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-about-coach rp-about-coach--reverse">
                    <div class="rp-about-coach__text">
                        <p class="rp-label mb-3"><x-edit key="about.p12">Instructeur</x-edit></p>
                        <h2 class="rp-heading rp-heading--xl mb-6">
                            <x-edit key="about.h213">Cyrille est là<br>pour vous guider<br>vers le bon geste</x-edit>
                        </h2>
                        <p class="rp-body-text mb-4">
                            <x-edit key="about.p14">Diplômé d'État depuis 1994, Cyrille a consacré sa vie professionnelle à l'étude du
                            corps, de l'anatomie et de la performance physique. Formateur Pilates depuis 2007, il
                            transmet la méthode originelle avec rigueur, pédagogie et exigence, en veillant à ce
                            que chaque pratiquant trouve l'adaptation qui respecte son intégrité physique.</x-edit>
                        </p>
                        <p class="rp-body-text">
                            <x-edit key="about.p15">Son approche allie précision, compréhension et progression intelligente — toujours à
                            vos côtés, séance après séance.</x-edit>
                        </p>
                    </div>
                    <div class="rp-about-coach__visual">
                        <div class="rp-about-coach__photo-wrap">
                            <x-edit-img key="about.img4" src="{{ asset('/guest/img/coaches/Cyrille.webp') }}" 
                                 alt="Cyrille" class="rp-about-coach__photo" />
                        </div>
                        <div class="rp-about-badge rp-about-badge--tl rp-about-badge--float-1">
                            <span class="rp-about-badge__icon">⭐</span>
                            <span>Exigence &amp; précision</span>
                        </div>
                        <div class="rp-about-badge rp-about-badge--tr rp-about-badge--float-2">
                            <span class="rp-about-badge__icon">📚</span>
                            <span>Pédagogie claire</span>
                        </div>
                        <div class="rp-about-badge rp-about-badge--bl rp-about-badge--float-3">
                            <span class="rp-about-badge__icon">🎯</span>
                            <span>Adaptation personnalisée</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- ══════ SECTION 4 — Saïda ══════ --}}
        <section class="rp-about-section" style="background:#fff;">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-about-coach">
                    <div class="rp-about-coach__visual">
                        <div class="rp-about-coach__photo-wrap">
                            <x-edit-img key="about.img5" src="{{ asset('/guest/img/coaches/Saida.webp') }}" 
                                 alt="Saïda" class="rp-about-coach__photo" />
                        </div>
                        <div class="rp-about-badge rp-about-badge--tl rp-about-badge--float-2">
                            <span class="rp-about-badge__icon">✅</span>
                            <span>Adaptation à chaque niveau</span>
                        </div>
                        <div class="rp-about-badge rp-about-badge--tr rp-about-badge--float-1">
                            <span class="rp-about-badge__icon">🎧</span>
                            <span>Bienveillance et écoute</span>
                        </div>
                        <div class="rp-about-badge rp-about-badge--bl rp-about-badge--float-3">
                            <span class="rp-about-badge__icon">💬</span>
                            <span>Transmission claire et accessible</span>
                        </div>
                    </div>
                    <div class="rp-about-coach__text">
                        <p class="rp-label mb-3"><x-edit key="about.p16">Instructrice</x-edit></p>
                        <h2 class="rp-heading rp-heading--xl mb-6">
                            <x-edit key="about.h217">Saïda est là<br>pour vous accompagner<br>pas à pas</x-edit>
                        </h2>
                        <p class="rp-body-text mb-4">
                            <x-edit key="about.p18">Diplômée d'État et instructrice depuis 2012, Saïda accompagne chaque élève avec
                            enthousiasme et exigence. Son expérience du terrain nourrit un enseignement structuré,
                            précis et accessible, où la progression se construit dans l'écoute et l'adaptation.</x-edit>
                        </p>
                        <p class="rp-body-text">
                            <x-edit key="about.p19">Sa priorité : vous faire aimer le Pilates tout en respectant votre rythme et votre
                            corps — à chaque séance, à vos côtés.</x-edit>
                        </p>
                    </div>
                </div>
            </div>
        </section>


        {{-- ══════ SECTION 5 — Pourquoi nous ══════ --}}
        <section class="rp-about-section">
            <div class="container mx-auto px-6 xl:px-0">

                <div class="text-center mb-14">
                    <p class="rp-label rp-label--center mb-3"><x-edit key="about.p20">Nos engagements</x-edit></p>
                    <h2 class="rp-heading rp-heading--lg mb-4"><x-edit key="about.h221">Pourquoi choisir<br>Référence Pilates ?</x-edit></h2>
                    <p class="rp-body-text rp-body-text--center rp-body-text--capped">
                        <x-edit key="about.p22">Choisir un studio Pilates, c'est choisir une méthode, une pédagogie et une vision du mouvement.<br>
                        Chez Référence Pilates, chaque détail est pensé pour vous offrir une pratique exigeante, accessible et durable.</x-edit>
                    </p>
                </div>

                <div class="rp-about-why">
                    <div class="rp-about-why__item">
                        <div class="rp-about-why__num">01</div>
                        <h3 class="rp-about-why__title"><x-edit key="about.h323">Une expertise reconnue</x-edit></h3>
                        <p class="rp-about-why__desc"><x-edit key="about.p24">Diplômés d'État et spécialisés depuis plus de 25 ans dans l'étude du corps et du mouvement, nous mettons notre expérience au service de votre progression.</x-edit></p>
                    </div>
                    <div class="rp-about-why__item">
                        <div class="rp-about-why__num">02</div>
                        <h3 class="rp-about-why__title"><x-edit key="about.h325">Une pédagogie claire et exigeante</x-edit></h3>
                        <p class="rp-about-why__desc"><x-edit key="about.p26">Chaque mouvement est expliqué avec précision : respiration, placements, points d'attention et adaptations. Nous croyons qu'un exercice compris est un exercice maîtrisé.</x-edit></p>
                    </div>
                    <div class="rp-about-why__item">
                        <div class="rp-about-why__num">03</div>
                        <h3 class="rp-about-why__title"><x-edit key="about.h327">Une approche respectueuse et efficace</x-edit></h3>
                        <p class="rp-about-why__desc"><x-edit key="about.p28">Même lorsque certaines séances ciblent des zones spécifiques, notre approche reste globale. Le Pilates engage l'ensemble du corps, améliore la posture et renforce l'équilibre.</x-edit></p>
                    </div>
                </div>

            </div>
        </section>


        {{-- ══════ SECTION 6 — 4 pillars ══════ --}}
        <section class="rp-about-section" style="background:#fff;">
            <div class="container mx-auto px-6 xl:px-0">
                <div class="rp-about-pillars">
                    <div class="rp-about-pillar">
                        <div class="rp-about-pillar__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="rp-about-pillar__title"><x-edit key="about.h329">Précision</x-edit></h3>
                        <p class="rp-about-pillar__desc"><x-edit key="about.p30">Chaque mouvement est expliqué avec rigueur pour garantir efficacité et sécurité.</x-edit></p>
                    </div>
                    <div class="rp-about-pillar">
                        <div class="rp-about-pillar__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                        </div>
                        <h3 class="rp-about-pillar__title"><x-edit key="about.h331">Progression</x-edit></h3>
                        <p class="rp-about-pillar__desc"><x-edit key="about.p32">Des niveaux adaptés pour évoluer à votre rythme.</x-edit></p>
                    </div>
                    <div class="rp-about-pillar">
                        <div class="rp-about-pillar__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/></svg>
                        </div>
                        <h3 class="rp-about-pillar__title"><x-edit key="about.h333">Conscience</x-edit></h3>
                        <p class="rp-about-pillar__desc"><x-edit key="about.p34">Respiration, contrôle et qualité du geste au cœur de chaque séance.</x-edit></p>
                    </div>
                    <div class="rp-about-pillar">
                        <div class="rp-about-pillar__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                        </div>
                        <h3 class="rp-about-pillar__title"><x-edit key="about.h335">Accessibilité</x-edit></h3>
                        <p class="rp-about-pillar__desc"><x-edit key="about.p36">Une pédagogie claire pour rendre la méthode compréhensible à tous.</x-edit></p>
                    </div>
                </div>
            </div>
        </section>


        {{-- ══════ SECTION 7 — CTA banner ══════ --}}
        <section class="rp-about-cta">
            <x-edit-img key="about.img6" src="{{ asset('guest/img/haut de page.webp') }}"  alt="Studio" class="rp-about-cta__bg" />
            <div class="rp-about-cta__overlay"></div>
            <div class="container relative z-10 mx-auto px-6 xl:px-0">
                <div class="rp-about-cta__inner">
                    <h2 class="rp-about-cta__title"><x-edit key="about.h237">Prêt à commencer<br>votre transformation ?</x-edit></h2>
                    <p class="rp-about-cta__desc"><x-edit key="about.p38">Rejoignez le studio et accédez à l'ensemble de nos cours dès aujourd'hui.</x-edit></p>
                    <a href="{{ route('register') }}" class="rp-about-cta__btn">Rejoindre le studio</a>
                </div>
            </div>
        </section>

    </div>

</x-layouts.guest>
