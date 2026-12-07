<x-layouts.guest title_page="Mentions légales" title="Mentions légales" description="Mentions légales du site Référence Pilates." keywords="">
    <style>.rp-videos-hero__title em { color:#90cdc5; }</style>

    {{-- ══════ HERO ══════ --}}
    <div class="rp-videos-hero rp-about-hero">
        <div class="absolute inset-0" style="background:#3d2b1f;"></div>
        <div class="rp-grain"></div>
        <div class="container relative z-10 mx-auto px-6 xl:px-0 text-center xl:py-16">
            <p class="rp-label rp-label--center mb-4" style="color:#e8dfd5;"><x-edit key="legal.hero.label">Référence Pilates</x-edit></p>
            <h1 class="rp-videos-hero__title" style="color:#fff;">
                <x-edit key="legal.hero.title">Mentions<br><em class="rp-em">légales</em></x-edit>
            </h1>
            <p class="rp-videos-hero__desc" style="color:rgba(255,255,255,0.8);">
                <x-edit key="legal.hero.updated">Dernière mise à jour : décembre 2026</x-edit>
            </p>
        </div>
    </div>

    <div style="background:#f5f0eb;" class="py-16 xl:py-20">
        <div class="container mx-auto px-6 xl:px-0">
            <div class="max-w-5xl mx-auto bg-white rounded-xl border border-gray-100 p-8 xl:p-12">
                <article class="rp-policy">

                    <h3 class="rp-policy__h3"><x-edit key="legal.publisher.title">1. Éditeur du site</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.publisher.text">
                        Le site <strong>referencepilates.com</strong> est édité par la <strong>SARL SP VITALITESENS</strong>,
                        19 rue des Granges Galand, 37550 Saint-Avertin, France.<br>
                        Capital social : à compléter · RCS : à compléter · SIRET : à compléter · TVA intracommunautaire : à compléter<br>
                        Téléphone : 06 61 87 98 70 · Email : contact@referencepilates.com
                    </x-edit></p>

                    <h3 class="rp-policy__h3"><x-edit key="legal.director.title">2. Directeur de la publication</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.director.text">À compléter (nom du gérant de la SARL SP VITALITESENS).</x-edit></p>

                    <h3 class="rp-policy__h3"><x-edit key="legal.host.title">3. Hébergement</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.host.text">Le site est hébergé par : à compléter (nom, adresse et téléphone de l'hébergeur).</x-edit></p>

                    <h3 class="rp-policy__h3"><x-edit key="legal.ip.title">4. Propriété intellectuelle</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.ip.text">
                        L'ensemble des contenus du site (vidéos, textes, photos, logos, marques) appartient à Référence Pilates
                        ou à ses partenaires. Toute reproduction, diffusion ou enregistrement, même partiel, sans autorisation
                        écrite préalable est interdit. Les vidéos sont réservées à l'usage personnel des membres abonnés.
                    </x-edit></p>

                    <h3 class="rp-policy__h3"><x-edit key="legal.data.title">5. Données personnelles et cookies</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.data.text">
                        Le traitement de vos données personnelles et l'usage des cookies sont décrits dans notre
                        politique de confidentialité. Vous pouvez exercer vos droits en écrivant à contact@referencepilates.com.
                    </x-edit> <a href="{{ route('privacy') }}" class="rp-policy__link">Lire la politique de confidentialité</a>.</p>

                    <h3 class="rp-policy__h3"><x-edit key="legal.health.title">6. Avertissement santé</x-edit></h3>
                    <p class="rp-body-text"><x-edit key="legal.health.text">
                        Les séances proposées ne remplacent pas un avis médical. En cas de doute, de douleur, de grossesse
                        ou de pathologie, consultez un professionnel de santé avant de pratiquer.
                    </x-edit></p>

                </article>
            </div>
        </div>
    </div>
</x-layouts.guest>
