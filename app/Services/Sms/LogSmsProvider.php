<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

/**
 * Geliştirme / test için: SMS göndermez, log dosyasına yazar.
 */
class LogSmsProvider implements SmsProvider
{
    public function send(string $to, string $message): void
    {
        Log::info("[SMS] {$to}: {$message}");
    }
}
