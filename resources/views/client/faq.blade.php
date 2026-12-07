<x-layouts.client title_page="Espace client | Questions fréquentes">
    @push('head')
        <style>
            .rp-faq-page { background:#f5f0eb; }
            .rp-faq-search { position:relative; max-width:560px; }
            .rp-faq-search input { width:100%; height:54px; border-radius:999px; border:1px solid rgba(42,36,32,.12); background:#fff; padding:0 1.3rem 0 3rem; font-size:.95rem; color:#2a2420; outline:none; transition:border-color .2s ease, box-shadow .2s ease; }
            .rp-faq-search input:focus { border-color:#3f7d74; box-shadow:0 0 0 4px rgba(63,125,116,.12); }
            .rp-faq-search svg { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); width:18px; height:18px; color:#7a6e66; }
            .rp-faq-tabs { display:flex; flex-wrap:wrap; gap:.5rem; }
            .rp-faq-tab { padding:.5rem 1rem; border-radius:999px; font-size:.82rem; font-weight:600; background:#fff; color:#7a6e66; border:1px solid rgba(42,36,32,.08); transition:all .2s ease; }
            .rp-faq-tab:hover { color:#2a2420; }
            .rp-faq-tab.is-active { background:#3f7d74; color:#fff; border-color:#3f7d74; }
            .rp-faq-group h2 { font-family:'Fraunces', Georgia, serif; font-weight:400; font-size:1.5rem; color:#2a2420; margin-bottom:1rem; }
            .rp-faq-item { background:#fff; border:1px solid rgba(42,36,32,.07); border-radius:16px; transition:box-shadow .25s ease; }
            .rp-faq-item + .rp-faq-item { margin-top:.6rem; }
            .rp-faq-item[open] { box-shadow:0 14px 30px -20px rgba(42,36,32,.45); }
            .rp-faq-item summary { list-style:none; cursor:pointer; display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1.1rem 1.3rem; font-weight:600; color:#2a2420; font-size:.97rem; }
            .rp-faq-item summary::-webkit-details-marker { display:none; }
            .rp-faq-item summary span.plus { flex:none; width:28px; height:28px; border-radius:50%; display:grid; place-items:center; background:#f5f0eb; color:#3f7d74; transition:transform .25s ease; }
            .rp-faq-item[open] summary span.plus { transform:rotate(45deg); }
            .rp-faq-answer { padding:0 1.3rem 1.2rem; color:#5d534c; line-height:1.7; font-size:.93rem; }
            .rp-faq-links { display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.8rem; }
            .rp-faq-links a { display:inline-flex; align-items:center; gap:.35rem; padding:.45rem .85rem; border-radius:999px; background:rgba(63,125,116,.1); color:#3f7d74; font-size:.8rem; font-weight:600; }
            .rp-faq-links a:hover { background:rgba(63,125,116,.18); }
            .rp-faq-empty { display:none; padding:2rem; text-align:center; color:#7a6e66; background:#fff; border-radius:16px; }
            .rp-faq-cta { border-radius:20px; background:linear-gradient(120deg, #3f7d74, #2f5f58); color:#fff; }
            html.rp-dark .rp-faq-page { background:transparent; }
            html.rp-dark .rp-faq-item, html.rp-dark .rp-faq-search input, html.rp-dark .rp-faq-tab, html.rp-dark .rp-faq-empty { background:#24201c; border-color:rgba(255,255,255,.08); color:#e9e2da; }
            html.rp-dark .rp-faq-item summary, html.rp-dark .rp-faq-group h2 { color:#f3ede6; }
            html.rp-dark .rp-faq-answer { color:#c9bfb5; }
            html.rp-dark .rp-faq-item summary span.plus { background:rgba(255,255,255,.06); color:#90cdc5; }
            html.rp-dark .rp-faq-tab.is-active { background:#3f7d74; color:#fff; }
        </style>
    @endpush

    <div class="rp-faq-page min-h-screen pb-32">
        <div class="container px-6 py-14">

            <div class="mb-8">
                <p class="rp-label mb-3">Assistance</p>
                <h1 class="rp-heading rp-heading--sm mb-3">Questions fréquentes</h1>
                <p class="rp-body-text mb-7">Les réponses aux questions les plus posées. Vous ne trouvez pas ? Saïda et Cyrille vous répondent.</p>

                <label class="rp-faq-search block">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input type="search" id="rp-faq-q" placeholder="Rechercher : résilier, facture, débutant…" autocomplete="off">
                </label>
            </div>

            <div class="rp-faq-tabs mb-10" id="rp-faq-tabs">
                <button type="button" class="rp-faq-tab is-active" data-tab="">Tout</button>
                @foreach($groups as $group => $items)
                    <button type="button" class="rp-faq-tab" data-tab="{{ $group }}">{{ $group }}</button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 flex flex-col gap-10">
                    @foreach($groups as $group => $items)
                        <section class="rp-faq-group" data-group="{{ $group }}">
                            <h2>{{ $group }}</h2>
                            @foreach($items as $item)
                                <details class="rp-faq-item" data-text="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($item['q'].' '.strip_tags($item['a']))) }}">
                                    <summary>{{ $item['q'] }} <span class="plus" aria-hidden="true">+</span></summary>
                                    <div class="rp-faq-answer">
                                        {!! $item['a'] !!}
                                        @if(! empty($item['links']))
                                            <div class="rp-faq-links">
                                                @foreach($item['links'] as [$label, $url])
                                                    <a href="{{ $url }}">{{ $label }} →</a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </details>
                            @endforeach
                        </section>
                    @endforeach
                    <p class="rp-faq-empty" id="rp-faq-empty">Aucune réponse trouvée. Posez votre question à Saïda et Cyrille, ils vous répondent rapidement.</p>
                </div>

                <aside>
                    <div class="rp-faq-cta" style="padding:1.75rem;position:sticky;top:7rem;">
                        <p style="font-size:11px;letter-spacing:.2em;text-transform:uppercase;font-weight:700;opacity:.8;margin-bottom:.75rem;">Besoin d'aide ?</p>
                        <p style="font-family:'Fraunces', Georgia, serif;" class="text-2xl leading-snug mb-4">Une question sur votre pratique ou votre compte ?</p>
                        <p class="text-sm opacity-85 leading-relaxed mb-6">L'assistant répond tout de suite, et Saïda ou Cyrille prennent le relais pour tout ce qui touche à votre corps ou à votre santé.</p>
                        <a href="{{ route('dashboard.contacts.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-bold" style="color:#2f5f58;">Poser une question →</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            (function () {
                const q = document.getElementById('rp-faq-q');
                const empty = document.getElementById('rp-faq-empty');
                const tabs = [...document.querySelectorAll('[data-tab]')];
                const groups = [...document.querySelectorAll('[data-group]')];
                let tab = '';
                const norm = s => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

                function apply() {
                    const words = norm(q.value.trim()).split(/\s+/).filter(Boolean);
                    let shown = 0;
                    groups.forEach(g => {
                        let inGroup = 0;
                        g.querySelectorAll('.rp-faq-item').forEach(it => {
                            const ok = (!tab || g.dataset.group === tab) && words.every(w => it.dataset.text.includes(w));
                            it.style.display = ok ? '' : 'none';
                            if (ok) inGroup++;
                            if (words.length && ok && inGroup === 1) it.open = true;
                        });
                        g.style.display = inGroup ? '' : 'none';
                        shown += inGroup;
                    });
                    empty.style.display = shown ? 'none' : 'block';
                }
                q.addEventListener('input', apply);
                tabs.forEach(t => t.addEventListener('click', () => {
                    tabs.forEach(x => x.classList.remove('is-active'));
                    t.classList.add('is-active'); tab = t.dataset.tab; apply();
                }));
            })();
        </script>
    @endpush
</x-layouts.client>
