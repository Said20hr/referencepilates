<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('welcome.enabled', true);
        $this->migrator->add('welcome.video', 'welcome/guide-reference-pilates.mp4');
        $this->migrator->add('welcome.title', 'Bienvenue chez Référence Pilates');
        $this->migrator->add('welcome.message', 'Saïda et Cyrille vous montrent en quelques minutes comment profiter de votre espace : trouver une séance, suivre vos progrès et nous poser vos questions.');
        $this->migrator->add('welcome.show_to_existing', false);
        $this->migrator->add('welcome.since', now()->toDateTimeString());
    }
};
