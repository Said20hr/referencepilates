<x-layouts.guest
    title_page="{!! $seo ? $seo->title : '' !!}"
    title="{!! $seo ? $seo->seo_title : '' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>

    {{-- ══════ HERO ══════ --}}
    <div class="rp-videos-hero rp-about-hero">
        <img src="{{ asset('guest/img/c81125a9f35e4ad402b39c5e36025be7091c6f3e.jpg') }}"
             alt="Contactez-nous" class="rp-videos-hero__bg">
        <div class="rp-videos-hero__overlay"></div>
        <div class="rp-grain"></div>

        <div class="container relative z-10 mx-auto px-6 xl:px-0 text-center xl:py-16">
            <p class="rp-label rp-label--center mb-4" style="color:black;">Référence Pilates</p>
            <h1 class="rp-videos-hero__title">
                Contactez-<br><em class="rp-em">nous</em>
            </h1>

            <p class="rp-videos-hero__desc">
                Nous attachons une grande importance à l'échange et à l'accompagnement.<br>
                N'hésitez pas à nous écrire, nous vous répondrons dans les plus brefs délais.
            </p>
        </div>
    </div>
    {{-- ══════ BODY ══════ --}}
    <section class="bg-gray-50 py-20">
        <div class="max-w-6xl mx-auto px-4 xl:px-8">

            {{-- Contact info cards --}}
            <div class="rp-about-why mb-14">

                <div class="rp-about-why__item">
                    <div class="rp-about-why__num">01</div>
                    <h3 class="rp-about-why__title">Appelez-nous</h3>
                    <p class="rp-about-why__desc">
                        Vous préférez échanger de vive voix&nbsp;? Nos instructeurs sont disponibles pour répondre à toutes vos questions.
                        <br><br>
                        <strong>06.61.87.98.70</strong><br>
                        <strong>06.63.53.39.85</strong>
                    </p>
                </div>

                <div class="rp-about-why__item">
                    <div class="rp-about-why__num">02</div>
                    <h3 class="rp-about-why__title">Écrivez-nous</h3>
                    <p class="rp-about-why__desc">
                        Pour toute demande d'information sur nos cours, abonnements ou tarifs, notre équipe vous répond dans les plus brefs délais.
                        <br><br>
                        <strong>Contact@referencepilates.com</strong>
                    </p>
                </div>

                <div class="rp-about-why__item">
                    <div class="rp-about-why__num">03</div>
                    <h3 class="rp-about-why__title">Retrouvez-nous</h3>
                    <p class="rp-about-why__desc">
                        Notre studio est situé à Saint-Avertin, à proximité de Tours. Venez nous rendre visite et découvrir notre espace.
                        <br><br>
                        <strong>19 Rue des Granges Galand<br>37550 Saint-Avertin, France</strong>
                    </p>
                </div>

            </div>
            {{-- Map + Form --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

                {{-- Map --}}
                <div class="rounded-2xl overflow-hidden border border-gray-100 shadow-sm min-h-[500px]">
                    <iframe
                        title="Localisation Référence Pilates"
                        width="100%"
                        height="100%"
                        style="min-height:500px; border:0; display:block;"
                        scrolling="no"
                        src="https://maps.google.com/maps?q=19%20RUE%20DES%20GRANGES%20GALAND%2037550%20SAINT-AVERTIN&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>

                {{-- Form card --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">

                    {{-- Card header --}}
                    <div class="px-8 pt-8 pb-6 border-b border-dashed border-gray-200 text-center">
                        <p class="rp-label rp-label--center mb-2">Écrivez-nous</p>
                        <h2 class="rp-heading xl:text-2xl">Une question ? Un message ?</h2>
                        <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                            Remplissez le formulaire ci-dessous et nous vous répondrons<br>
                            dans les plus brefs délais.
                        </p>
                    </div>

                    {{-- Livewire form --}}
                    <div class="px-8 py-8 flex-1">
                        @livewire('public.contact.contact-form')
                    </div>

                </div>

            </div>

        </div>
    </section>

</x-layouts.guest>
