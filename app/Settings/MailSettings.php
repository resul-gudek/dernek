<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Doluysa .env'deki MAIL_* ayarlarının yerine kullanılır.
 */
class MailSettings extends Settings
{
    public bool $use_custom_smtp;

    public ?string $host;

    public ?int $port;

    public ?string $username;

    public ?string $password;

    public ?string $encryption;

    public ?string $from_address;

    public ?string $from_name;

    public static function group(): string
    {
        return 'mail';
    }

    public static function encrypted(): array
    {
        return ['password'];
    }
}
