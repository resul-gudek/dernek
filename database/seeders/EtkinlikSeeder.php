<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;

/** Düzenli (haftalık) etkinlikler. Çalıştırma: php artisan db:seed --class=EtkinlikSeeder */
class EtkinlikSeeder extends Seeder
{
    public function run(): void
    {
        $tag = Tag::firstOrCreate(['slug' => Tag::EVENT], ['name' => 'Etkinlik']);

        foreach ([
            [
                'title' => 'İstikamet Buluşmaları',
                'recurrence' => 'Her Cuma, 19.30',
                'location' => 'Çorlu AGD İlçe Binası',
                'excerpt' => 'Ahlaki ve manevi değerlerimizi pekiştireceğimiz, istikametimizi tazeleyeceğimiz programımıza tüm kardeşlerimiz davetlidir.',
                'content' => '<p>Ahlaki ve manevi değerlerimizi pekiştireceğimiz, istikametimizi tazeleyeceğimiz <strong>İstikamet Buluşmaları</strong> programımıza tüm kardeşlerimiz davetlidir.</p>'
                    .'<ul><li>🎙️ <strong>Konuşmacı:</strong> Feti Pehlivan</li><li>📅 <strong>Tarih:</strong> Her Cuma</li><li>⏰ <strong>Saat:</strong> 19.30</li><li>📍 <strong>Mekan:</strong> Çorlu AGD İlçe Binası</li></ul>'
                    .'<p>Sizleri de aramızda görmekten mutluluk duyarız.</p>',
                'image' => 'istikamet-bulusmalari.jpg',
            ],
            [
                'title' => 'Kaşif Grubu Buluşması',
                'recurrence' => 'Her Cumartesi, 14.00',
                'location' => 'AGD Çorlu Temsilciliği',
                'excerpt' => 'Hem eğleniyor hem keşfediyoruz! Yeni dostluklar, keyifli etkinlikler ve bolca keşif seni bekliyor.',
                'content' => '<p>Hem eğleniyor hem keşfediyoruz! 🚀</p><p>Kaşif Grubu Buluşması’nda yeni dostluklar, keyifli etkinlikler ve bolca keşif seni bekliyor.</p>'
                    .'<ul><li>📅 <strong>Gün:</strong> Her Cumartesi</li><li>🕑 <strong>Saat:</strong> 14.00</li><li>📍 <strong>Mekan:</strong> AGD Çorlu Temsilciliği</li></ul>'
                    .'<p>Haydi sen de aramıza katıl! 🌟</p>',
                'image' => 'kasif-grubu-bulusmasi.png',
                'gallery' => ['kasif/kasif-1.jpg', 'kasif/kasif-2.jpg', 'kasif/kasif-3.jpg', 'kasif/kasif-4.jpg', 'kasif/kasif-5.jpg', 'kasif/kasif-6.jpg'],
            ],
            [
                'title' => 'Şuur Dersleri (Kadınlara Özel)',
                'recurrence' => 'Her Çarşamba, 13.30 - 14.30',
                'location' => 'Çorlu AGD Şube Binası',
                'excerpt' => 'Anadolu Gençlik Derneği Kadın Kolları ile şuurlu nesiller için, kadınlara yönelik haftalık sohbet programı.',
                'content' => '<p>Rabbimizin rızasını kazandığımız bir ömür geçirebilmek için her hafta birbirimize hakkı hatırlatarak, öğreticilerimizin bizler için hazırladığı sohbetleri dinlemek için buluşuyoruz. Programımız <strong>kadınlara yöneliktir</strong>.</p>'
                    .'<ul><li>📅 <strong>Gün:</strong> Her Çarşamba</li><li>⏰ <strong>Saat:</strong> 13.30 - 14.30</li><li>📍 <strong>Mekan:</strong> Çorlu AGD Şube Binası</li></ul>'
                    .'<p>Sizleri de bekliyoruz.</p><p><em>Anadolu Gençlik Derneği Çorlu Kadın Kolları</em></p>',
                'image' => 'suur-dersleri.jpg',
            ],
            [
                'title' => 'Mekke’nin Fethi ve Kudüs Gecesi',
                'starts_at' => '2026-12-31 20:00',
                'location' => 'Çorlu Halk Eğitim Merkezi',
                'is_featured' => true,
                'excerpt' => 'Mekke’nin Fethi’nin 1396. yılında, fethin ruhunu ve Kudüs sevdasını hep birlikte yaşayacağımız geceye bütün halkımız davetlidir. Geceye katılan 1 kişiye Umre ziyareti hediye!',
                'content' => '<p>Mekke’nin Fethi’nin <strong>1396. yıl dönümünde</strong>, yılın son gecesini fethin müjdesiyle karşılıyoruz. Anadolu Gençlik Derneği ve Millî Gençlik Vakfı Çorlu Temsilciliği olarak düzenlediğimiz <strong>Mekke’nin Fethi ve Kudüs Gecesi</strong>’nde, Mekke’nin fethinden aldığımız ilhamla Kudüs’ün özgürlüğü için dualarımızı birleştiriyoruz.</p>'
                    .'<h3>Programda Neler Var?</h3>'
                    .'<ul><li>📖 <strong>Kur’an-ı Kerim Tilaveti:</strong> Kur’an-ı Kerimi Güzel Okuma Türkiye İkincisi Canpolat Akgül</li>'
                    .'<li>🎤 <strong>Konuşmacı:</strong> Serhat Akçay</li>'
                    .'<li>🎶 <strong>Tasavvuf Konseri</strong></li>'
                    .'<li>🎸 <strong>Murat Göktaş ve Genç İmam Hatipliler</strong></li></ul>'
                    .'<ul><li>📅 <strong>Tarih:</strong> 31 Aralık 2026, Perşembe</li><li>⏰ <strong>Saat:</strong> 20.00</li><li>📍 <strong>Yer:</strong> Çorlu Halk Eğitim Merkezi</li></ul>'
                    .'<p>🕋 Gecemize katılan misafirlerimiz arasından <strong>1 kişiye Umre ziyareti</strong> hediye edilecektir. Çekilişe katılmak için <a href="/mekkeninfethi">davetiyenizi buradan alabilirsiniz</a>.</p>'
                    .'<p>Ailenizi ve dostlarınızı da alın gelin; bu anlamlı gecede buluşalım.</p>',
                'image' => 'mekkenin-fethi-ve-kudus-gecesi.jpg',
            ],
            [
                'title' => 'Dijital Çağda Faizsiz Ekonomi Kongresi',
                'starts_at' => '2026-12-11 09:00',
                'ends_at' => '2026-12-12 18:00',
                'location' => 'İstanbul Ticaret Üniversitesi, Eminönü Yerleşkesi',
                'excerpt' => 'Millî Görüş Enstitüsü, MGV, ESAM İstanbul, TEKDER ve İstanbul Ticaret Üniversitesi iş birliğiyle düzenlenecek uluslararası kongre 11-12 Aralık 2026’da İstanbul’da.',
                'content' => '<p>Millî Görüş Enstitüsü, Millî Gençlik Vakfı (MGV), Ekonomik ve Sosyal Araştırmalar Merkezi (ESAM) İstanbul, TEKDER ve İstanbul Ticaret Üniversitesi iş birliğiyle düzenlenecek <strong>“Dijital Çağda Faizsiz Ekonomi”</strong> başlıklı uluslararası kongre, 11-12 Aralık 2026 tarihlerinde gerçekleştirilecek.</p>'
                    .'<p>İstanbul Ticaret Üniversitesi Eminönü Yerleşkesi’nde gerçekleştirilecek kongrede, dijital çağın beraberinde getirdiği ekonomik dönüşüm ve faizsiz ekonomi modelinin geleceği kapsamlı bir şekilde ele alınacak.</p>'
                    .'<p>“Daha adil, daha kapsayıcı, sürdürülebilir bir ekonomi mümkün” anlayışıyla düzenlenecek kongrede; makroekonomik perspektif, finansal teknolojiler (fintek), yapay zekâ ve sürdürülebilirlik konuları masaya yatırılacak.</p>'
                    .'<ul><li>📅 <strong>Tarih:</strong> 11-12 Aralık 2026, Cuma-Cumartesi</li><li>📍 <strong>Yer:</strong> İstanbul Ticaret Üniversitesi, Eminönü Yerleşkesi</li></ul>'
                    .'<h3>Daha Adil Bir Ekonomi İçin Yeni Arayışlar</h3>'
                    .'<p>Kongre kapsamında küresel ekonomi politikaları ve yeni denge arayışları, katılım bankacılığı, dijital finans uygulamaları, yapay zekâ teknolojilerinin ekonomik sistemlere etkileri ve sürdürülebilir ekonomi modelleri değerlendirilecek.</p>'
                    .'<p>Faizsiz ekonomi anlayışının dijital çağın imkânlarıyla yeniden ele alınacağı kongrede, daha adil ve kapsayıcı bir ekonomik düzenin inşasına yönelik çözüm önerileri tartışılacak.</p>',
                'image' => 'faizsiz-ekonomi-kongresi.jpg',
            ],
            [
                'title' => 'Liseliler Buluşması',
                'starts_at' => '2026-02-09 20:00',
                'location' => 'AGD Çorlu İlçe Temsilciliği',
                'excerpt' => 'Kardeşlik, muhabbet ve heyecan dolu bir akşam seni bekliyor! Masa tenisi, PlayStation 5, çiğ köfte ve taze çay eşliğinde dolu dolu bir buluşma.',
                'content' => '<p>Kardeşlik, muhabbet ve heyecan dolu bir akşam seni bekliyor! 🙌</p>'
                    .'<p>Masa tenisi, PlayStation 5, çiğ köfte ve taze çay eşliğinde dolu dolu bir buluşmaya hazır mısın? 😎☕🎮</p>'
                    .'<ul><li>📅 <strong>Tarih:</strong> 9 Şubat 2026, Pazartesi</li><li>⏰ <strong>Saat:</strong> 20.00</li><li>📍 <strong>Mekan:</strong> İlçe Temsilciliği</li></ul>'
                    .'<p>Arkadaşlarını da kap gel, bu ortam kaçmaz! 🔥 Biz buradayız, sen de gel! 👊</p>',
                'image' => 'liseliler-bulusmasi.jpg',
            ],
        ] as $row) {
            $image = $row['image'];
            $gallery = $row['gallery'] ?? [];
            unset($row['image'], $row['gallery']);

            $post = Post::firstOrCreate(['title' => $row['title']], $row + ['is_published' => true, 'published_at' => now()]);
            $post->tags()->syncWithoutDetaching([$tag->id]);

            if ($image && ! $post->hasMedia('cover')) {
                $post->addMedia(__DIR__.'/content/etkinlikler/'.$image)->preservingOriginal()->toMediaCollection('cover');
            }

            if ($gallery && ! $post->hasMedia('gallery')) {
                foreach ($gallery as $file) {
                    $post->addMedia(__DIR__.'/content/etkinlikler/'.$file)->preservingOriginal()->toMediaCollection('gallery');
                }
            }
        }
    }
}
