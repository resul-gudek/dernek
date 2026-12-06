<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;

    public ?string $site_description;

    public ?string $logo;

    public string $primary_color;

    public bool $maintenance_mode;

    public ?string $maintenance_message;

    public ?string $kvkk_text;

    public bool $announcement_enabled;

    public ?string $announcement_text;

    public ?string $announcement_url;

    public static function group(): string
    {
        return 'general';
    }
}
