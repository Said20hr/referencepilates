<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('about.hero_image', '');
        $this->migrator->add('about.hero_label', '');
        $this->migrator->add('about.hero_title_line1', '');
        $this->migrator->add('about.hero_title_highlight', '');
        $this->migrator->add('about.hero_description', '');

        $this->migrator->add('about.approach_label', '');
        $this->migrator->add('about.approach_title', '');
        $this->migrator->add('about.approach_paragraph_1', '');
        $this->migrator->add('about.approach_paragraph_2', '');
        $this->migrator->add('about.approach_image', '');

        $this->migrator->add('about.history_label', '');
        $this->migrator->add('about.history_title', '');
        $this->migrator->add('about.history_paragraph_1', '');
        $this->migrator->add('about.history_paragraph_2', '');
        $this->migrator->add('about.history_full_image', '');

        $this->migrator->add('about.cyrille_label', '');
        $this->migrator->add('about.cyrille_title', '');
        $this->migrator->add('about.cyrille_paragraph_1', '');
        $this->migrator->add('about.cyrille_paragraph_2', '');
        $this->migrator->add('about.cyrille_photo', '');
        $this->migrator->add('about.cyrille_badge_1', '');
        $this->migrator->add('about.cyrille_badge_2', '');
        $this->migrator->add('about.cyrille_badge_3', '');

        $this->migrator->add('about.saida_label', '');
        $this->migrator->add('about.saida_title', '');
        $this->migrator->add('about.saida_paragraph_1', '');
        $this->migrator->add('about.saida_paragraph_2', '');
        $this->migrator->add('about.saida_photo', '');
        $this->migrator->add('about.saida_badge_1', '');
        $this->migrator->add('about.saida_badge_2', '');
        $this->migrator->add('about.saida_badge_3', '');

        $this->migrator->add('about.why_label', '');
        $this->migrator->add('about.why_title', '');
        $this->migrator->add('about.why_description', '');
        $this->migrator->add('about.why_item_1_title', '');
        $this->migrator->add('about.why_item_1_desc', '');
        $this->migrator->add('about.why_item_2_title', '');
        $this->migrator->add('about.why_item_2_desc', '');
        $this->migrator->add('about.why_item_3_title', '');
        $this->migrator->add('about.why_item_3_desc', '');

        $this->migrator->add('about.cta_title_line1', '');
        $this->migrator->add('about.cta_title_line2', '');
        $this->migrator->add('about.cta_description', '');
        $this->migrator->add('about.cta_button_label', '');
        $this->migrator->add('about.cta_image', '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('about.hero_image');
        $this->migrator->deleteIfExists('about.hero_label');
        $this->migrator->deleteIfExists('about.hero_title_line1');
        $this->migrator->deleteIfExists('about.hero_title_highlight');
        $this->migrator->deleteIfExists('about.hero_description');
        $this->migrator->deleteIfExists('about.approach_label');
        $this->migrator->deleteIfExists('about.approach_title');
        $this->migrator->deleteIfExists('about.approach_paragraph_1');
        $this->migrator->deleteIfExists('about.approach_paragraph_2');
        $this->migrator->deleteIfExists('about.approach_image');
        $this->migrator->deleteIfExists('about.history_label');
        $this->migrator->deleteIfExists('about.history_title');
        $this->migrator->deleteIfExists('about.history_paragraph_1');
        $this->migrator->deleteIfExists('about.history_paragraph_2');
        $this->migrator->deleteIfExists('about.history_full_image');
        $this->migrator->deleteIfExists('about.cyrille_label');
        $this->migrator->deleteIfExists('about.cyrille_title');
        $this->migrator->deleteIfExists('about.cyrille_paragraph_1');
        $this->migrator->deleteIfExists('about.cyrille_paragraph_2');
        $this->migrator->deleteIfExists('about.cyrille_photo');
        $this->migrator->deleteIfExists('about.cyrille_badge_1');
        $this->migrator->deleteIfExists('about.cyrille_badge_2');
        $this->migrator->deleteIfExists('about.cyrille_badge_3');
        $this->migrator->deleteIfExists('about.saida_label');
        $this->migrator->deleteIfExists('about.saida_title');
        $this->migrator->deleteIfExists('about.saida_paragraph_1');
        $this->migrator->deleteIfExists('about.saida_paragraph_2');
        $this->migrator->deleteIfExists('about.saida_photo');
        $this->migrator->deleteIfExists('about.saida_badge_1');
        $this->migrator->deleteIfExists('about.saida_badge_2');
        $this->migrator->deleteIfExists('about.saida_badge_3');
        $this->migrator->deleteIfExists('about.why_label');
        $this->migrator->deleteIfExists('about.why_title');
        $this->migrator->deleteIfExists('about.why_description');
        $this->migrator->deleteIfExists('about.why_item_1_title');
        $this->migrator->deleteIfExists('about.why_item_1_desc');
        $this->migrator->deleteIfExists('about.why_item_2_title');
        $this->migrator->deleteIfExists('about.why_item_2_desc');
        $this->migrator->deleteIfExists('about.why_item_3_title');
        $this->migrator->deleteIfExists('about.why_item_3_desc');
        $this->migrator->deleteIfExists('about.cta_title_line1');
        $this->migrator->deleteIfExists('about.cta_title_line2');
        $this->migrator->deleteIfExists('about.cta_description');
        $this->migrator->deleteIfExists('about.cta_button_label');
        $this->migrator->deleteIfExists('about.cta_image');
    }
};
