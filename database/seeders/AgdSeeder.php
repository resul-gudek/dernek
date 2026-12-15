<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Selection;
use App\Models\Tag;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use Illuminate\Database\Seeder;

/**
 * AGD Çorlu İlçe Temsilciliği içeriği (agdcorlu.org.tr yapısı, agd.org.tr genel merkez bağlantılarıyla).
 * Çalıştırma: php artisan db:seed --class=AgdSeeder
 */
class AgdSeeder extends Seeder
{
    public const HQ_URL = 'https://www.agd.org.tr';

    /** Birimler (komisyonlar) — agdcorlu.org.tr/birimler */
    public const UNITS = [
        'Teşkilat Komisyonu',
        'Sekretarya',
        'Organizasyon Planlama Komisyonu',
        'Mali İşler ve Yayınlar Komisyonu',
        'Eğitim Komisyonu',
        'Üniversite Komisyonu',
        'İzcilik ve Spor Komisyonu',
        'İnsan Kaynakları ve Halkla İlişkiler Komisyonu',
        'Ortaokullar Komisyonu',
        'Liseler Komisyonu',
        'Dijital İletişim ve Medya Komisyonu',
        'Hanım Üyeler Komisyonu',
    ];

    public function run(GeneralSettings $general, ContactSettings $contact): void
    {
        $general->site_name = 'Anadolu Gençlik Derneği Çorlu İlçe Temsilciliği';
        $general->site_description = 'Anadolu Gençlik Derneği Çorlu İlçe Temsilciliği resmi web sitesi. Gençlerin eğitim, kültür, spor ve sosyal faaliyetlerle gelişimine katkı sağlıyoruz.';
        // Kurumsal renk: AGD mavisi (favicon). Logo beyaz/şeffaf olduğu için başlık koyu lacivert zeminde gösterilir.
        $general->primary_color = '#0069b3';
        $general->logo = 'logo/agd-corlu.png';
        $general->save();

        $contact->phone = '0 (551) 365 58 59';
        $contact->email = 'genclik@agdcorlu.org.tr';
        $contact->address = 'Nusratiye Mah. Mavilibahçe 1. Sk. No:8A Çorlu/Tekirdağ';
        $contact->whatsapp = '0 (551) 365 58 59';
        $contact->map_embed_url = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3003.8554457938317!2d27.810469499999996!3d41.1595055!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14b4e74f45b4ba09%3A0x26470d2c30bac2cf!2sAnadolu%20Gen%C3%A7lik%20Derne%C4%9Fi%20%C3%87orlu%20Temsilcili%C4%9Fi!5e0!3m2!1str!2str!4v1758720688077!5m2!1str!2str';
        $contact->facebook = 'https://www.facebook.com/agdcorlu';
        $contact->instagram = 'https://www.instagram.com/agdcorlu';
        $contact->x = 'https://x.com/agdcorlu';
        $contact->youtube = 'https://www.youtube.com/@agdcorlu';
        $contact->nsosyal = 'https://sosyal.teknofest.app/@agdcorlu';
        $contact->youtube_channel_id = 'UCeRo140sJDlE8QU5pblpLqw';
        $contact->save();

        $about = Page::updateOrCreate(['slug' => 'hakkimizda'], [
            'title' => 'Hakkımızda',
            'is_published' => true,
            'content' => '<p>Anadolu Gençlik Derneği (AGD), kendi zamanının tanıklığını yaparak kadim olan iyinin gelenekten geleceğe taşınmasında köprü görevi üstlenmiş bir yapılanmadır.</p>'
                .'<p>Çorlu İlçe Temsilciliği olarak ortaokul, lise ve üniversite öğrencisi gençlerimizle; kaşif grupları, sabah namazı ve baba-oğul buluşmaları, Siyer-i Nebi yarışmaları, izcilik, spor ve sosyal sorumluluk çalışmaları yürütüyoruz.</p>',
        ]);

        $president = Page::updateOrCreate(['slug' => 'genel-baskan'], [
            'title' => 'Genel Başkan',
            'is_published' => true,
            'content' => '<h2>Salih TURHAN</h2>'
                .'<p>Salih Turhan, 1980\'de Kırşehir Mucur\'da doğdu. İlköğretim ve İmam Hatip Lisesi eğitimini Kırşehir\'de tamamladıktan sonra 2002\'de Yakın Doğu Üniversitesi Türk Dili ve Edebiyatı bölümüne yerleşti.</p>'
                .'<p>Kıbrıs Evrensel Sevgi ve Kardeşlik Derneği\'nde çeşitli yönetim görevlerinde bulundu. 2006-2008 yılları arasında Anadolu Gençlik Derneği Genel Merkez Orta Öğretim Başkanlığı, 2008-2011 yılları arasında Üniversiteler Başkanlığı görevlerini yürüttü. 12 Mart - 10 Ağustos 2011 tarihleri arasında Saadet Partisi Gençlik Kolları Genel Başkanlığı yaptı.</p>'
                .'<p>10 Ağustos 2011 tarihinden itibaren Anadolu Gençlik Derneği Genel Başkanlığı görevini yürütmektedir. Yüksek lisans eğitimini tamamlamıştır, Saadet Partisi Genel İdare Kurulu üyesidir. Evli ve üç çocuk babasıdır.</p>',
        ]);
        if (! $president->hasMedia('cover')) {
            $president->addMedia(__DIR__.'/content/salih-turhan.png')->preservingOriginal()->toMediaCollection('cover');
        }

        $provincial = Page::updateOrCreate(['slug' => 'il-baskani'], [
            'title' => 'İl Başkanı',
            'is_published' => true,
            'content' => '<h2>Olcay SERCAN</h2>'
                .'<p>1985 yılında Ordu\'nun Aybastı ilçesinde doğan Olcay Sercan, ilkokul, ortaokul ve lise eğitimini İstanbul\'un Üsküdar ilçesinde tamamladı. Yükseköğrenimini Ondokuz Mayıs Üniversitesi Sinop Su Ürünleri Fakültesinde tamamlayarak Su Ürünleri Mühendisi olarak mezun oldu. Akademik eğitimine Tekirdağ Namık Kemal Üniversitesi Tarım Ekonomisi Bölümünde yüksek lisans eğitimiyle devam etmektedir.</p>'
                .'<p>Millî Gençlik Vakfı (MGV) ile çocukluk yıllarında, büyüdüğü mahalle temsilciliğindeki yaz etkinliklerinde tanıştı. Ortaokul yıllarında Üsküdar MGV faaliyetlerinde aktif rol alırken, lise yıllarında sınıf ve okul başkanlığı görevlerini üstlendi. Henüz 18 yaşındayken, üniversite eğitimi için gittiği Sinop\'ta Anadolu Gençlik Derneği (AGD) Sinop Şube Başkanlığı görevini yürüttü.</p>'
                .'<p>Özel bir firmanın Tekirdağ\'daki yatırımları nedeniyle 2008 yılında kente yerleşti. AGD Tekirdağ Şubesinde birçok komisyonda aktif görevler üstlenen Olcay Sercan, 2014 yılından bu yana AGD Tekirdağ Şube Başkanlığı görevini sürdürmektedir. Hâlen Süleymanpaşa Belediye Başkanlığı bünyesinde görev yapmakta olan Olcay Sercan, evli ve üç çocuk babasıdır.</p>',
        ]);
        if (! $provincial->hasMedia('cover')) {
            $provincial->addMedia(__DIR__.'/content/il-baskani.jpg')->preservingOriginal()->toMediaCollection('cover');
        }

        $district = Page::firstOrCreate(['slug' => 'ilce-baskani'], [
            'title' => 'İlçe Başkanı',
            'is_published' => true,
            'content' => '<h2>Resul GÜDEK</h2>'
                .'<p>1996 yılında Kastamonu’nun Tosya ilçesinde doğan Resul Güdek, ilkokul ve ortaokul eğitimini İstanbul’un Üsküdar ilçesinde, lise eğitimini Tosya Anadolu Lisesinde tamamladı. Tekirdağ Namık Kemal Üniversitesi Bilgisayar Mühendisliği Bölümünden mezun oldu.</p>'
                .'<p>Üniversite yıllarında Anadolu Gençlik Derneği (AGD) Üniversite Başkanlığı görevini üstlendi. Saadet Partisi Gençlik Kolları Genel Merkezinde çeşitli görevlerde bulundu ve Saadet Partisi Tekirdağ İl Gençlik Kolları Başkanlığı yaptı.</p>'
                .'<p>Resul Güdek, evli ve bir çocuk babasıdır.</p>',
        ]);
        if (! $district->hasMedia('cover')) {
            $district->addMedia(__DIR__.'/content/ilce-baskani.jpg')->preservingOriginal()->toMediaCollection('cover');
        }

        // Genel merkez tüzüğü (agd.org.tr/tuzuk) — yerel kopya.
        $statute = Page::updateOrCreate(['slug' => 'tuzuk'], [
            'title' => 'Tüzük',
            'is_published' => true,
            'content' => file_get_contents(__DIR__.'/content/tuzuk.html'),
        ]);

        // Genel merkez "Kurumsal" sayfaları (agd.org.tr) — yerel kopya.
        $figures = [];
        foreach ([
            ['hedefledigimiz-genclik', 'Hedeflediğimiz Gençlik'],
            ['misyonumuz', 'Misyonumuz'],
            ['necmettin-erbakan', 'Prof. Dr. Necmettin Erbakan'],
            ['oguzhan-asilturk', 'Oğuzhan Asiltürk'],
            ['adnan-demirturk', 'Adnan Demirtürk'],
        ] as [$slug, $title]) {
            $figures[] = Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'is_published' => true,
                'content' => file_get_contents(__DIR__."/content/{$slug}.html"),
            ]);
        }

        $unitsHtml = '<p>Temsilciliğimiz aşağıdaki birimler (komisyonlar) aracılığıyla faaliyet göstermektedir:</p><ul>'
            .collect(self::UNITS)->map(fn ($u) => "<li>{$u}</li>")->implode('')
            .'</ul>';
        $units = Page::updateOrCreate(['slug' => 'birimler'], ['title' => 'Birimler', 'is_published' => true, 'content' => $unitsHtml]);

        foreach ([
            ['Mekke\'nin Fethi ve Kudüs Gecesi', '2025-12-17'],
            ['AGD Akademi Açıldı', '2025-11-05'],
            ['Büyük Gazze Yürüyüşü', '2025-10-15'],
            ['AGD 4. Dijital Sinema Atölyesi Açılıyor!', '2025-09-26'],
        ] as [$title, $date]) {
            $post = Post::firstOrCreate(['title' => $title], [
                'content' => "<p>{$title}</p>",
                'is_published' => true,
                'published_at' => $date,
            ]);
            $post->tags()->syncWithoutDetaching([Tag::where('slug', Tag::ANNOUNCEMENT)->value('id')]);
        }

        $this->seedEvents();
        $this->seedSelections();
        $this->seedMenus($about, $units, $president, $provincial, $district, $statute, $figures);
        $this->call(SliderSeeder::class);
    }

    /** Etkinlikler — agdcorlu.org.tr/etkinlikler (görseller content/etkinlikler altında). */
    private function seedEvents(): void
    {
        foreach ([
            ['Siyer-i Nebi Yarışması Ortaokul', '2026-05-09 10:00', null, 'Ekran-goruntusu-2026-03-03-154213.png',
                '<p>Ortaokullu gençler Efendimizin izinde! Siyer-i Nebi Yarışması başlıyor.</p><p>Son başvuru tarihi: 24 Nisan 2026. Yarışma tarihi: 9 Mayıs 2026. Türkiye geneli ödüller: 25.000 TL, 22.000 TL, 18.000 TL, 14.000 TL, 10.000 TL.</p>'],
            ['Mekke\'nin Fethi ve Kudüs Gecesi', '2025-12-31 20:00', 'Çorlu Halk Eğitim Merkezi', 'mekke.jpg',
                '<p>"Fetihlerin en şanlısı senindir" temalı gece. Programda bir kişiye umre hediye edilecektir.</p>'],
            ['Kaşif Grupları', '2025-09-26 18:00', 'AGD Vakıf Yeri', 'E_Kh7xvXEAEEZRa.jpeg',
                '<p>Yaz etkinlikleri bitti diye üzülenler için kaşif grupları başlıyor!</p>'],
            ['Siyer-i Nebi Yarışması', '2025-10-19 10:00', null, 'siyeri-nebi-2.png',
                '<p>Lise öğrencilerine yönelik Siyer-i Nebi Yarışması. Türkiye geneli ödüller: 25.000 TL, 23.000 TL, 20.000 TL, 18.000 TL, 15.000 TL ve ek ödüller.</p>'],
            ['Sabah Namazı Buluşmaları: Kıyama Kalkmanın Zamanı Geldi!', '2025-09-28 05:30', 'Süleymaniye Camii', 'WhatsApp-Image-2025-09-23-at-14.47.39_1.jpeg',
                '<p>İmsak 05:30, güneş 06:55. Namazın ardından çorba ikramı yapılacaktır.</p>'],
            ['Baba-Oğul Buluşması', '2025-10-10 19:00', 'AGD Çorlu Temsilciliği', 'WhatsApp-Image-2025-10-07-at-20.04.15_1.jpeg',
                '<p>İzci grupları ile baba-oğul buluşması: sohbet ve kaynaşma programı.</p>'],
            ['Lise Buluşması', '2025-10-12 15:00', 'AGD Çorlu Temsilciliği', 'WhatsApp-Image-2025-10-13-at-23.21.48.jpeg',
                '<p>Lise öğrencileriyle sohbet ettik, oyunlar oynadık.</p>'],
        ] as [$title, $starts, $location, $image, $description]) {
            // Aynı başlıklı duyuru olabilir (ör. Mekke'nin Fethi); etkinlik kaydı starts_at ile ayrışır.
            // starts_at'e göre eşleştirmek saat dilimi farkıyla tekrar kayıt üretiyordu; başlık + "tarihli kayıt" yeterli.
            $event = Post::where('title', $title)->whereNotNull('starts_at')->first()
                ?? Post::create([
                    'title' => $title,
                    'starts_at' => $starts,
                    'content' => $description,
                    'location' => $location,
                    'is_published' => true,
                    'published_at' => $starts,
                ]);
            $event->tags()->syncWithoutDetaching([Tag::where('slug', Tag::EVENT)->value('id')]);

            if (! $event->hasMedia('cover')) {
                $event->addMedia(__DIR__.'/content/etkinlikler/'.$image)->preservingOriginal()->toMediaCollection('cover');
            }
        }
    }

    /** Seçkiler — agdistanbul.org.tr ana sayfasındaki "Seçkiler" bölümünden (bağlantılar İstanbul şubesindeki detay sayfalarına gider). */
    private function seedSelections(): void
    {
        $items = json_decode(file_get_contents(__DIR__.'/content/seckiler.json'), true);

        foreach ($items as $item) {
            $selection = Selection::firstOrCreate(['title' => $item['title']], [
                'category' => $item['category'],
                'description' => $item['description'],
                'link' => $item['link'],
                'sort' => $item['sort'],
            ]);

            if (! $selection->hasMedia('image')) {
                $selection->addMedia(__DIR__.'/content/seckiler/'.$item['image'])->preservingOriginal()->toMediaCollection('image');
            }
        }
    }

    private function seedMenus(Page $about, Page $units, Page $president, Page $provincial, Page $district, Page $statute, array $figures): void
    {
        MenuItem::query()->delete();

        $header = [
            ['Ana Sayfa', route('home', absolute: false), []],
            ['Kurumsal', '#', [
                ['Hakkımızda', route('page', $about, false)],
                ['Genel Başkan', route('page', $president, false)],
                ['İl Başkanı', route('page', $provincial, false)],
                ['İlçe Başkanı', route('page', $district, false)],
                ['Tüzüğümüz', route('page', $statute, false)],
                ...collect($figures)->map(fn (Page $p) => [$p->title, route('page', $p, false)])->all(),
            ]],
            ['Haber ve Etkinlikler', route('feed', absolute: false), []],
            ['Birimler', route('page', $units, false), []],
            ['İletişim', route('contact', absolute: false), []],
        ];

        // Geniş (mega) menü panelinde başlıkların altında görünen kısa açıklamalar
        $descriptions = [
            'Kurumsal' => 'Derneğimizi, kadromuzu ve yolumuzu aydınlatan isimleri tanıyın.',
            'Hakkımızda' => 'Derneğimizi yakından tanıyın',
            'Genel Başkan' => 'Genel Merkez başkanımız',
            'İl Başkanı' => 'İl başkanımız',
            'İlçe Başkanı' => 'İlçe başkanımız',
            'Tüzüğümüz' => 'Dernek tüzüğünün tam metni',
            'Hedeflediğimiz Gençlik' => 'Değerlerine bağlı, şuurlu bir nesil',
            'Misyonumuz' => 'Gençlik eğitim hedeflerimiz',
            'Prof. Dr. Necmettin Erbakan' => 'Merhum Millî Görüş lideri',
            'Oğuzhan Asiltürk' => 'Millî Görüş hareketinin öncü isimlerinden',
            'Adnan Demirtürk' => 'Şehit Başkan',
        ];

        foreach ($header as $i => $row) {
            $parent = MenuItem::create([
                'location' => 'header', 'label' => $row[0], 'description' => $descriptions[$row[0]] ?? null, 'url' => $row[1],
                'open_in_new_tab' => $row[3] ?? false, 'sort' => $i,
            ]);
            foreach ($row[2] as $j => $child) {
                MenuItem::create([
                    'location' => 'header', 'parent_id' => $parent->id, 'label' => $child[0],
                    'description' => $descriptions[$child[0]] ?? null, 'url' => $child[1],
                    'open_in_new_tab' => $child[2] ?? false, 'sort' => $j,
                ]);
            }
        }

        $footer = [
            ['KVKK Aydınlatma Metni', route('kvkk', absolute: false), false],
            ['AGD Genel Merkez', self::HQ_URL, true],
            ['AGD Akademi', 'https://agdakademi.com', true],
            ['AGD Üniversite', 'https://agduniversite.com', true],
            ['Efendimizin İzinde', 'https://efendimizinizinde.com', true],
        ];
        foreach ($footer as $i => [$label, $url, $blank]) {
            MenuItem::create(['location' => 'footer', 'label' => $label, 'url' => $url, 'open_in_new_tab' => $blank, 'sort' => $i]);
        }
    }
}
