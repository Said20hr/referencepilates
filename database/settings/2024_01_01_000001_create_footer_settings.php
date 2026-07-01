<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('footer.logo', '');
        $this->migrator->add('footer.description', '');
        $this->migrator->add('footer.address', '');
        $this->migrator->add('footer.phone', '');
        $this->migrator->add('footer.email', '');
        $this->migrator->add('footer.facebook_url', '');
        $this->migrator->add('footer.instagram_url', '');
        $this->migrator->add('footer.copyright_text', '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('footer.logo');
        $this->migrator->deleteIfExists('footer.description');
        $this->migrator->deleteIfExists('footer.address');
        $this->migrator->deleteIfExists('footer.phone');
        $this->migrator->deleteIfExists('footer.email');
        $this->migrator->deleteIfExists('footer.facebook_url');
        $this->migrator->deleteIfExists('footer.instagram_url');
        $this->migrator->deleteIfExists('footer.copyright_text');
    }
};
