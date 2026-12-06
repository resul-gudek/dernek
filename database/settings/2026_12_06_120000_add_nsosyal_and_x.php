<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('contact.nsosyal', 'https://sosyal.teknofest.app/@agdcorlu');
        $this->migrator->update('contact.x', fn ($v) => $v ?: 'https://x.com/agdcorlu');
    }
};
