<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SmsSettings extends Settings
{
    /** log | xml */
    public string $driver;

    public ?string $api_url;

    public ?string $username;

    public ?string $password;

    public ?string $header;

    public static function group(): string
    {
        return 'sms';
    }

    public static function encrypted(): array
    {
        return ['password'];
    }
}
