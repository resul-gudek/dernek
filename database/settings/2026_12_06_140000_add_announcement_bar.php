<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.announcement_enabled', false);
        $this->migrator->add('general.announcement_text', null);
        $this->migrator->add('general.announcement_url', null);
    }
};
