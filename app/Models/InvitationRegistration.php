<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class InvitationRegistration extends Model
{
    protected $fillable = ['identity_hash', 'national_hash', 'phone_hash', 'number', 'recorded_at'];

    protected function casts(): array
    {
        return ['recorded_at' => 'datetime'];
    }

    /** Aynı telefonla (aile bireyleri için) alınabilecek en fazla davetiye */
    public const MAX_PER_PHONE = 6;

    /**
     * Ad + telefon çiftine ait kaydı verir (davetiye numarası number sütunudur). Aynı ad ve telefon — büyük/küçük harf,
     * boşluk ve 0 / +90 ön ekinden bağımsız — hep aynı kaydı alır; aynı telefondaki farklı isim yeni kayıttır.
     */
    public static function forGuest(string $name, string $phone): self
    {
        $name = mb_strtoupper(str_replace(['i', 'ı'], ['İ', 'I'], preg_replace('/\s+/u', ' ', trim($name))));
        $digits = substr(preg_replace('/\D/', '', $phone), -10);

        $key = (string) config('app.key');

        return static::firstOrCreate(
            ['identity_hash' => hash_hmac('sha256', $name.'|'.$digits, $key)],
            ['phone_hash' => hash_hmac('sha256', $digits, $key)],
        );
    }

    /**
     * Kayda boştaki en küçük numarayı verir (varsa mevcut numarasını döndürür). Böylece geri bırakılan
     * numara sıradaki misafire geçer. Telefonun davetiye sınırı dolmuşsa null döner. İlk satır kilitlenerek eşzamanlı istekler sıraya sokulur.
     */
    public function reserveNumber(int $maxPerPhone = self::MAX_PER_PHONE): ?int
    {
        return DB::transaction(function () use ($maxPerPhone) {
            static::orderBy('id')->lockForUpdate()->first();
            $this->refresh();

            if ($this->number === null) {
                if (static::where('phone_hash', $this->phone_hash)->whereNotNull('number')->count() >= $maxPerPhone) {
                    return null;
                }

                $this->update(['number' => static::smallestFreeNumber()]);
            }

            return $this->number;
        }, 3);
    }

    /** T.C. kimlik özetini bu kayda bağlar; başka bir kayıtta kullanılıyorsa false döner. */
    public function claimNationalId(string $hash): bool
    {
        if ($this->national_hash === $hash) {
            return true;
        }

        try {
            $this->update(['national_hash' => $hash]);
        } catch (UniqueConstraintViolationException) {
            $this->refresh();

            return false;
        }

        return true;
    }

    /** Forma yazılamayan kaydın numarasını ve T.C. kimlik bağını geri bırakır. */
    public function release(): void
    {
        $this->update(['number' => null, 'national_hash' => null]);
    }

    private static function smallestFreeNumber(): int
    {
        if (! static::where('number', 1)->exists()) {
            return 1;
        }

        $table = (new static)->getTable();

        return (int) DB::table("{$table} as used")
            ->leftJoin("{$table} as next", 'next.number', '=', DB::raw('used.number + 1'))
            ->whereNotNull('used.number')
            ->whereNull('next.id')
            ->min(DB::raw('used.number + 1'));
    }
}
