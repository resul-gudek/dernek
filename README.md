# Dernek Yönetim Sistemi

Dernekler için web sitesi, üye/aidat yönetimi, online aidat ödemesi (PayTR) ve toplu SMS/e-posta.
Laravel 12 + Filament 5 + MySQL/SQLite.

## Modüller

| Bölüm | Özellikler |
|---|---|
| **Yönetim paneli** (`/yonetim`) | Rol bazlı erişim: Süper Admin, Yönetici, Muhasebe, Editör |
| Üyelik | Üye kaydı, online başvuru → onay, panel daveti, Excel içe/dışa aktarma, T.C. no şifreli saklanır |
| Aidat & Ödemeler | Aidat dönemi → aktif üyeleri toplu borçlandırma, nakit/havale tahsilat, PayTR ödemeleri, gecikme takibi |
| İletişim | Toplu SMS / e-posta (hedef kitle, şablon değişkenleri, gönderim raporu), gelen mesajlar |
| İçerik | Sayfalar, haberler, duyurular, etkinlikler, foto galeri, faaliyet raporları, slider, menüler |
| Ayarlar | Genel, iletişim/sosyal medya, PayTR, SMS, SMTP, bakım modu, KVKK metni |
| **Üye paneli** (`/uye`) | Giriş (e-posta veya telefon), aidatları görme, kredi kartıyla ödeme, profil |
| **Site** | Ana sayfa, içerik sayfaları, arama, iletişim formu, üyelik başvurusu, sitemap.xml |

## Geliştirme ortamı

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed          # roller + Süper Admin (şifre ekrana yazılır)
php artisan db:seed --class=DemoSeeder   # isteğe bağlı örnek veri (uye@dernek.test / password)
php artisan storage:link
composer run dev                    # sunucu + kuyruk + vite
php artisan test
```

> Windows'ta proje yolu Türkçe karakter içeriyorsa (`C:\Users\ResulGüdek\...`) PHPUnit ve `php artisan serve`
> yolu okuyamaz. Kısa yolu kullanın: `cd C:\Users\RESULG~1\dernek` → `php vendor/bin/phpunit`,
> sunucu için `cd public && php -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php`.

## Canlıya alma (cPanel)

1. PHP 8.3+ (intl, gd, zip, pdo_mysql, fileinfo eklentileri açık) ve bir MySQL veritabanı oluşturun.
2. Projeyi `public_html` dışına yükleyin (ör. `~/dernek`), `public/` içeriğini `public_html`'e bağlayın
   (alan adının kök dizinini `~/dernek/public` yapmak en temizidir).
3. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `DB_*` (mysql), `MAIL_*`.
4. `composer install --no-dev -o`, `php artisan migrate --force --seed`, `php artisan storage:link`,
   `php artisan config:cache route:cache view:cache filament:optimize`.
5. Cron (her dakika): `* * * * * cd ~/dernek && php artisan schedule:run >> /dev/null 2>&1`
   — gecikmiş aidat işaretleme ve toplu mesaj kuyruğu bununla çalışır.
6. PayTR Mağaza Paneli → Bildirim URL: `https://alanadi/paytr/callback`. Bilgileri panelde *Ayarlar → Online Ödeme* sayfasına girin.
7. Sunucu bir proxy/CDN (ör. Cloudflare) arkasındaysa `bootstrap/app.php` içinde
   `$middleware->trustProxies(at: [...proxy IP'leri...])` ekleyin; aksi halde PayTR'ye yanlış IP gider.

## Eski sistemden notlar

Eski site (`Downloads/well-known`) ionCube ile şifrelenmiş ticari bir CMS idi ve geliştirilemiyordu. Yalnızca özellik
listesi, PayTR akışı ve SMS XML formatı referans alındı (SMS ayarlarında "XML API (eski sistemle uyumlu)").
Eski dosyalarda açık duran **veritabanı şifresi, PayTR anahtarları, SMTP ve SMS şifreleri değiştirilmelidir.**
