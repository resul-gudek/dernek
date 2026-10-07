<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Due;
use App\Models\Payment;
use App\Settings\PaytrSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * PayTR iFrame API entegrasyonu.
 *
 * @see https://dev.paytr.com/iframe-api
 */
class PaytrService
{
    public const TOKEN_URL = 'https://www.paytr.com/odeme/api/get-token';

    public const IFRAME_URL = 'https://www.paytr.com/odeme/guvenli/';

    public function __construct(
        private PaytrSettings $settings,
        private DuesService $dues,
    ) {}

    public function isAvailable(): bool
    {
        return $this->settings->isConfigured();
    }

    /**
     * Bekleyen ödeme için PayTR iframe token'ı alır ve iframe adresini döner.
     */
    public function createIframeUrl(Payment $payment): string
    {
        if (! $this->isAvailable()) {
            throw new RuntimeException('PayTR ayarları yapılandırılmamış.');
        }

        $payment->loadMissing('member', 'dues');
        $member = $payment->member;

        $payment->update(['merchant_oid' => $payment->merchant_oid ?? 'AID'.$payment->id.'T'.Str::upper(Str::random(8))]);

        $basket = base64_encode(json_encode(
            $payment->dues->map(fn (Due $due) => [$due->description, number_format((float) $due->amount, 2, '.', ''), 1])->values()->all(),
            JSON_UNESCAPED_UNICODE,
        ));

        $maxInstallment = max(0, $this->settings->max_installment);
        $fields = [
            'merchant_id' => $this->settings->merchant_id,
            'user_ip' => $payment->ip ?? request()->ip(),
            'merchant_oid' => $payment->merchant_oid,
            'email' => $member->email ?: 'uye'.$member->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'payment_amount' => (string) $this->toKurus($payment->amount),
            'user_basket' => $basket,
            'no_installment' => $maxInstallment <= 1 ? '1' : '0',
            'max_installment' => (string) $maxInstallment,
            'currency' => 'TL',
            'test_mode' => $this->settings->test_mode ? '1' : '0',
        ];

        $fields['paytr_token'] = $this->sign(
            $fields['merchant_id'].$fields['user_ip'].$fields['merchant_oid'].$fields['email']
            .$fields['payment_amount'].$fields['user_basket'].$fields['no_installment']
            .$fields['max_installment'].$fields['currency'].$fields['test_mode']
            .$this->settings->merchant_salt
        );

        $response = Http::asForm()->timeout(20)->post(self::TOKEN_URL, $fields + [
            'debug_on' => $this->settings->test_mode ? '1' : '0',
            'user_name' => $member->full_name,
            'user_address' => $member->address ?: '-',
            'user_phone' => $member->phone ?: '-',
            'merchant_ok_url' => route('member.payment.result', ['durum' => 'basarili']),
            'merchant_fail_url' => route('member.payment.result', ['durum' => 'hata']),
            'timeout_limit' => '30',
            'lang' => 'tr',
        ]);

        $data = $response->json();

        if (($data['status'] ?? null) !== 'success') {
            $reason = $data['reason'] ?? $response->body();
            $this->dues->failPayment($payment, 'Token alınamadı: '.$reason);

            throw new RuntimeException('PayTR ödeme başlatılamadı: '.$reason);
        }

        return self::IFRAME_URL.$data['token'];
    }

    /**
     * PayTR bildirim (callback) isteğini doğrular ve ödemeyi sonuçlandırır. Tekrarlanan bildirimler güvenlidir.
     */
    public function handleCallback(array $data): void
    {
        $oid = (string) ($data['merchant_oid'] ?? '');
        $status = (string) ($data['status'] ?? '');
        $totalAmount = (string) ($data['total_amount'] ?? '');

        $expectedHash = $this->sign($oid.$this->settings->merchant_salt.$status.$totalAmount);

        if (! hash_equals($expectedHash, (string) ($data['hash'] ?? ''))) {
            throw new RuntimeException('PayTR bildirimi doğrulanamadı (hash uyuşmuyor).');
        }

        DB::transaction(function () use ($oid, $status, $data) {
            $payment = Payment::where('merchant_oid', $oid)->lockForUpdate()->first();

            if (! $payment || $payment->status !== PaymentStatus::Pending) {
                return;
            }

            if ($status !== 'success') {
                $this->dues->failPayment($payment, $data['failed_reason_msg'] ?? 'Ödeme başarısız', $data);

                return;
            }

            if (isset($data['payment_amount']) && (int) $data['payment_amount'] !== $this->toKurus($payment->amount)) {
                $this->dues->failPayment($payment, 'Tutar uyuşmazlığı', $data);

                return;
            }

            $this->dues->completePayment($payment, $data);
        });
    }

    public function sign(string $value): string
    {
        return base64_encode(hash_hmac('sha256', $value, (string) $this->settings->merchant_key, true));
    }

    private function toKurus(string|float $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
