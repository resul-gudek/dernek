<?php

namespace App\Services\Sms;

interface SmsProvider
{
    /**
     * @param  string  $to  5XXXXXXXXX biçiminde telefon
     *
     * @throws SmsException
     */
    public function send(string $to, string $message): void;
}
