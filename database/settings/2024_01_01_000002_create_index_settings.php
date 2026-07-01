<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('index.hero_image', '');
        $this->migrator->add('index.hero_label', '');
        $this->migrator->add('index.hero_title_line1', '');
        $this->migrator->add('index.hero_title_highlight', '');
        $this->migrator->add('index.hero_description', '');

        $this->migrator->add('index.benefits_label', '');
        $this->migrator->add('index.benefits_title', '');
        $this->migrator->add('index.benefits', []);

        $this->migrator->add('index.pricing_label', '');
        $this->migrator->add('index.pricing_title', '');
        $this->migrator->add('index.pricing_description', '');

        $this->migrator->add('index.testimonials_label', '');
        $this->migrator->add('index.testimonials_title', '');
        $this->migrator->add('index.testimonials', []);

        $this->migrator->add('index.cta_title_line1', '');
        $this->migrator->add('index.cta_title_line2', '');
        $this->migrator->add('index.cta_description', '');
        $this->migrator->add('index.cta_button_label', '');
        $this->migrator->add('index.cta_image', '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('index.hero_image');
        $this->migrator->deleteIfExists('index.hero_label');
        $this->migrator->deleteIfExists('index.hero_title_line1');
        $this->migrator->deleteIfExists('index.hero_title_highlight');
        $this->migrator->deleteIfExists('index.hero_description');
        $this->migrator->deleteIfExists('index.benefits_label');
        $this->migrator->deleteIfExists('index.benefits_title');
        $this->migrator->deleteIfExists('index.benefits');
        $this->migrator->deleteIfExists('index.pricing_label');
        $this->migrator->deleteIfExists('index.pricing_title');
        $this->migrator->deleteIfExists('index.pricing_description');
        $this->migrator->deleteIfExists('index.testimonials_label');
        $this->migrator->deleteIfExists('index.testimonials_title');
        $this->migrator->deleteIfExists('index.testimonials');
        $this->migrator->deleteIfExists('index.cta_title_line1');
        $this->migrator->deleteIfExists('index.cta_title_line2');
        $this->migrator->deleteIfExists('index.cta_description');
        $this->migrator->deleteIfExists('index.cta_button_label');
        $this->migrator->deleteIfExists('index.cta_image');
    }
};
