<x-guest-layout>
    <div class="min-h-screen pb-40" style="background:#f5f0eb;">
        <div class="container xl:px-12 px-6 pt-12 pb-24">

            {{-- ══════════════════════════════════════════════
                 HEADER
            ══════════════════════════════════════════════ --}}
            <div class="mb-10">
                <p class="rp-label mb-2">Légal</p>
                <h1 class="rp-heading rp-heading--sm mb-4">Conditions Générales de Vente</h1>
                <p class="rp-body-text">
                    Date de dernière mise à jour : <strong>19 juillet 2022</strong>
                </p>
                <div class="rp-rule mt-8"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

                {{-- ══════════════════════════════════════════════
                     TABLE OF CONTENTS — sticky sidebar
                ══════════════════════════════════════════════ --}}
                <div class="hidden lg:block">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-6 sticky top-8">
                        <p class="rp-label mb-5">Sommaire</p>
                        <nav class="flex flex-col gap-1">
                            @foreach([
                                ['1',  'Mentions légales'],
                                ['2',  'Dispositions générales'],
                                ['3',  'Description des services'],
                                ['4',  'Création de l\'espace client'],
                                ['5',  'Commandes'],
                                ['6',  'Paiement & sécurisation'],
                                ['7',  'Paiement du prix'],
                                ['8',  'Droit de rétractation'],
                                ['9',  'Service clients'],
                                ['10', 'Propriété intellectuelle'],
                                ['11', 'Responsabilité & garantie'],
                                ['12', 'Données personnelles'],
                                ['13', 'Liens hypertextes'],
                                ['14', 'Références'],
                                ['15', 'Dispositions générales'],
                            ] as [$num, $label])
                                <a href="#article-{{ $num }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold
                                          text-gray-500 hover:text-teal-700 hover:bg-teal-50
                                          transition-colors duration-150">
                                    <span class="shrink-0 w-5 h-5 rounded-md bg-gray-100 text-gray-500
                                                 flex items-center justify-center text-xs font-black">
                                        {{ $num }}
                                    </span>
                                    {{ $label }}
                                </a>
                            @endforeach
                        </nav>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════════
                     CONTENT
                ══════════════════════════════════════════════ --}}
                <div class="lg:col-span-3 flex flex-col gap-6">

                    {{-- Helper macro: article card --}}
                    @php
                        $linkClass = 'text-teal-600 underline underline-offset-2 hover:text-teal-800 font-semibold transition-colors duration-150';
                        $h4Class   = 'text-base font-black text-gray-900 mb-4 flex items-center gap-3';
                        $pClass    = 'text-sm text-gray-600 leading-relaxed';
                        $ulClass   = 'flex flex-col gap-2 pl-1';
                        $liClass   = 'flex items-start gap-2 text-sm text-gray-600 leading-relaxed';
                    @endphp

                    {{-- ── Article 1 ── --}}
                    <div id="article-1" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100
                                         flex items-center justify-center text-xs font-black text-teal-600">1</span>
                            Mentions légales
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">
                                Le présent site, accessible à l'URL
                                <a href="{{ route('home') }}" target="_blank" class="{{ $linkClass }}">https://referencepilates.com</a>
                                (le « Site »), est édité par :
                            </p>
                            <p class="{{ $pClass }}">
                                <strong>SP VITALITESENS</strong> société au capital de <strong>2 000 €</strong>, inscrite au R.C.S. de <strong>Tours</strong>
                                sous le numéro <strong>B 814 663 027</strong>, dont le siège social est situé au
                                <strong>19 rue des Granges Galand, 37550 Saint-Avertin</strong>, représentée par
                                <strong>Saïda Sola & Cyrille Pescher</strong>, dûment habilités.
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1">
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">N° TVA</p>
                                        <p class="text-sm font-bold text-gray-800">FR82814663027</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Hébergeur</p>
                                        <p class="text-sm font-bold text-gray-800">IONOS — Sarregumines</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Téléphone</p>
                                        <p class="text-sm font-bold text-gray-800">06 61 87 98 70</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Email</p>
                                        <a href="mailto:saidasola@gmail.com" class="{{ $linkClass }} text-sm">saidasola@gmail.com</a>
                                    </div>
                                </div>
                            </div>
                            <p class="{{ $pClass }} mt-1">
                                <strong>Site web développé avec Laravel par l'Agence Darlow Paris</strong> :
                                <a href="https://darlowparis.com" target="_blank" class="{{ $linkClass }}">https://darlowparis.com</a>
                            </p>
                        </div>
                    </div>

                    {{-- ── Article 2 ── --}}
                    <div id="article-2" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">2</span>
                            Dispositions générales relatives aux présentes CGV
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Les conditions générales de Vente (les « <strong>CGV</strong> ») sont applicables exclusivement à la vente en ligne des services proposés par l'Exploitant sur le Site internet.</p>
                            <p class="{{ $pClass }}">Les CGV sont mises à la disposition des clients sur le Site où elles sont directement consultables et peuvent également lui être communiquées sur simple demande par tout moyen.</p>
                            <p class="{{ $pClass }}">Les CGV sont opposables au client qui reconnaît, en cochant une case prévue à cet effet, en avoir eu connaissance et les avoir acceptées avant de passer commande. La validation de la commande par sa confirmation vaut adhésion par l'acheteur aux CGV en vigueur au jour de la commande.</p>
                            <p class="{{ $pClass }}">L'Exploitant se réserve le droit de déroger à certaines clauses des CGV en fonction des négociations menées avec le Client, par l'établissement de conditions de vente particulières approuvées par le Client.</p>
                        </div>
                    </div>

                    {{-- ── Article 3 ── --}}
                    <div id="article-3" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">3</span>
                            Description des services
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Le Site est un site de vente en ligne de services : <strong>plateforme de vidéos sous forme d'abonnement mensuel avec 15 jours gratuits</strong> (ci-après le(s) « <strong>Service(s)</strong> »), ouvert à toute personne physique ou morale utilisant le Site (le « <strong>Client</strong> »).</p>
                            <p class="{{ $pClass }}">Les Services présentés sur le Site font chacun l'objet d'un descriptif mentionnant leurs caractéristiques essentielles. Les photographies illustrant les Services ne constituent pas un document contractuel.</p>
                            <p class="{{ $pClass }}">Le Client demeure responsable des modalités et des conséquences de son accès au Site notamment par l'Internet. Le Client reconnait avoir vérifié que la configuration informatique qu'il utilise est sécurisée et en état de fonctionnement.</p>
                        </div>
                    </div>

                    {{-- ── Article 4 ── --}}
                    <div id="article-4" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">4</span>
                            Création de l'espace client
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Pour passer une commande sur le Site, le Client doit au préalable créer son espace client personnel. Il appartient au Client de ne pas communiquer son identifiant et son mot de passe conformément aux dispositions de l'article DONNÉES PERSONNELLES.</p>
                            <p class="{{ $pClass }}">Après la création de son espace client personnel, le Client recevra un email lui confirmant la création de son espace client.</p>
                            <p class="{{ $pClass }}">Le Client s'engage lors de son inscription à :</p>
                            <ul class="{{ $ulClass }}">
                                <li class="{{ $liClass }}">
                                    <span class="shrink-0 w-5 h-5 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-teal-500" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                                    </span>
                                    Délivrer des informations réelles, exactes et à jour au moment de leur saisie dans le formulaire d'inscription.
                                </li>
                                <li class="{{ $liClass }}">
                                    <span class="shrink-0 w-5 h-5 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-teal-500" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                                    </span>
                                    Maintenir à jour les données d'inscriptions en vue de garantir en permanence leur caractère réel, exact et à jour.
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- ── Article 5 ── --}}
                    <div id="article-5" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">5</span>
                            Commandes
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Au moment de passer une commande, le Client doit sélectionner les Services choisis et les ajouter à son panier. Le Client a la possibilité de vérifier le détail de sa commande et son prix total avant de le valider.</p>
                            <p class="{{ $pClass }}">Le Client s'engage à lire les Conditions Générales alors en vigueur avant de les accepter et de confirmer les modalités de paiement de sa commande. La confirmation de la commande entraîne acceptation des CGV et forme le contrat.</p>
                            <p class="{{ $pClass }}">L'Exploitant se réserve le droit de ne pas valider la commande du Client, notamment dans les hypothèses suivantes :</p>
                            <ul class="{{ $ulClass }}">
                                @foreach([
                                    'Le Client ne respecterait pas les Conditions Générales en vigueur lors de sa commande.',
                                    'L\'historique de commandes du Client montre que des sommes restent dues au titre de précédentes commandes.',
                                    'L\'une des précédentes commandes du Client fait l\'objet d\'un litige en cours de traitement.',
                                    'Le Client n\'a pas répondu à une demande de confirmation de sa commande.',
                                ] as $item)
                                    <li class="{{ $liClass }}">
                                        <span class="shrink-0 w-5 h-5 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center mt-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-amber-500" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                                        </span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- ── Article 6 ── --}}
                    <div id="article-6" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">6</span>
                            Modalités de paiement et sécurisation
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Le Client reconnait expressément que toute commande effectuée sur le Site est une commande avec obligation de paiement. La mise à disposition du Service ne pourra être effectuée avant le parfait encaissement des sommes dues.</p>
                            <p class="{{ $pClass }}">Les commandes peuvent être payées en ayant recours aux modes de paiement suivants :</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1">
                                <div class="p-4 rounded-xl bg-teal-50 border border-teal-100">
                                    <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1.5">Carte bancaire</p>
                                    <p class="text-xs text-teal-800 leading-relaxed">Paiement sécurisé SSL directement sur les serveurs bancaires. Les coordonnées ne transitent pas sur le Site.</p>
                                </div>
                                <div class="p-4 rounded-xl bg-teal-50 border border-teal-100">
                                    <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1.5">Portefeuille électronique</p>
                                    <p class="text-xs text-teal-800 leading-relaxed">Type PayPal — règlement sécurisé sans communication des coordonnées bancaires.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── Article 7 ── --}}
                    <div id="article-7" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">7</span>
                            Paiement du prix
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Le prix des Services est indiqué en euros toutes taxes comprises (TTC) sur le Site. En cas de promotion, l'Exploitant s'engage à appliquer le prix promotionnel à toute commande passée durant la période de la publicité.</p>
                            <p class="{{ $pClass }}">Le prix est payable en euros (€) exclusivement, et est exigible en totalité après confirmation de la commande. Le montant total dû par le Client et son détail sont indiqués sur la page de confirmation de commande.</p>
                        </div>
                    </div>

                    {{-- ── Article 8 ── --}}
                    <div id="article-8" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">8</span>
                            Droit de rétractation
                        </h4>
                        <div class="flex flex-col gap-3">
                            <div class="flex items-start gap-3 p-4 rounded-xl bg-teal-50 border border-teal-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-teal-800 font-semibold">Le Client bénéficie d'un délai de rétractation de <strong>14 jours calendaires</strong> à compter de la conclusion du contrat, conformément à l'article L. 221-19 du Code de la consommation.</p>
                            </div>
                            <p class="{{ $pClass }}">Si le Client souhaite que l'exécution d'une prestation commence avant la fin du délai de rétractation, l'Exploitant recueille sa demande expresse par tout moyen.</p>
                            <p class="{{ $pClass }}">L'Exploitant remboursera au Client les sommes dues dans un délai de quatorze (14) jours à compter de la réception de l'ensemble des éléments permettant de mettre en œuvre le remboursement.</p>
                        </div>
                    </div>

                    {{-- ── Article 9 ── --}}
                    <div id="article-9" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">9</span>
                            Service clients
                        </h4>
                        <div class="flex flex-col gap-3">
                            <p class="{{ $pClass }}">Le Client peut contacter l'Exploitant :</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                    <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Téléphone</p>
                                        <p class="text-sm font-bold text-gray-800">06 61 87 98 70</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                    <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Email</p>
                                        <a href="mailto:saidasola@gmail.com" class="{{ $linkClass }} text-sm">saidasola@gmail.com</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── Articles 10–15 grouped ── --}}
                    @foreach([
                        ['10', 'Propriété intellectuelle et licence d\'utilisation',
                            'L\'Exploitant est seul titulaire de tous les éléments présents sur le Site, notamment et sans limitation, tous textes, fichiers, images, photographies, vidéos, logos, dessins, modèles, logiciels, marques, identité visuelle, base de données, structure du Site et tous autres éléments de propriété intellectuelle (ci-après, les « Éléments ») qui sont protégés par les lois et règlements français et internationaux. Aucun des Éléments du Site ne pourra être modifié, reproduit, copié, vendu, transmis, publié, distribué, stocké ou exploité de toute autre manière, à titre gratuit ou onéreux, sans l\'autorisation préalable écrite de l\'Exploitant.'],
                        ['11', 'Responsabilité et garantie',
                            'L\'Exploitant déclare avoir souscrit une assurance garantissant sa responsabilité professionnelle et contractuelle. L\'Exploitant ne saurait être tenu pour responsable de l\'inexécution du contrat du fait du Client ou en raison d\'un événement qualifié de force majeure. Le Client reconnaît que les caractéristiques d\'Internet ne permettent pas de garantir la sécurité, la disponibilité et l\'intégrité des transmissions de données.'],
                        ['12', 'Données personnelles',
                            'Chaque Client est seul responsable de la préservation de la confidentialité de son identifiant et de son mot de passe. L\'Exploitant ne saurait être tenu pour responsable de toute action réalisée via l\'espace personnel du Client par un tiers qui aurait eu accès à ses identifiants suite à une faute imputable au Client. Pour davantage d\'informations concernant l\'utilisation de données à caractère personnel, veuillez lire attentivement la Charte sur le respect de la vie privée disponible sur le Site.'],
                        ['13', 'Liens hypertextes',
                            'Les liens hypertextes disponibles sur le Site peuvent renvoyer vers des sites tiers non édités par l\'Exploitant. Si le Client utilise ces liens, il quittera le Site et acceptera d\'utiliser les sites tiers à ses risques et périls. L\'Exploitant ne contrôle ni ne contribue en aucune manière à l\'élaboration des conditions d\'utilisation s\'appliquant à ces sites tiers.'],
                        ['14', 'Références',
                            'Le Client autorise l\'Exploitant à mentionner le nom du Client et son logo à titre de référence dans ses supports de communication (plaquette, site internet, proposition commerciale, communiqué de presse, communication interne, etc.).'],
                    ] as [$num, $title, $body])
                        <div id="article-{{ $num }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                            <h4 class="{{ $h4Class }}">
                                <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">{{ $num }}</span>
                                {{ $title }}
                            </h4>
                            <p class="{{ $pClass }}">{{ $body }}</p>
                        </div>
                    @endforeach

                    {{-- ── Article 15 ── --}}
                    <div id="article-15" class="bg-white rounded-2xl border border-gray-100 shadow-sm px-7 py-7">
                        <h4 class="{{ $h4Class }}">
                            <span class="shrink-0 w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-black text-teal-600">15</span>
                            Dispositions générales
                        </h4>
                        <div class="flex flex-col gap-6">
                            @foreach([
                                ['Intégralité de l\'accord', 'Les présentes Conditions Générales constituent un contrat régissant les relations entre le Client et l\'Exploitant. Si une ou plusieurs stipulations étaient déclarées nulles en application d\'une loi ou d\'un règlement, les autres stipulations garderont toute leur force et leur portée.'],
                                ['Modifications des conditions', 'L\'Exploitant se réserve le droit de modifier à tout moment et sans préavis le contenu du Site ou des services. En cas de modifications matérielles et dans l\'hypothèse de prestations continues, l\'utilisateur sera informé au moyen d\'un email et d\'un avertissement sur le Site avant la mise en application de la modification.'],
                                ['Réclamation & médiation', 'En cas de litige, vous devez vous adresser en priorité au service client à l\'adresse saidasola@gmail.com. En cas d\'échec dans un délai de 10 jours, le Client peut soumettre le différend à un médiateur. Les parties restent libres d\'accepter ou de refuser le recours à la médiation.'],
                                ['Droit applicable', 'Ces Conditions Générales sont régies, interprétées et appliquées conformément au droit français.'],
                                ['Acceptation par le client', 'En s\'inscrivant sur le Site, le Client confirme avoir pris connaissance des Conditions Générales et les accepter, le rendant contractuellement lié par les termes des présentes.'],
                            ] as [$sub, $text])
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-gray-500 mb-2">{{ $sub }}</p>
                                    <p class="{{ $pClass }}">{{ $text }}</p>
                                </div>
                                @if(!$loop->last)<div class="h-px bg-gray-100"></div>@endif
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Footer note ── --}}
                    <div class="bg-teal-600 rounded-2xl px-7 py-7">
                        <p class="text-xs font-bold uppercase tracking-widest text-teal-200 mb-3">Référence Pilates</p>
                        <div class="rp-rule rp-rule--teal mb-4"></div>
                        <p class="text-sm font-semibold text-white leading-relaxed">
                            Pour toute question relative aux présentes CGV, n'hésitez pas à nous contacter à l'adresse
                            <a href="mailto:contact@referencepilates.com" class="underline text-teal-200 hover:text-white">contact@referencepilates.com</a>
                            ou via notre formulaire de contact disponible dans votre espace client.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
