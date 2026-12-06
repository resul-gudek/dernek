<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Anasayfa slider'ı: Siyer-i Nebi Yarışması.
 * Çalıştırma: php artisan db:seed --class=SliderSeeder
 */
class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'eyebrow' => 'Kaybedeni Olmayan Yarışma',
            'title' => 'Siyer-i Nebi Yarışması',
            'subtitle' => 'Liseli gençler Efendimizin (s.a.v.) izinde! Peygamber Efendimiz’in örnek hayatını öğrenmek ve onun izinde yürümek için Türkiye genelindeki bütün liseli gençlerimizi davet ediyoruz.',
            'link' => 'https://efendimizinizinde.com/bilgilendirme_formu',
            'button_text' => 'Hemen Kayıt Ol',
            'highlight' => '10 öğrenciye 1 haftalık Umre ödülü! Sınava giren tüm öğrenciler arasından kura ile, burs kapsamında verilecek.',
            'facts' => ['Son Başvuru' => '20 Aralık 2026', 'Sınav Tarihi' => '26 Aralık 2026'],
        ];

        $slider = Slider::updateOrCreate(['title' => $data['title']], $data + ['sort' => 0, 'is_active' => true]);

        if (! $slider->hasMedia('image')) {
            $slider->addMedia(__DIR__.'/content/siyer-i-nebi-yarismasi.jpg')->preservingOriginal()->toMediaCollection('image');
        }
    }
}
