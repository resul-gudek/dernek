<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationRegistration extends Model
{
    protected $fillable = ['identity_hash', 'recorded_at'];

    protected function casts(): array
    {
        return ['recorded_at' => 'datetime'];
    }

    /**
     * Ad + telefon çiftine ait kaydı verir (id davetiye numarasıdır). Aynı ad ve telefon — büyük/küçük harf,
     * boşluk ve 0 / +90 ön ekinden bağımsız — hep aynı kaydı alır; aynı telefondaki farklı isim yeni kayıttır.
     */
    public static function forGuest(string $name, string $phone): self
    {
        $name = mb_strtoupper(str_replace(['i', 'ı'], ['İ', 'I'], preg_replace('/\s+/u', ' ', trim($name))));
        $digits = substr(preg_replace('/\D/', '', $phone), -10);

        return static::createOrFirst(['identity_hash' => hash_hmac('sha256', $name.'|'.$digits, (string) config('app.key'))]);
    }
}
