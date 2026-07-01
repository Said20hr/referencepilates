<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class FooterSettings extends Settings
{
    public string $logo;
    public string $description;
    public string $address;
    public string $phone;
    public string $email;
    public string $facebook_url;
    public string $instagram_url;
    public string $copyright_text;

    public function setDefaults(): void
    {
        $this->logo            = '';
        $this->description     = "Référence Pilates vous accompagne vers une pratique plus consciente, plus forte et plus équilibrée.";
        $this->address         = '';
        $this->phone           = '';
        $this->email           = 'contact@referencepilates.com';
        $this->facebook_url    = '';
        $this->instagram_url   = '';
        $this->copyright_text  = '© ' . date('Y') . ' Référence Pilates. Tous droits réservés.';
    }

    public static function group(): string
    {
        return 'footer';
    }
}
