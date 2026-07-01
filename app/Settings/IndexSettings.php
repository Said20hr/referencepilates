<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class IndexSettings extends Settings
{
    // Hero
    public string $hero_image;
    public string $hero_label;
    public string $hero_title_line1;
    public string $hero_title_highlight;
    public string $hero_description;

    // Avantages
    public string $benefits_label;
    public string $benefits_title;
    public array  $benefits; // [['icon' => '', 'text' => ''], ...]

    // Tarifs
    public string $pricing_label;
    public string $pricing_title;
    public string $pricing_description;

    // Témoignages
    public string $testimonials_label;
    public string $testimonials_title;
    public array  $testimonials; // [['name'=>'','text'=>'','photo'=>''], ...]

    // CTA finale
    public string $cta_title_line1;
    public string $cta_title_line2;
    public string $cta_description;
    public string $cta_button_label;
    public string $cta_image;

    public function setDefaults(): void
    {
        $this->hero_image            = '';
        $this->hero_label            = 'Bienvenue';
        $this->hero_title_line1      = 'Découvrez le';
        $this->hero_title_highlight  = 'vrai Pilates';
        $this->hero_description      = "Une pratique exigeante, accessible et durable, enseignée par des professionnels passionnés.";

        $this->benefits_label  = 'Nos avantages';
        $this->benefits_title  = 'Pourquoi nous choisir';
        $this->benefits        = [];

        $this->pricing_label        = 'Tarifs';
        $this->pricing_title        = 'Un abonnement simple';
        $this->pricing_description  = "14,90€ par mois, sans engagement, 14 jours d'essai offerts.";

        $this->testimonials_label  = 'Témoignages';
        $this->testimonials_title  = 'Ils nous font confiance';
        $this->testimonials        = [];

        $this->cta_title_line1   = 'Prêt à commencer';
        $this->cta_title_line2   = 'votre transformation ?';
        $this->cta_description   = "Rejoignez le studio et accédez à l'ensemble de nos cours dès aujourd'hui.";
        $this->cta_button_label  = 'Rejoindre le studio';
        $this->cta_image         = '';
    }

    public static function group(): string
    {
        return 'index';
    }
}
