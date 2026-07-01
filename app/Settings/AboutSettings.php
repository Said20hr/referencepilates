<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class AboutSettings extends Settings
{
    // Hero
    public string $hero_image;
    public string $hero_label;
    public string $hero_title_line1;
    public string $hero_title_highlight;
    public string $hero_description;

    // Section — Notre approche
    public string $approach_label;
    public string $approach_title;
    public string $approach_paragraph_1;
    public string $approach_paragraph_2;
    public string $approach_image;

    // Section — Notre histoire
    public string $history_label;
    public string $history_title;
    public string $history_paragraph_1;
    public string $history_paragraph_2;
    public string $history_full_image;

    // Section — Cyrille
    public string $cyrille_label;
    public string $cyrille_title;
    public string $cyrille_paragraph_1;
    public string $cyrille_paragraph_2;
    public string $cyrille_photo;
    public string $cyrille_badge_1;
    public string $cyrille_badge_2;
    public string $cyrille_badge_3;

    // Section — Saïda
    public string $saida_label;
    public string $saida_title;
    public string $saida_paragraph_1;
    public string $saida_paragraph_2;
    public string $saida_photo;
    public string $saida_badge_1;
    public string $saida_badge_2;
    public string $saida_badge_3;

    // Section — Pourquoi nous
    public string $why_label;
    public string $why_title;
    public string $why_description;
    public string $why_item_1_title;
    public string $why_item_1_desc;
    public string $why_item_2_title;
    public string $why_item_2_desc;
    public string $why_item_3_title;
    public string $why_item_3_desc;

    // CTA finale
    public string $cta_title_line1;
    public string $cta_title_line2;
    public string $cta_description;
    public string $cta_button_label;
    public string $cta_image;

    public function setDefaults(): void
    {
        $this->hero_image            = '';
        $this->hero_label            = 'Notre histoire';
        $this->hero_title_line1      = 'À propos de';
        $this->hero_title_highlight  = 'Référence Pilates';
        $this->hero_description      = "Nous accompagnons chaque personne vers une pratique plus consciente, plus forte et plus équilibrée.";

        $this->approach_label        = 'Notre philosophie';
        $this->approach_title        = 'Notre approche du mouvement';
        $this->approach_paragraph_1  = "Nous croyons en un Pilates fondé sur la précision, la compréhension et le respect de l'intégrité physique. Chaque séance est conçue pour renforcer les muscles profonds, améliorer l'alignement et développer une conscience corporelle durable.";
        $this->approach_paragraph_2  = "Notre objectif n'est pas seulement de vous faire bouger, mais de vous apprendre à bouger mieux.";
        $this->approach_image        = '';

        $this->history_label        = 'Notre histoire';
        $this->history_title        = 'Une passion transmise depuis des décennies';
        $this->history_paragraph_1  = "Notre parcours s'est construit autour d'une même conviction : le mouvement est un outil puissant lorsqu'il est enseigné avec intelligence.";
        $this->history_paragraph_2  = "De la préparation physique à l'enseignement spécialisé du Pilates, nous avons développé une approche pédagogique structurée, accessible et exigeante, destinée à accompagner chaque pratiquant dans sa progression.";
        $this->history_full_image   = '';

        $this->cyrille_label        = 'Instructeur';
        $this->cyrille_title        = 'Cyrille est là pour vous guider vers le bon geste';
        $this->cyrille_paragraph_1  = "Diplômé d'État depuis 1994, Cyrille a consacré sa vie professionnelle à l'étude du corps, de l'anatomie et de la performance physique. Formateur Pilates depuis 2007, il transmet la méthode originelle avec rigueur, pédagogie et exigence, en veillant à ce que chaque pratiquant trouve l'adaptation qui respecte son intégrité physique.";
        $this->cyrille_paragraph_2  = "Son approche allie précision, compréhension et progression intelligente — toujours à vos côtés, séance après séance.";
        $this->cyrille_photo        = '';
        $this->cyrille_badge_1      = 'Exigence & précision';
        $this->cyrille_badge_2      = 'Pédagogie claire';
        $this->cyrille_badge_3      = 'Adaptation personnalisée';

        $this->saida_label        = 'Instructrice';
        $this->saida_title        = 'Saïda est là pour vous accompagner pas à pas';
        $this->saida_paragraph_1  = "Diplômée d'État et instructrice depuis 2012, Saïda accompagne chaque élève avec enthousiasme et exigence. Son expérience du terrain nourrit un enseignement structuré, précis et accessible, où la progression se construit dans l'écoute et l'adaptation.";
        $this->saida_paragraph_2  = "Sa priorité : vous faire aimer le Pilates tout en respectant votre rythme et votre corps — à chaque séance, à vos côtés.";
        $this->saida_photo        = '';
        $this->saida_badge_1      = 'Adaptation à chaque niveau';
        $this->saida_badge_2      = 'Bienveillance et écoute';
        $this->saida_badge_3      = 'Transmission claire et accessible';

        $this->why_label         = 'Nos engagements';
        $this->why_title         = 'Pourquoi choisir Référence Pilates ?';
        $this->why_description   = "Choisir un studio Pilates, c'est choisir une méthode, une pédagogie et une vision du mouvement. Chez Référence Pilates, chaque détail est pensé pour vous offrir une pratique exigeante, accessible et durable.";
        $this->why_item_1_title  = 'Une expertise reconnue';
        $this->why_item_1_desc   = "Diplômés d'État et spécialisés depuis plus de 25 ans dans l'étude du corps et du mouvement, nous mettons notre expérience au service de votre progression.";
        $this->why_item_2_title  = 'Une pédagogie claire et exigeante';
        $this->why_item_2_desc   = "Chaque mouvement est expliqué avec précision : respiration, placements, points d'attention et adaptations. Nous croyons qu'un exercice compris est un exercice maîtrisé.";
        $this->why_item_3_title  = 'Une approche respectueuse et efficace';
        $this->why_item_3_desc   = "Même lorsque certaines séances ciblent des zones spécifiques, notre approche reste globale. Le Pilates engage l'ensemble du corps, améliore la posture et renforce l'équilibre.";

        $this->cta_title_line1   = 'Prêt à commencer';
        $this->cta_title_line2   = 'votre transformation ?';
        $this->cta_description   = "Rejoignez le studio et accédez à l'ensemble de nos cours dès aujourd'hui.";
        $this->cta_button_label  = 'Rejoindre le studio';
        $this->cta_image         = '';
    }

    public static function group(): string
    {
        return 'about';
    }
}
