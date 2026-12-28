<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\User;
use App\Support\SubscriptionState;
use Illuminate\Support\Str;

/**
 * Answers common questions about the platform in the member support chat.
 * Anything it can't answer confidently (or anything about health, pain or
 * refunds) is offered to Saïda and Cyrille instead.
 */
class SupportAssistant
{
    /** Topics that should always reach a human. */
    private const HUMAN_TOPICS = ['douleur', 'mal au', 'blessure', 'blesse', 'enceinte', 'grossesse', 'operation', 'hernie', 'medecin', 'rembourse', 'remboursement', 'plainte'];

    public function answer(string $question, User $user): array
    {
        $q = $this->normalize($question);

        foreach (self::HUMAN_TOPICS as $word) {
            if (str_contains($q, $word)) {
                return $this->reply(
                    'Pour ce type de question, mieux vaut un avis personnalisé : <strong>Saïda et Cyrille</strong> vont vous répondre directement. Pour toute douleur ou situation médicale, demandez aussi l\'avis de votre médecin.',
                    confident: false, escalate: true
                );
            }
        }

        $best = null;
        $bestScore = 0;

        foreach ($this->topics($user) as $topic) {
            $score = 0;
            foreach ($topic['keywords'] as $keyword) {
                if (str_contains($q, $this->normalize($keyword))) {
                    $score += str_contains($keyword, ' ') ? 2 : 1;
                }
            }
            if ($score > $bestScore) {
                [$best, $bestScore] = [$topic, $score];
            }
        }

        if (! $best) {
            return $this->reply(
                'Je n\'ai pas de réponse toute prête à cette question. Voulez-vous l\'envoyer à <strong>Saïda et Cyrille</strong> ? Ils répondent sous 24 à 48 h.',
                confident: false, escalate: true
            );
        }

        return $this->reply($best['answer'], confident: true, links: $best['links'] ?? []);
    }

    /** Questions and answers for the member help page, grouped by theme. */
    public function faq(User $user): array
    {
        // Admin-managed FAQ (Contenu > FAQ) when it exists.
        if (Faq::tableReady() && Faq::query()->exists()) {
            $status = null;
            $price = null;
            $fill = function (string $text) use ($user, &$status, &$price) {
                if (str_contains($text, '{statut}')) {
                    $status ??= $this->statusSentence($user);
                    $text = str_replace('{statut}', $status, $text);
                }
                if (str_contains($text, '{prix}')) {
                    $price ??= ($this->priceLabel() ?? '');
                    $text = str_replace('{prix}', $price, $text);
                }

                return $text;
            };

            $groups = [];
            foreach (Faq::forMembers()->get() as $f) {
                $groups[$f->group][] = [
                    'q'     => $fill($f->question),
                    'a'     => $fill($f->answer),
                    'links' => $f->link_url ? [[$f->link_label ?: 'En savoir plus', $f->link_url]] : [],
                ];
            }
            $order = array_values(array_unique(array_merge(Faq::GROUPS, array_keys($groups))));

            return collect($order)->filter(fn ($g) => isset($groups[$g]))->mapWithKeys(fn ($g) => [$g => $groups[$g]])->all();
        }

        $groups = [];
        foreach ($this->topics($user) as $t) {
            if (! empty($t['q'])) {
                $groups[$t['group']][] = ['q' => $t['q'], 'a' => $t['answer'], 'links' => $t['links'] ?? []];
            }
        }
        $order = ['Pratique', 'Vidéos', 'Abonnement', 'Paiement', 'Compte'];

        return collect($order)->filter(fn ($g) => isset($groups[$g]))->mapWithKeys(fn ($g) => [$g => $groups[$g]])->all();
    }

    /**
     * Starting content for the admin-editable FAQ (no member context): the
     * personal parts become the {statut} and {prix} placeholders.
     */
    public function defaultFaq(): array
    {
        $out = [];
        foreach ($this->topics(null) as $t) {
            if (empty($t['q'])) {
                continue;
            }
            [$label, $url] = $t['links'][0] ?? [null, null];
            $out[] = [
                'group'      => $t['group'],
                'question'   => $t['q'],
                'answer'     => $t['answer'],
                'link_label' => $label,
                'link_url'   => $url ? (parse_url($url, PHP_URL_PATH) ?: '/') : null,
            ];
        }

        return $out;
    }

    /** The member's own subscription status, as a sentence (used for {statut}). */
    public function statusSentence(User $user): string
    {
        $grant = $user->activeAccessGrant();
        $sub   = $user->currentSubscription();
        $state = $sub ? SubscriptionState::of($sub) : null;

        return match (true) {
            (bool) $grant => 'Votre accès est <strong>offert par l\'équipe</strong>'.($grant->ends_at ? ' jusqu\'au <strong>'.$grant->ends_at->format('d/m/Y').'</strong>' : '').'.',
            $state === SubscriptionState::MANUAL => 'Votre accès est <strong>offert par l\'équipe</strong>'.($sub->ends_at ? ' jusqu\'au <strong>'.$sub->ends_at->format('d/m/Y').'</strong>' : '').'.',
            $state === SubscriptionState::PAST_DUE => 'Votre dernier <strong>paiement a échoué</strong>. Mettez à jour votre carte dans « Mon abonnement » pour garder l\'accès.',
            $state === SubscriptionState::UNPAID => 'Votre abonnement est <strong>impayé</strong> et l\'accès est suspendu. Mettez à jour votre carte dans « Mon abonnement ».',
            $state === SubscriptionState::TRIAL => 'Vous êtes en <strong>période d\'essai</strong> jusqu\'au <strong>'.$sub->trial_ends_at?->format('d/m/Y').'</strong>.',
            $state === SubscriptionState::GRACE => 'Votre abonnement est résilié : vous gardez l\'accès jusqu\'au <strong>'.$sub->ends_at?->format('d/m/Y').'</strong>.',
            $state === SubscriptionState::ACTIVE => 'Votre abonnement est <strong>actif</strong>.',
            default => 'Vous n\'avez pas d\'abonnement actif pour le moment.',
        };
    }

    public function priceLabel(): ?string
    {
        $plan = Plan::first();

        return $plan ? number_format((float) $plan->price, 2, ',', ' ').' €' : null;
    }

    private function topics(?User $user): array
    {
        if (! $user) {
            return $this->topicsWith('{statut}', '{prix}');
        }

        return $this->topicsWith($this->statusSentence($user), $this->priceLabel());
    }

    private function topicsWith(string $status, ?string $price): array
    {
        $categories = Category::whereNull('parent_id')->orderBy('order')->pluck('name')
            ->map(fn ($n) => '« '.e($n).' »')->implode(', ');

        return [
            [
                'keywords' => ['prix', 'tarif', 'combien', 'cout', 'coute', 'formule', 'mensuel'],
                'group'    => 'Abonnement',
                'q'        => "Combien coûte l'abonnement ?",
                'answer'   => 'L\'abonnement donne un accès illimité à toutes les vidéos'.($price ? ', pour <strong>'.$price.' par mois</strong>' : '').', sans engagement. '.$status,
                'links'    => [['Mon abonnement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['statut', 'etat de mon abonnement', 'jusqu a quand', 'date de fin', 'expire', 'est il actif', 'est actif'],
                'group'    => 'Abonnement',
                'q'        => "Mon abonnement est-il actif ?",
                'answer'   => $status.' Tous les détails sont dans « Mon abonnement ».',
                'links'    => [['Mon abonnement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['resilier', 'resilie', 'resiliation', 'annuler', 'annule', 'arreter', 'desabonner', 'desinscrire', 'stopper', 'mettre fin'],
                'group'    => 'Abonnement',
                'q'        => "Comment résilier mon abonnement ?",
                'answer'   => 'Vous pouvez résilier à tout moment depuis <strong>« Mon abonnement »</strong>. Vous gardez l\'accès jusqu\'à la fin de la période déjà payée, et vous pouvez reprendre l\'abonnement tant qu\'elle n\'est pas terminée.',
                'links'    => [['Mon abonnement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['reprendre', 'reactiver', 'reabonner', 'se reabonner'],
                'group'    => 'Abonnement',
                'q'        => "Comment reprendre un abonnement résilié ?",
                'answer'   => 'Pour reprendre un abonnement résilié, ouvrez <strong>« Mon abonnement »</strong> et cliquez sur « Reprendre ». S\'il est déjà terminé, il suffit de vous abonner à nouveau.',
                'links'    => [['Mon abonnement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['carte', 'paiement', 'payer', 'prelevement', 'debit', 'refuse', 'echoue', 'bancaire', 'expiree'],
                'group'    => 'Paiement',
                'q'        => "Comment changer de carte ou régler un paiement refusé ?",
                'answer'   => 'Vous pouvez changer de carte dans <strong>« Mon abonnement »</strong>, rubrique « Moyen de paiement ». Si un paiement a échoué, mettez la carte à jour : le prélèvement est retenté automatiquement.',
                'links'    => [['Moyen de paiement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['facture', 'recu', 'historique de paiement', 'justificatif'],
                'group'    => 'Paiement',
                'q'        => "Où trouver mes factures ?",
                'answer'   => 'Toutes vos factures sont téléchargeables dans <strong>« Historique de paiements »</strong>.',
                'links'    => [['Historique de paiements', route('dashboard.historique.index')]],
            ],
            [
                'keywords' => ['essai', 'gratuit', 'periode d essai'],
                'group'    => 'Abonnement',
                'q'        => "Comment fonctionne la période d'essai ?",
                'answer'   => 'La période d\'essai gratuite est proposée une seule fois par compte, au moment du premier abonnement. '.$status,
                'links'    => [['Mon abonnement', route('dashboard.billing.index')]],
            ],
            [
                'keywords' => ['code promo', 'promo', 'reduction', 'coupon', 'remise'],
                'group'    => 'Paiement',
                'q'        => "Comment utiliser un code promo ?",
                'answer'   => 'Si vous avez un code promo, saisissez-le sur la page de paiement, au moment de vous abonner. La réduction s\'applique automatiquement pendant la durée prévue par le code.',
                'links'    => [['S\'abonner', route('checkout.index')]],
            ],
            [
                'keywords' => ['autre appareil', 'deconnecte', 'deconnexion', 'plusieurs appareils', 'partager', 'telephone et ordinateur', 'deux appareils'],
                'group'    => 'Compte',
                'q'        => "Puis-je utiliser mon compte sur plusieurs appareils ?",
                'answer'   => 'Un compte peut être utilisé sur <strong>un seul appareil à la fois</strong>. Si vous vous connectez ailleurs, l\'appareil précédent est déconnecté : reconnectez-vous simplement sur celui que vous utilisez.',
            ],
            [
                'keywords' => ['mot de passe', 'connexion impossible', 'me connecter', 'identifiant', 'oublie'],
                'group'    => 'Compte',
                'q'        => "J'ai oublié mon mot de passe",
                'answer'   => 'Sur la page de connexion, cliquez sur <strong>« Mot de passe oublié »</strong> : vous recevez un lien par email pour en choisir un nouveau. Pensez à vérifier vos spams.',
                'links'    => [['Réinitialiser le mot de passe', route('password.request')]],
            ],
            [
                'keywords' => ['email', 'adresse mail', 'telephone', 'mon profil', 'modifier mes informations', 'nom', 'date de naissance'],
                'group'    => 'Compte',
                'q'        => "Comment modifier mes informations ?",
                'answer'   => 'Vos informations (nom, téléphone, date de naissance, mot de passe) se modifient dans <strong>« Paramètres du compte »</strong>.',
                'links'    => [['Paramètres du compte', route('profile.show')]],
            ],
            [
                'keywords' => ['ne charge pas', 'ne marche pas', 'bloque', 'ecran noir', 'lecture', 'saccade', 'pas de son', 'bug', 'probleme technique'],
                'group'    => 'Vidéos',
                'q'        => "Une vidéo ne se lance pas, que faire ?",
                'answer'   => 'Essayez dans l\'ordre : 1. rechargez la page, 2. utilisez Chrome, Safari ou Firefox à jour, 3. désactivez le bloqueur de publicité ou le VPN, 4. vérifiez votre connexion. Si cela continue, envoyez-nous le nom de la vidéo et votre appareil.',
            ],
            [
                'keywords' => ['plein ecran', 'agrandir', 'fullscreen'],
                'group'    => 'Vidéos',
                'q'        => "Comment regarder en plein écran ?",
                'answer'   => 'Cliquez sur l\'icône <strong>plein écran</strong> en haut à droite de la vidéo (ou touche F sur ordinateur). Sur iPhone, utilisez le bouton plein écran du lecteur.',
            ],
            [
                'keywords' => ['telecharger', 'hors ligne', 'sans internet', 'download'],
                'group'    => 'Vidéos',
                'q'        => "Puis-je télécharger les vidéos ?",
                'answer'   => 'Les vidéos se regardent en ligne uniquement, sur le site. Elles ne sont pas téléchargeables.',
            ],
            [
                'keywords' => ['mode sombre', 'theme', 'nuit', 'sombre', 'clair'],
                'group'    => 'Compte',
                'q'        => "Comment activer le mode sombre ?",
                'answer'   => 'Le bouton <strong>lune / soleil</strong> en haut de la page passe en mode sombre ou clair. Votre choix est mémorisé.',
            ],
            [
                'keywords' => ['planning', 'programme', 'planifier', 'calendrier', 'rappel', 'organiser'],
                'group'    => 'Pratique',
                'q'        => "Comment planifier mes séances ?",
                'answer'   => 'Dans <strong>« Mon programme »</strong>, ajoutez une vidéo à un jour : vous recevez un email le matin même et un rappel avant la séance. Une séance regardée est cochée automatiquement.',
                'links'    => [['Mon programme', route('dashboard.calendar')]],
            ],
            [
                'keywords' => ['progression', 'deja vu', 'reprendre la video', 'ou j en suis', 'en cours', 'vu'],
                'group'    => 'Vidéos',
                'q'        => "Comment retrouver où j'en suis ?",
                'answer'   => 'Sur la page Vidéos, une barre rouge montre où vous vous êtes arrêtée, et le badge <strong>« Vu »</strong> les séances terminées. En rouvrant une vidéo, elle reprend où vous l\'aviez laissée. Les filtres « En cours » et « Vues » vous aident à vous y retrouver.',
                'links'    => [['Mes vidéos', route('dashboard.courses.index')]],
            ],
            [
                'keywords' => ['debutant', 'commencer', 'par ou', 'premiere fois', 'jamais fait', 'niveau'],
                'group'    => 'Pratique',
                'q'        => "Je débute, par où commencer ?",
                'answer'   => 'Commencez par <strong>« Les indispensables »</strong> : placement, respiration et alignement. Ensuite, suivez les niveaux Essentiel, puis Intermédiaire et Avancé, à votre rythme.',
                'links'    => [['Voir les vidéos', route('dashboard.courses.index')]],
            ],
            [
                'keywords' => ['combien de fois', 'frequence', 'par semaine', 'tous les jours', 'regularite'],
                'group'    => 'Pratique',
                'q'        => "Combien de séances par semaine ?",
                'answer'   => '<strong>2 à 3 séances par semaine</strong> donnent de très bons résultats. Au début, 2 séances suffisent : la régularité compte plus que l\'intensité.',
            ],
            [
                'keywords' => ['materiel', 'tapis', 'ballon', 'magic circle', 'cercle', 'rouleau', 'elastique', 'reformer'],
                'group'    => 'Pratique',
                'q'        => "Quel matériel faut-il ?",
                'answer'   => 'Les séances « Pilates Tapis » se font <strong>sans matériel</strong>, juste un tapis. D\'autres utilisent un petit matériel (ballon, rouleau, cercle, élastique) indiqué dans le titre, et certaines un Reformer.',
            ],
            [
                'keywords' => ['categorie', 'categories', 'trouver une video', 'chercher', 'filtre'],
                'group'    => 'Vidéos',
                'q'        => "Comment trouver une vidéo ?",
                'answer'   => 'Les vidéos sont rangées par catégories : '.$categories.'. Sur la page Vidéos, « Trouver une séance » filtre par catégorie, niveau, durée et progression.',
                'links'    => [['Trouver une séance', route('dashboard.courses.index')]],
            ],
            [
                'keywords' => ['respiration', 'respirer', 'souffle'],
                'group'    => 'Pratique',
                'q'        => "Comment respirer pendant les exercices ?",
                'answer'   => 'En Pilates, on inspire pour préparer le mouvement et on expire dans l\'effort, avec une respiration latérale (les côtes s\'ouvrent sur les côtés). Les vidéos « Les indispensables » l\'expliquent pas à pas.',
            ],
            [
                'keywords' => ['nouvelle video', 'nouveautes', 'nouveau contenu', 'prochaine video'],
                'group'    => 'Vidéos',
                'q'        => "Quand sortent les nouvelles vidéos ?",
                'answer'   => 'De nouvelles vidéos sont ajoutées régulièrement, et vous recevez un email à chaque nouveauté. Le filtre « Nouvelles séances » les affiche en premier.',
                'links'    => [['Nouvelles séances', route('dashboard.courses.index')]],
            ],
        ];
    }

    private function reply(string $html, bool $confident, bool $escalate = false, array $links = []): array
    {
        return [
            'answer'    => $html,
            'confident' => $confident,
            'escalate'  => $escalate,
            'links'     => array_map(fn ($l) => ['label' => $l[0], 'url' => $l[1]], $links),
        ];
    }

    private function normalize(string $text): string
    {
        $text = Str::lower(Str::ascii($text));
        $text = preg_replace("/[^a-z0-9 ]+/", ' ', $text);

        return ' '.preg_replace('/\s+/', ' ', trim($text)).' ';
    }
}
