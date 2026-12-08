<x-filament-panels::page>
    @php
        $cards = [
            ['Mon compte', 'Nom, adresse email, photo et mot de passe de votre compte administrateur.', filament()->getProfileUrl(), 'Modifier mon compte'],
            ['Textes et images du site', 'Ouvrez une page publique, puis cliquez sur « Modifier la page » en bas à droite pour changer un texte ou une image.', url('/'), 'Ouvrir le site'],
            ['Paiements Stripe', 'Clés de votre compte Stripe et adresse du webhook. Mode actuel : '.$stripeMode.'.', url('admin/parametres-stripe'), 'Paramètres Stripe'],
            ['Formule et prix', 'Nom, prix affiché et identifiant de prix Stripe de l’abonnement.', url('admin/plans'), 'Voir les formules'],
            ['Référencement Google', 'Titre et description de chaque page dans les résultats Google.', url('admin/seo'), 'Référencement'],
            ['Vidéo de bienvenue', 'La vidéo affichée aux membres à leur première connexion.', url('admin/video-bienvenue'), 'Vidéo de bienvenue'],
        ];
    @endphp

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
        @foreach($cards as [$title, $text, $url, $cta])
            <x-filament::section>
                <x-slot name="heading">{{ $title }}</x-slot>
                <p style="font-size:.85rem;opacity:.75;line-height:1.6;min-height:3.2rem;">{{ $text }}</p>
                <div style="margin-top:.9rem;">
                    <x-filament::button tag="a" :href="$url" size="sm" color="gray">{{ $cta }}</x-filament::button>
                </div>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section>
        <x-slot name="heading">Envoi des emails</x-slot>
        <x-slot name="description">Utilisez « Envoyer un email de test » en haut de la page pour recevoir un exemple de chaque email.</x-slot>
        <dl style="display:grid;grid-template-columns:auto 1fr;gap:.4rem 1.5rem;font-size:.85rem;">
            <dt style="opacity:.6;">Expéditeur</dt><dd>{{ $fromName }} &lt;{{ $from }}&gt;</dd>
            <dt style="opacity:.6;">Service d'envoi</dt><dd>{{ $mailer }}@if(in_array($mailer, ['log', 'array'])) <span style="color:#d97706;">— les emails ne partent pas réellement (mode développement)</span>@endif</dd>
        </dl>
    </x-filament::section>
</x-filament-panels::page>
