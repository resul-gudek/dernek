<?php

namespace App\Services;

use App\Models\Member;
use App\Settings\GeneralSettings;
use Illuminate\Support\Number;

/**
 * Mesaj şablonlarındaki değişkenleri üye bilgileriyle doldurur.
 */
class MessageRenderer
{
    public const VARIABLES = [
        '{ad}' => 'Üyenin adı',
        '{soyad}' => 'Üyenin soyadı',
        '{ad_soyad}' => 'Ad soyad',
        '{uye_no}' => 'Üye numarası',
        '{borc}' => 'Toplam ödenmemiş aidat (₺)',
        '{dernek}' => 'Dernek adı',
        '{odeme_linki}' => 'Üye paneli aidat sayfası',
    ];

    public function render(string $template, Member $member): string
    {
        return strtr($template, [
            '{ad}' => $member->first_name,
            '{soyad}' => $member->last_name,
            '{ad_soyad}' => $member->full_name,
            '{uye_no}' => $member->member_no,
            '{borc}' => Number::currency($member->outstandingBalance(), 'TRY', 'tr'),
            '{dernek}' => app(GeneralSettings::class)->site_name,
            '{odeme_linki}' => route('member.dues'),
        ]);
    }
}
