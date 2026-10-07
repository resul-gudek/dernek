<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Anasayfa slider'ı için örnek slaytlar (Nebevi İstikamet kitapçıkları).
 * Çalıştırma: php artisan db:seed --class=SliderSeeder
 */
class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'eyebrow' => 'Yeni Sayı',
                'title' => 'İnsanlığın Kurtuluş Reçetesi: Hac',
                'subtitle' => 'Nebevi İstikamet\'in 19. sayısı yayında. Değerli hocalarımızın yazılarından derlediğimiz kitapçığı hemen okuyun.',
                'link' => 'https://www.agdistanbul.org.tr/insanligin-kurtulus-recetesi:-hac---nebevi-istikamet---19',
                'button_text' => 'Hemen Oku',
                'image' => '01.jpg',
            ],
            [
                'eyebrow' => 'Nebevi İstikamet · 18',
                'title' => 'Hamd ve Şükür',
                'subtitle' => 'Nimetin farkına varmak, şükrün kapısını aralamaktır. Bu ayki sayımızda hamd ve şükrün özünü konuşuyoruz.',
                'link' => 'https://www.agdistanbul.org.tr/hamd-ve-sukur---nebevi-istikamet---18',
                'button_text' => 'Kitapçığı İncele',
                'image' => '02.jpg',
            ],
            [
                'eyebrow' => 'Nebevi İstikamet · 17',
                'title' => 'Rahmetin Zirvesi: Ramazan',
                'subtitle' => 'Ramazan\'ın bereketini ve manevi iklimini anlatan yazılarla dolu bir sayı.',
                'link' => 'https://www.agdistanbul.org.tr/rahmetin-zirvesi:-ramazan---nebevi-istikamet---17',
                'button_text' => 'Hemen Oku',
                'image' => '03.jpg',
            ],
            [
                'eyebrow' => 'Nebevi İstikamet · 16',
                'title' => 'Rahmet Mevsimi: 3 Aylar',
                'subtitle' => 'Recep, Şaban ve Ramazan: rahmet mevsimine gönülden hazırlanmak için okunacak bir rehber.',
                'link' => 'https://www.agdistanbul.org.tr/rahmet-mevsimi:-3-aylar---nebevi-istikamet---16',
                'button_text' => 'Kitapçığı İncele',
                'image' => '04.jpg',
            ],
        ];

        foreach ($slides as $sort => $data) {
            $image = $data['image'];
            unset($data['image']);

            $slider = Slider::updateOrCreate(['title' => $data['title']], $data + ['sort' => $sort, 'is_active' => true]);

            if (! $slider->hasMedia('image')) {
                $slider->addMedia(__DIR__."/content/seckiler/{$image}")->preservingOriginal()->toMediaCollection('image');
            }
        }
    }
}
