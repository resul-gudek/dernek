<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public ?string $phone;

    public ?string $email;

    public ?string $address;

    public ?string $map_embed_url;

    public ?string $facebook;

    public ?string $instagram;

    public ?string $instagram_secondary = null;

    public ?string $instagram_secondary_label = null;

    public ?string $x;

    public ?string $youtube;

    public ?string $nsosyal = null;

    public ?string $youtube_channel_id;

    public ?string $whatsapp;

    public static function group(): string
    {
        return 'contact';
    }
}
