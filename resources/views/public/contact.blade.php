<x-layouts.guest
    title_page="{!! $seo ? $seo->title : '' !!}"
    title="{!! $seo ? $seo->seo_title : '' !!}"
    description="{!! $seo ? $seo->meta_description : '' !!}"
    keywords="{!! $seo ? $seo->meta_keywords : '' !!}"
>

    {{-- ══════ HERO ══════ --}}
    <div class="rp-videos-hero rp-about-hero">
        <x-edit-img key="contact.img1" web="contact-hero" fetchpriority="high" sizes="100vw" src="{{ asset('guest/img/c81125a9f35e4ad402b39c5e36025be7091c6f3e.jpg') }}" 
             alt="Contactez-nous" class="rp-videos-hero__bg" />
        <div class="absolute inset-0 bg-black/55"></div>
        <div class="rp-grain"></div>

        <div class="container relative z-10 mx-auto px-6 xl:px-0 text-center xl:py-16">
            <p class="rp-label rp-label--center mb-4" style="color:#e8dfd5;"><x-edit key="contact.p1">Référence Pilates</x-edit></p>
            <h1 class="rp-videos-hero__title" style="color:#fff;">
                <x-edit key="contact.h12">Contactez-<br><em class="rp-em" style="color:#90cdc5;">nous</em></x-edit>
            </h1>

            <p class="rp-videos-hero__desc" style="color:rgba(255,255,255,0.85);">
                <x-edit key="contact.p3">Nous attachons une grande importance à l'échange et à l'accompagnement.<br>
                N'hésitez pas à nous écrire, nous vous répondrons dans les plus brefs délais.</x-edit>
            </p>

            <div class="flex justify-center mt-7">
                <a href="#contact-form" class="rp-btn rp-btn--light rp-btn--tall">
                    <span class="rp-btn__main">Envoyer un message</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ══════ BODY ══════ --}}
    <section class="bg-gray-50 py-20">
        <div class="max-w-6xl mx-auto px-4 xl:px-8">

            {{-- Contact info cards — clickable --}}
            <div class="rp-about-why mb-14">

                <a href="tel:0661879870" class="rp-about-why__item block hover:-translate-y-1 transition-transform duration-200">
                    <div class="rp-about-why__num">01</div>
                    <h3 class="rp-about-why__title"><x-edit key="contact.h34">Appelez-nous</x-edit></h3>
                    <p class="rp-about-why__desc">
                        <x-edit key="contact.p5">Vous préférez échanger de vive voix&nbsp;? Nos instructeurs sont disponibles pour répondre à toutes vos questions.</x-edit>
                    </p>
                    <div class="mt-4 space-y-1">
                        <span class="block font-semibold text-teal-700 hover:text-teal-900 transition-colors">06.61.87.98.70</span>
                        <span class="block font-semibold text-teal-700 hover:text-teal-900 transition-colors">06.63.53.39.85</span>
                    </div>
                </a>

                <a href="mailto:Contact@referencepilates.com" class="rp-about-why__item block hover:-translate-y-1 transition-transform duration-200">
                    <div class="rp-about-why__num">02</div>
                    <h3 class="rp-about-why__title"><x-edit key="contact.h36">Écrivez-nous</x-edit></h3>
                    <p class="rp-about-why__desc">
                        <x-edit key="contact.p7">Pour toute demande d'information sur nos cours, abonnements ou tarifs, notre équipe vous répond dans les plus brefs délais.</x-edit>
                    </p>
                    <div class="mt-4">
                        <span class="block font-semibold text-teal-700 hover:text-teal-900 transition-colors break-all">Contact@referencepilates.com</span>
                    </div>
                </a>

                <a href="https://maps.google.com/maps?q=19%20RUE%20DES%20GRANGES%20GALAND%2037550%20SAINT-AVERTIN"
                   target="_blank" rel="noopener"
                   class="rp-about-why__item block hover:-translate-y-1 transition-transform duration-200">
                    <div class="rp-about-why__num">03</div>
                    <h3 class="rp-about-why__title"><x-edit key="contact.h38">Retrouvez-nous</x-edit></h3>
                    <p class="rp-about-why__desc">
                        <x-edit key="contact.p9">Notre studio est situé à Saint-Avertin, à proximité de Tours. Venez nous rendre visite et découvrir notre espace.</x-edit>
                    </p>
                    <div class="mt-4">
                        <span class="block font-semibold text-teal-700 hover:text-teal-900 transition-colors">
                            19 Rue des Granges Galand<br>37550 Saint-Avertin, France
                        </span>
                    </div>
                </a>

            </div>

            {{-- Map + Form --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch" id="contact-form">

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
                        <p class="rp-label rp-label--center mb-2"><x-edit key="contact.p10">Écrivez-nous</x-edit></p>
                        <h2 class="rp-heading xl:text-2xl"><x-edit key="contact.h211">Une question ? Un message ?</x-edit></h2>
                        <p class="rp-body-text rp-body-text--center mt-3 text-sm">
                            <x-edit key="contact.p12">Remplissez le formulaire ci-dessous et nous vous répondrons<br>
                            dans les plus brefs délais.</x-edit>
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
