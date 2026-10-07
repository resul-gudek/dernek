<?php

namespace App\Services\Sms;

use App\Settings\SmsSettings;
use Illuminate\Support\Facades\Http;

/**
 * Eski sistemin kullandığı XML POST biçimiyle uyumlu SMS sağlayıcısı
 * (<sms><username/><password/><header/><message><gsm><no/></gsm><msg/></message></sms>).
 */
class XmlSmsProvider implements SmsProvider
{
    public function __construct(private SmsSettings $settings) {}

    public function send(string $to, string $message): void
    {
        if (blank($this->settings->api_url) || blank($this->settings->username)) {
            throw new SmsException('SMS ayarları eksik.');
        }

        $e = fn (?string $v) => htmlspecialchars((string) $v, ENT_XML1);

        $xml = '<sms>'
            .'<username>'.$e($this->settings->username).'</username>'
            .'<password>'.$e($this->settings->password).'</password>'
            .'<header>'.$e($this->settings->header).'</header>'
            .'<validity>2880</validity>'
            .'<message><gsm><no>'.$e($to).'</no></gsm>'
            .'<msg><![CDATA['.str_replace(']]>', ']]]]><![CDATA[>', $message).']]></msg></message>'
            .'</sms>';

        $response = Http::withBody($xml, 'text/xml; charset=UTF-8')
            ->timeout(10)
            ->post($this->settings->api_url);

        if ($response->failed()) {
            throw new SmsException("SMS gönderilemedi (HTTP {$response->status()}): ".mb_substr($response->body(), 0, 200));
        }
    }
}
