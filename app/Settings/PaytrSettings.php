<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class PaytrSettings extends Settings
{
    public bool $enabled;

    public bool $test_mode;

    public ?string $merchant_id;

    public ?string $merchant_key;

    public ?string $merchant_salt;

    public int $max_installment;

    public static function group(): string
    {
        return 'paytr';
    }

    public static function encrypted(): array
    {
        return ['merchant_key', 'merchant_salt'];
    }

    public function isConfigured(): bool
    {
        return $this->enabled && filled($this->merchant_id) && filled($this->merchant_key) && filled($this->merchant_salt);
    }
}
