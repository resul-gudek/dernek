<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Anasayfa slider'ı: Mekke'nin Fethi ve Kudüs Gecesi, Siyer-i Nebi Yarışması.
 * Çalıştırma: php artisan db:seed --class=SliderSeeder
 */
class SliderSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'eyebrow' => 'Sınav 26 Aralık Cumartesi',
                'title' => 'Siyer-i Nebi Sınavı Çorlu’da',
                'subtitle' => 'Siyer-i Nebi Yarışması sınavı Çorlu sınav merkezimiz olan Çorlu Ortaokulu’nda yapılacaktır. Tekirdağ’daki tüm sınav merkezleri için afişe göz atın.',
                'link' => '/images/siyer-i-nebi-sinav-merkezleri.jpg',
                'button_text' => 'Tüm Sınav Merkezleri',
                'highlight' => 'Çorlu sınav merkezi: Çorlu Ortaokulu',
                'facts' => ['Sınav Tarihi' => '26 Aralık 2026', 'Saat' => '11.00'],
                'image' => 'siyer-i-nebi-sinav-merkezleri.jpg',
            ],
            [
                'eyebrow' => 'Fethin 1396. Yılı',
                'title' => 'Mekke’nin Fethi ve Kudüs Gecesi',
                'subtitle' => 'Kur’an tilaveti, konuşma ve tasavvuf konseriyle fethin ruhunu ve Kudüs sevdasını birlikte yaşayacağımız geceye bütün halkımız davetlidir. Çorlu Halk Eğitim Merkezi’nde buluşalım.',
                // Davetiye sayfası (/mekkeninfethi) test aşamasında: şimdilik yalnızca adresi bilen açabilir,
                // bu yüzden slayt etkinlik sayfasına gider. Yayına alınınca link '/mekkeninfethi', düğme 'Davetiyeni Al' olur.
                'link' => '/etkinlikler',
                'button_text' => 'Etkinlik Detayları',
                'highlight' => 'Geceye katılan misafirlerimiz arasından 1 kişiye Umre ziyareti hediye!',
                'facts' => ['Tarih' => '31 Aralık 2026', 'Saat' => '20.00'],
                'image' => 'etkinlikler/mekkenin-fethi-ve-kudus-gecesi.jpg',
            ],
            [
                'eyebrow' => 'Kaybedeni Olmayan Yarışma',
                'title' => 'Siyer-i Nebi Yarışması',
                'subtitle' => 'Liseli gençler Efendimizin (s.a.v.) izinde! Peygamber Efendimiz’in örnek hayatını öğrenmek ve onun izinde yürümek için Türkiye genelindeki bütün liseli gençlerimizi davet ediyoruz.',
                'link' => 'https://efendimizinizinde.com/bilgilendirme_formu',
                'button_text' => 'Hemen Kayıt Ol',
                'highlight' => '10 öğrenciye 1 haftalık Umre ödülü! Sınava giren tüm öğrenciler arasından kura ile, burs kapsamında verilecek.',
                'facts' => ['Son Başvuru' => '20 Aralık 2026', 'Sınav Tarihi' => '26 Aralık 2026'],
                'image' => 'siyer-i-nebi-yarismasi.jpg',
            ],
        ] as $sort => $data) {
            $image = $data['image'];
            unset($data['image']);

            $slider = Slider::updateOrCreate(['title' => $data['title']], $data + ['sort' => $sort, 'is_active' => true]);

            if (! $slider->hasMedia('image')) {
                $slider->addMedia(__DIR__.'/content/'.$image)->preservingOriginal()->toMediaCollection('image');
            }
        }
    }
}
