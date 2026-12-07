<footer class="rp-footer">

    <div class="rp-footer__accent"></div>

    <div class="container mx-auto px-6 xl:px-0 py-14 xl:py-16">
        <div class="flex flex-wrap gap-y-10">

            {{-- Column 1: Brand + Contact --}}
            <div class="w-full xl:w-4/12 lg:w-4/12 pr-8">

                <a href="{{ route('home') }}" class="inline-block mb-5">
                    <x-edit-img key="footer.img1" src="{{ asset('guest/img/logo/black.png') }}"  alt="Référence Pilates" class="rp-footer__logo" />
                </a>

                <p class="rp-footer__tagline mb-6">
                    <x-edit key="footer.p1">Le Pilates enseigné avec précision,<br>
                    passion et bienveillance — pour tous les niveaux.</x-edit>
                </p>

                <ul class="rp-footer__contact-list mt-5">
                    <li class="rp-footer__contact-item">
                        <svg class="rp-footer__contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="M511.2 387l-23.25 100.8c-3.266 14.25-15.79 24.22-30.46 24.22C205.2 512 0 306.8 0 54.5c0-14.66 9.969-27.2 24.22-30.45l100.8-23.25C139.7-2.602 154.7 5.018 160.8 18.92l46.52 108.5c5.438 12.78 1.77 27.67-8.98 36.45L144.5 207.1c33.98 69.22 90.26 125.5 159.5 159.5l44.08-53.8c8.688-10.78 23.69-14.51 36.47-8.975l108.5 46.51C506.1 357.2 514.6 372.4 511.2 387z"/>
                        </svg>
                        <div>
                            <a href="tel:0661879870" class="rp-footer__contact-link">06.61.87.98.70</a>
                            <a href="tel:0663533985" class="rp-footer__contact-link">06.63.53.39.85</a>
                        </div>
                    </li>
                    <li class="rp-footer__contact-item">
                        <svg class="rp-footer__contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/>
                        </svg>
                        <a href="mailto:contact@referencepilates.com" class="rp-footer__contact-link">
                            contact@referencepilates.com
                        </a>
                    </li>
                    <li class="rp-footer__contact-item">
                        <svg class="rp-footer__contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M168.3 499.2C116.1 435 0 279.4 0 192C0 85.96 85.96 0 192 0C298 0 384 85.96 384 192C384 279.4 267 435 215.7 499.2C203.4 514.5 180.6 514.5 168.3 499.2H168.3zM192 256C227.3 256 256 227.3 256 192C256 156.7 227.3 128 192 128C156.7 128 128 156.7 128 192C128 227.3 156.7 256 192 256z"/>
                        </svg>
                        <span class="rp-footer__contact-text">Saint-Avertin, Tours — France</span>
                    </li>
                </ul>

            </div>

            {{-- Column 2: Pages --}}
            <div class="w-full xl:w-2/12 lg:w-2/12 px-4">
                <p class="rp-footer__col-label"><x-edit key="footer.p2">Découvrir</x-edit></p>
                <ul class="rp-footer__nav-list">
                    <li><a href="{{ route('who-we-are') }}" class="rp-footer__nav-link">Qui sommes-nous ?</a></li>
                    <li><a href="{{ route('videos') }}"     class="rp-footer__nav-link">Nos vidéos</a></li>
                    <li><a href="{{ route('contact') }}"    class="rp-footer__nav-link">Nous contacter</a></li>
                </ul>
            </div>

            {{-- Column 3: Autres --}}
            <div class="w-full xl:w-2/12 lg:w-2/12 px-4">
                <p class="rp-footer__col-label"><x-edit key="footer.p3">Mon espace</x-edit></p>
                <ul class="rp-footer__nav-list">
                    <li><a href="{{ route('login') }}"    class="rp-footer__nav-link">Se connecter</a></li>
                    <li><a href="{{ route('register') }}" class="rp-footer__nav-link">S'inscrire</a></li>
                </ul>
            </div>

            {{-- Column 4: Newsletter + Social --}}
            <div class="w-full xl:w-4/12 lg:w-4/12 px-4">

                <p class="rp-footer__col-label"><x-edit key="footer.p4">Restez inspirée</x-edit></p>
                @livewire('newsletter')
                <p class="rp-footer__newsletter-note">
                    <x-edit key="footer.p5">Conseils Pilates, nouveaux cours et actualités du studio — une fois par semaine, sans spam. Désabonnement libre à tout moment.</x-edit>
                </p>

                <div class="mt-8">
                    <p class="rp-footer__col-label"><x-edit key="footer.p6">Suivez l'aventure</x-edit></p>
                    <div class="rp-footer__social">
                        <a href="https://www.facebook.com/CYRILLE.PESCHER.Pilates" target="_blank"
                           class="rp-footer__social-link" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/reference_pilates/" target="_blank"
                           class="rp-footer__social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/channel/UCl--KCCs02eYZ2iS0bSKLDA" target="_blank"
                           class="rp-footer__social-link" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="rp-footer__bottom">
        <div class="container mx-auto px-6 xl:px-0 rp-footer__bottom-inner">
            <div class="rp-footer__bottom-links">
                <a href="{{ route('policy') }}" target="_blank" class="rp-footer__bottom-link">Mentions légales</a>
                <span class="rp-footer__bottom-sep">·</span>
                <a href="{{ route('terms') }}"  target="_blank" class="rp-footer__bottom-link">Conditions générales de vente</a>
            </div>
            <p class="rp-footer__copyright">
                <x-edit key="footer.p7">© <span id="get-current-year"></span> Référence Pilates. Tous droits réservés.</x-edit>
            </p>
        </div>
    </div>

</footer>

<script>
    document.getElementById('get-current-year').textContent = new Date().getFullYear();
</script>
