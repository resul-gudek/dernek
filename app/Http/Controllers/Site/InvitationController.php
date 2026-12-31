<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\InvitationRegistration;
use App\Models\Member;
use App\Rules\TurkishNationalId;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Mekke'nin Fethi ve Kudüs Gecesi davetiyesi: misafire sıra numarası verilir; adı, telefonu ve numarası
 * Google Form'a yazılır, kayıt başarılıysa davetiye görseli (PNG) tarayıcıda üretilir.
 */
class InvitationController extends Controller
{
    public function show(): View
    {
        return view('site.mekkeninfethi');
    }

    /** Umre çekilişi ekranı. Katılımcı listesi tarayıcıda yüklenen dosyadan okunur; burada veri tutulmaz. */
    public function draw(Request $request): View
    {
        abort_unless($request->user()->roles()->exists(), 403);

        return view('site.mekkeninfethi-cekilis');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            // Ad ve soyad: en az iki kelime, yalnızca harf (ve . ' -). Yanıt tablosuna formül ya da işaret yazılmasını da önler.
            'name' => ['required', 'string', 'max:40', 'regex:/^[\p{L}.\'’\-]+(?:\s+[\p{L}.\'’\-]+)+$/u'],
            // Yabancı uyruklular T.C. kimlik yerine pasaport / yabancı kimlik numarası yazar; bilmiyorsa boş bırakır
            'national_id' => $request->boolean('foreign')
                ? ['nullable', 'string', 'regex:/^(?=.*\d)[A-Za-z0-9 \-]{5,20}$/']
                : ['required', 'string', new TurkishNationalId],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?=(?:\D*\d){10,15}\D*$)[0-9 +()\-]+$/'],
            'age' => ['required', 'integer', 'between:1,120'],
            // 18 yaşından küçükler için veli adı ve telefonu
            'guardian' => ['nullable', 'required_if:age,'.implode(',', range(1, 17)), 'string', 'min:5', 'max:100', 'regex:/^[\p{L}\d .,\'’()+\-\/]+$/u'],
            'terms' => ['accepted'],
        ], [
            'terms.*' => 'Devam etmek için çekiliş şartlarını kabul etmelisiniz.',
            'age.*' => 'Lütfen yaşınızı yazın.',
            'guardian.*' => '18 yaşından küçükler için veli adı ve telefonu gereklidir.',
            'name.*' => 'Lütfen adınızı ve soyadınızı yalnızca harflerle yazın.',
            'phone.*' => 'Geçerli bir telefon numarası girin.',
            'national_id.required' => 'Kimlik ya da pasaport numaranızı yazın.',
            'national_id.regex' => 'Geçerli bir pasaport ya da kimlik numarası girin.',
        ]);

        // Bot tuzağı doluysa kayıt oluşturulmaz
        if (filled($request->input('website'))) {
            return $this->unavailable();
        }

        $form = config('services.mekkeninfethi_form');

        if (blank($form['id']) || blank($form['name_field']) || blank($form['phone_field']) || blank($form['age_field'])) {
            Log::error('Mekke\'nin Fethi davetiyesi: Google Form ayarları eksik (MEKKENINFETHI_FORM_*).');

            return $this->unavailable();
        }

        $registration = InvitationRegistration::forGuest($data['name'], $data['phone']);

        // Aynı misafirin eşzamanlı iki isteği forma iki satır yazmasın
        $lock = Cache::lock("invitation:{$registration->identity_hash}", 30);

        if (! $lock->get()) {
            return response()->json(['message' => 'Kaydınız işleniyor. Lütfen birkaç saniye sonra tekrar deneyin.'], 503);
        }

        try {
            return $this->record($registration->refresh(), $data, $form);
        } finally {
            $lock->release();
        }
    }

    private function record(InvitationRegistration $registration, array $data, array $form): JsonResponse
    {
        // Aynı ad ve telefon daha önce kaydedildiyse forma ikinci satır yazılmaz; misafir mevcut numarasını alır.
        // Geçerli bir T.C. / yabancı kimlik numarası hangi seçenekle yazılırsa yazılsın aynı özeti alır;
        // pasaport numarası boşluk, tire ve büyük/küçük harften bağımsızdır.
        $identityNumber = strtoupper(str_replace([' ', '-'], '', (string) ($data['national_id'] ?? '')));
        // Numara yazmayan yabancı uyrukluda telefon tekildir: özet telefondan üretilir
        $phoneOnly = $identityNumber === '';
        $nationalHash = Member::hashNationalId(match (true) {
            $phoneOnly => 'T:'.substr(preg_replace('/\D/', '', $data['phone']), -10),
            TurkishNationalId::isValid($identityNumber) => $identityNumber,
            default => "P:{$identityNumber}",
        });

        if ($registration->recorded_at) {
            // Numara yazmadan dönen yabancı uyruklu, aynı ad ve telefonla davetiyesini yeniden alır
            if ($phoneOnly) {
                return response()->json(['ok' => true, 'number' => $registration->number, 'existing' => true]);
            }

            if ($registration->national_hash !== null && $registration->national_hash !== $nationalHash) {
                return $this->rejected('Bu ad ve telefonla daha önce farklı bir kimlik numarasıyla davetiye alınmış.');
            }

            if (! $registration->claimNationalId($nationalHash)) {
                return $this->nationalIdTaken();
            }

            return response()->json(['ok' => true, 'number' => $registration->number, 'existing' => true]);
        }

        $name = mb_strtoupper(str_replace(['i', 'ı'], ['İ', 'I'], preg_replace('/\s+/u', ' ', trim($data['name']))));
        if (! $registration->claimNationalId($nationalHash)) {
            return $phoneOnly ? $this->phoneTaken() : $this->nationalIdTaken();
        }

        $number = $registration->reserveNumber($phoneOnly ? 1 : InvitationRegistration::MAX_PER_PHONE);

        if ($number === null) {
            $registration->release();

            return $phoneOnly ? $this->phoneTaken() : $this->rejected('Bu telefon numarasıyla en fazla '.InvitationRegistration::MAX_PER_PHONE.' davetiye alınabilir.');
        }

        $label = str_pad((string) $number, 4, '0', STR_PAD_LEFT);

        try {
            $response = Http::asForm()->timeout(10)->post(
                "https://docs.google.com/forms/d/e/{$form['id']}/formResponse",
                // Formda ayrı bir "Davetiye No" sorusu yoksa numara ad hücresinin başına yazılır ("0007 - AD SOYAD").
                [
                    $form['name_field'] => filled($form['number_field']) ? $name : "{$label} - {$name}",
                    $form['phone_field'] => trim($data['phone']),
                    $form['age_field'] => $data['age'] < 18 ? "{$data['age']} — Veli: ".trim($data['guardian']) : (string) $data['age'],
                ] + (filled($form['number_field']) ? [$form['number_field'] => $label] : [])
                  // Formda T.C. kimlik sorusu tanımlıysa numara oraya da yazılır
                  + (filled($form['national_field'] ?? null) && $identityNumber !== '' ? [$form['national_field'] => $identityNumber] : []),
            );
        } catch (Throwable $e) {
            Log::error('Mekke\'nin Fethi davetiyesi: Google Form\'a ulaşılamadı.', ['error' => $e->getMessage()]);

            // Bağlantı hiç kurulamadıysa numara geri bırakılır. Zaman aşımında satır yazılmış olabileceği için
            // numara bu misafirde kalır; aksi hâlde aynı numara iki kişiye verilebilirdi.
            if ($e instanceof ConnectionException && preg_match('/cURL error (6|7|35):/', $e->getMessage())) {
                $registration->release();
            }

            return $this->unavailable();
        }

        if (! $response->successful()) {
            Log::error('Mekke\'nin Fethi davetiyesi: Google Form kaydı reddetti.', ['status' => $response->status()]);
            $registration->release();

            return $this->unavailable();
        }

        $registration->update(['recorded_at' => now()]);

        return response()->json(['ok' => true, 'number' => $number, 'existing' => false]);
    }

    private function nationalIdTaken(): JsonResponse
    {
        return $this->rejected('Bu kimlik numarasıyla daha önce davetiye alınmış. Davetiyenizi yeniden indirmek için ilk kayıttaki ad soyad ve telefonu yazın.');
    }

    private function phoneTaken(): JsonResponse
    {
        return $this->rejected('Bu telefon numarasıyla daha önce davetiye alınmış. Pasaport numarası yazmadan her telefonla yalnızca bir davetiye alınabilir.');
    }

    private function rejected(string $message): JsonResponse
    {
        return response()->json(['message' => $message], 422);
    }

    private function unavailable(): JsonResponse
    {
        return response()->json(['message' => 'Kaydınız şu anda alınamadı. Lütfen biraz sonra tekrar deneyin.'], 503);
    }
}
