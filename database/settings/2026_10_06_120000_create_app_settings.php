<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.site_name', 'Derneğimiz');
        $this->migrator->add('general.site_description', 'Dernek resmi web sitesi');
        $this->migrator->add('general.logo', null);
        $this->migrator->add('general.primary_color', '#b91c1c');
        $this->migrator->add('general.maintenance_mode', false);
        $this->migrator->add('general.maintenance_message', 'Sitemiz kısa bir süre bakımdadır.');
        $this->migrator->add('general.kvkk_text', null);

        foreach (['phone', 'email', 'address', 'map_embed_url', 'facebook', 'instagram', 'x', 'youtube', 'whatsapp'] as $key) {
            $this->migrator->add("contact.{$key}", null);
        }

        $this->migrator->add('paytr.enabled', false);
        $this->migrator->add('paytr.test_mode', true);
        $this->migrator->add('paytr.merchant_id', null);
        $this->migrator->addEncrypted('paytr.merchant_key', null);
        $this->migrator->addEncrypted('paytr.merchant_salt', null);
        $this->migrator->add('paytr.max_installment', 0);

        $this->migrator->add('sms.driver', 'log');
        $this->migrator->add('sms.api_url', null);
        $this->migrator->add('sms.username', null);
        $this->migrator->addEncrypted('sms.password', null);
        $this->migrator->add('sms.header', null);

        $this->migrator->add('mail.use_custom_smtp', false);
        $this->migrator->add('mail.host', null);
        $this->migrator->add('mail.port', 587);
        $this->migrator->add('mail.username', null);
        $this->migrator->addEncrypted('mail.password', null);
        $this->migrator->add('mail.encryption', 'tls');
        $this->migrator->add('mail.from_address', null);
        $this->migrator->add('mail.from_name', null);
    }
};
