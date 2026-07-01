@if(!request()->is('dashboard/calendar'))
    <footer class="bg-[#1a1410] border-t border-[#9f8264]/10">
        <div class="mx-auto px-6 xl:px-12 py-7">

            <div class="flex flex-wrap items-center justify-between gap-2">

                <p class="text-[11px] font-light tracking-wide text-gray-200"
                   style="font-family:'Raleway',sans-serif;">
                    © <span id="dashboard-footer-year"></span> Référence Pilates. Tous droits réservés.
                </p>

                <p class="text-[11px] font-light tracking-wide text-gray-500"
                   style="font-family:'Raleway',sans-serif;">
                    Conçu &amp; développé par
                    <a href="ruya.studio" class="text-gray-400 font-medium">Ruya Studio</a>
                </p>

                <div class="flex items-center gap-3">
                    <a href="{{ route('policy.show') }}" target="_blank"
                       class="text-[11px] font-light tracking-wide text-gray-200 hover:text-[#dccdb9]/60 transition-colors no-underline"
                       style="font-family:'Raleway',sans-serif;">
                        Mentions légales
                    </a>
                    <span class="text-[#9f8264]/20 text-[10px]">·</span>
                    <a href="{{ route('terms.show') }}" target="_blank"
                       class="text-[11px] font-light tracking-wide text-gray-200 hover:text-[#dccdb9]/60 transition-colors no-underline"
                       style="font-family:'Raleway',sans-serif;">
                        CGV
                    </a>
                </div>

            </div>
        </div>
    </footer>

    <script>
        document.getElementById('dashboard-footer-year').textContent = new Date().getFullYear();
    </script>
@endif
