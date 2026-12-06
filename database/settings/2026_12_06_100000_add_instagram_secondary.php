<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('contact.instagram_secondary', 'https://www.instagram.com/agdkadincorlu/');
        $this->migrator->add('contact.instagram_secondary_label', 'Kadın Kolları');
    }
};
