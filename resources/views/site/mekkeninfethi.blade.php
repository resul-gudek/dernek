{{-- Mekke'nin Fethi ve Kudüs Gecesi: misafir adını ve telefonunu yazar; kayıt Google Form'a yazıldıktan sonra
     adına düzenlenmiş davetiye tarayıcıda PNG görseli olarak üretilir (canvas). --}}
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mekke'nin Fethi ve Kudüs Gecesi | Davetiye</title>
    <meta name="description" content="Mekke'nin Fethi ve Kudüs Gecesi davetiyenizi adınıza özel oluşturun.">
    <meta name="theme-color" content="#ffffff">
    {{-- Test aşaması: sayfa sitede hiçbir yerden bağlanmaz ve arama motorlarına kapalıdır. Yayına alınınca bu satır kaldırılır. --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Mekke'nin Fethi ve Kudüs Gecesi | Davetiye">
    <meta property="og:image" content="{{ asset('images/mekkeninfethi-davetiye.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=poppins:500,600&subset=latin,latin-ext&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; }
        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: #fff;
            color: #fff;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        main {
            width: 100%;
            max-width: 920px;
            display: grid;
            gap: 32px;
            align-items: center;
        }
        /* Dar ekranda önce form (ya da sonuç), altında önizleme; geniş ekranda yan yana. */
        .preview { order: 2; width: 100%; max-width: 340px; margin: 0 auto; }
        @media (min-width: 800px) {
            main { grid-template-columns: 1fr 340px; }
        }
        [hidden] { display: none !important; }
        .share { display: flex; gap: 12px; margin-top: 12px; }
        .share .secondary {
            flex: 1;
            margin: 0;
            padding: 13px 12px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-radius: 12px;
            background: transparent;
            color: #fff;
            font: 600 .95rem 'Poppins', system-ui, sans-serif;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }
        .share .secondary:hover:not(:disabled) { background: rgba(255, 255, 255, .1); border-color: #f1c75b; }
        .result .info { margin: 0 0 12px; color: #fff; font-weight: 600; font-size: 1.25rem; }
        .result .link { width: auto; margin-top: 4px; padding: 8px 0; background: none; color: rgba(255, 255, 255, .8); font-size: .9rem; font-weight: 500; text-decoration: underline; }
        .result .link:hover:not(:disabled) { background: none; color: #fff; }
        .panel {
            padding: 28px 24px;
            border-radius: 20px;
            background: #0b4f3f;
            box-shadow: 0 20px 50px rgba(11, 79, 63, .25);
        }
        h1.title { margin: -8px 0 12px; }
        h1.title img { display: block; width: 100%; max-width: 380px; height: auto; margin: 0 auto; }
        h1 { margin: 0 0 8px; font-size: clamp(1.5rem, 4vw, 2.1rem); line-height: 1.2; color: #f1c75b; }
        p { margin: 0 0 24px; color: rgba(255, 255, 255, .8); line-height: 1.6; }
        label { display: block; margin: 16px 0 8px; font-weight: 600; }
        input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid rgba(255, 255, 255, .25);
            border-radius: 12px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font: 600 1.1rem 'Poppins', system-ui, sans-serif;
            outline: none;
        }
        #name { text-transform: uppercase; }
        .terms { margin-top: 20px; border: 1px solid rgba(255, 255, 255, .2); border-radius: 12px; padding: 12px 16px; font-size: .85rem; }
        .terms summary { cursor: pointer; font-weight: 600; color: #f1c75b; }
        .terms ol { margin: 12px 0 0; padding-left: 20px; color: rgba(255, 255, 255, .8); line-height: 1.55; }
        .terms li + li { margin-top: 6px; }
        .terms a { color: #f1c75b; }
        .check { display: flex; align-items: flex-start; gap: 10px; margin: 14px 0 0; font-weight: 500; font-size: .9rem; cursor: pointer; }
        .check input { width: 20px; height: 20px; flex: none; margin: 1px 0 0; padding: 0; accent-color: #f1c75b; }
        input::placeholder { color: rgba(255, 255, 255, .4); text-transform: none; font-weight: 500; }
        input:focus { border-color: #f1c75b; }
        button {
            width: 100%;
            margin-top: 20px;
            padding: 15px 16px;
            border: 0;
            border-radius: 12px;
            background: #f1c75b;
            color: #06241d;
            font: 600 1.05rem 'Poppins', system-ui, sans-serif;
            cursor: pointer;
        }
        button:hover:not(:disabled) { background: #f7d77f; }
        button:disabled { opacity: .5; cursor: not-allowed; }
        .note { margin: 12px 0 0; font-size: .8rem; color: rgba(255, 255, 255, .6); }
        .note a { color: inherit; }
        .error { min-height: 1.5em; margin: 10px 0 0; color: #ffb4a8; font-size: .9rem; }
        canvas {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 9 / 16;
            border-radius: 14px;
            background: #0b4f3f;
            box-shadow: 0 20px 50px rgba(11, 79, 63, .3);
        }
    </style>
</head>
<body>
    <main>
        {{-- Önizleme hep görünür; kayıt tamamlanınca form yerine numara ve indirme düğmesi gelir. --}}
        <div class="preview">
            <canvas id="card" width="1080" height="1920" aria-label="Davetiye önizlemesi"></canvas>
        </div>

        <section id="result" class="panel result" hidden>
            <h1 id="result-title">Kaydınız alındı</h1>
            <p id="info" class="info" role="status"></p>
            <p>Numaralı davetiyeniz hazır. İndirip etkinlik girişinde gösterebilirsiniz.</p>
            <button id="download" type="button">Davetiyeyi İndir</button>
            {{-- Paylaşım: telefonda cihazın paylaşım menüsü (kişisel davetiye görseli + bağlantı); WhatsApp her yerde çalışır. --}}
            <div class="share">
                <button id="share" type="button" class="secondary" hidden>Paylaş</button>
                <a id="whatsapp" class="secondary" target="_blank" rel="noopener">WhatsApp'ta Paylaş</a>
            </div>
            <div id="download-error" class="error" role="alert"></div>
            <button id="edit" type="button" class="link">Bilgileri düzelt</button>
        </section>

        <form id="form" class="panel" action="{{ route('mekkeninfethi.store') }}" method="post" novalidate>
            {{-- Başlık afişteki yazının kendisidir; zemini kart yeşiliyle aynı olduğu için karta karışır. --}}
            <h1 class="title"><img src="{{ asset('images/mekkeninfethi-baslik.webp') }}" width="720" height="336"
                                   alt="Mekke'nin Fethi ve Kudüs Gecesi"></h1>
            <p>Bilgilerinizi yazıp kayıt olun; adınıza özel, numaralı davetiyeniz hazırlansın.</p>

            {{-- Bot tuzağı: insanlar görmez; dolduran istek kaydedilmez. --}}
            <input type="text" name="website" id="website" hidden tabindex="-1" autocomplete="off" aria-hidden="true">

            <label for="name">Ad Soyad</label>
            <input id="name" name="name" type="text" maxlength="40" autocomplete="name" autocapitalize="characters"
                   spellcheck="false" placeholder="Adınız Soyadınız" required autofocus>

            <label for="national-id" id="national-id-label">T.C. Kimlik No</label>
            <input id="national-id" name="national_id" type="text" maxlength="11" inputmode="numeric" autocomplete="off"
                   placeholder="11 haneli numaranız" required>
            <label class="check" for="foreign">
                <input id="foreign" name="foreign" type="checkbox">
                <span>Yabancı uyrukluyum · Foreign national</span>
            </label>

            <label for="phone">Telefon</label>
            <input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" inputmode="tel"
                   placeholder="05xx xxx xx xx" required>

            <label for="age">Yaş</label>
            <input id="age" name="age" type="number" min="1" max="120" inputmode="numeric" placeholder="Yaşınız" required>

            <div id="guardian-row" hidden>
                <label for="guardian">Veli Adı Soyadı ve Telefonu</label>
                <input id="guardian" name="guardian" type="text" maxlength="100" placeholder="Veli adı soyadı, telefonu">
            </div>
            <details class="terms" open>
                <summary>Umre Çekilişi Şartları</summary>
                <ol>
                    <li>Katılım ücretsizdir. Davetiyesini bu sayfadan alan ve geceye katılan herkes çekilişe dahildir.</li>
                    <li>Çekilişte 1 kişiye umre verilir; 1 asil ve 3 yedek numara çekilir.</li>
                    <li>Çekiliş gece sonunda salonda, katılımcıların önünde yapılır. Numarası okunduğunda salonda bulunmayan kişi çekilişten çıkarılır ve yerine yeniden çekiliş yapılır.</li>
                    <li>Her kişi tek davetiye numarasıyla katılır. Her T.C. kimlik (yabancı uyruklularda pasaport) numarasıyla yalnızca bir davetiye alınabilir; aynı kişiye ait birden fazla numara varsa yalnızca ilki geçerlidir. Pasaport numarası yazmayan yabancı uyruklular her telefon numarasıyla yalnızca bir davetiye alabilir.</li>
                    <li>Davetiyedeki ad soyad, kazananın kimliğindeki ad soyadla aynı olmalıdır. Davetiye başkasına devredilemez.</li>
                    <li>Ödül nakde çevrilemez ve başkasına devredilemez.</li>
                    <li>Ad, kimlik ya da pasaport numarası, telefon ve yaş bilgileri yalnızca etkinlik ve çekiliş için kullanılır; kazananın adı ve numarası duyurulabilir.</li>
                </ol>
            </details>
            <details class="terms">
                <summary>Kişisel Verilerin Korunması (KVKK) Aydınlatma Metni</summary>
                <ol>
                    <li>Veri sorumlusu Anadolu Gençlik Derneği Çorlu Temsilciliği’dir.</li>
                    <li>Ad soyad, telefon, yaş (18 yaşından küçükler için veli bilgisi) ve davetiye numaranız yalnızca etkinlik organizasyonu ve umre çekilişi için işlenir. Reklam ya da başka bir amaçla kullanılmaz, satılmaz.</li>
                    @if (filled(config('services.mekkeninfethi_form.national_field')))
                        <li>T.C. kimlik ya da pasaport numaranız, aynı kişinin ikinci kez kayıt olmasını önlemek ve kazananın kimliğini doğrulamak için işlenir.</li>
                    @else
                        <li>T.C. kimlik ya da pasaport numaranız yalnızca aynı kişinin ikinci kez kayıt olmasını önlemek için kullanılır; numaranın kendisi kaydedilmez, ondan üretilen geri okunamayan bir doğrulama kodu tutulur.</li>
                    @endif
                    <li>Kayıtlar Google Formlar hizmetinde (sunucuları yurt dışında olabilir) ve derneğin web sunucusunda tutulur; yasal zorunluluk dışında başka kimseyle paylaşılmaz.</li>
                    <li>Çekilişte kazananın ve yedeklerin adı ile davetiye numarası salonda duyurulabilir.</li>
                    <li>Bilgileriniz etkinlik ve çekiliş işlemleri tamamlandıktan sonra silinir.</li>
                    <li>6698 sayılı Kanun’un 11. maddesindeki haklarınız (bilgi isteme, düzeltme, silme) için <a href="{{ route('contact') }}" target="_blank" rel="noopener">iletişim sayfasından</a> başvurabilirsiniz. Ayrıntılar: <a href="{{ route('kvkk') }}" target="_blank" rel="noopener">KVKK sayfası</a>.</li>
                </ol>
            </details>
            <label class="check" for="terms">
                <input id="terms" name="terms" type="checkbox" required>
                <span>Çekiliş şartlarını ve KVKK aydınlatma metnini okudum, kabul ediyorum.</span>
            </label>

            <button id="submit" type="submit" disabled>Kayıt Ol</button>
            <div id="error" class="error" role="alert"></div>
        </form>
    </main>

    <script>
        (function () {
            var W = 1080, H = 1920;
            var NAME_Y = 778;        // "Sayın:" ile tarih satırı arasındaki boşluğun ortası
            var NAME_Y_NUMBERED = 762, NUMBER_Y = 836; // numara verilince isim biraz yukarı çıkar, altına numara yazılır
            var number = null;       // kayıt sonrası sunucunun verdiği davetiye numarası
            var NAME_MAX_WIDTH = 840;
            var FONT_MAX = 72, FONT_MIN = 34;

            var canvas = document.getElementById('card');
            var ctx = canvas.getContext('2d');
            var form = document.getElementById('form');
            var input = document.getElementById('name');
            var phone = document.getElementById('phone');
            var nationalId = document.getElementById('national-id');
            var foreign = document.getElementById('foreign');
            var age = document.getElementById('age');
            var guardian = document.getElementById('guardian');
            var guardianRow = document.getElementById('guardian-row');
            var terms = document.getElementById('terms');
            var info = document.getElementById('info');
            var sending = false;
            var button = document.getElementById('submit');
            var result = document.getElementById('result');
            var downloadButton = document.getElementById('download');
            var downloadError = document.getElementById('download-error');
            var registeredName = '';
            var shareButton = document.getElementById('share');
            var shareFile = null;    // paylaşım menüsüne verilecek kişisel davetiye görseli
            var SHARE_URL = @json(route('mekkeninfethi'));
            var SHARE_TEXT = "Mekke'nin Fethi ve Kudüs Gecesi'ne ben de katılıyorum. Sen de davetiyeni al: " + SHARE_URL;
            document.getElementById('whatsapp').href = 'https://wa.me/?text=' + encodeURIComponent(SHARE_TEXT);
            var existing = false;    // bu ad ve telefon daha önce kaydedilmiş mi
            var error = document.getElementById('error');
            var template = new Image();
            var ready = false;

            // Ad ve soyad: en az iki kelime, yalnızca harf (ve . ' -). Sunucudaki kuralla aynıdır.
            function nameValid() {
                return /^[\p{L}.'’\-]+( [\p{L}.'’\-]+)+$/u.test(cleanName()) && cleanName().length <= 40;
            }

            function cleanName() {
                return input.value.replace(/\s+/g, ' ').trim().toLocaleUpperCase('tr-TR');
            }

            function font(size) {
                return '600 ' + size + 'px Poppins, "Segoe UI", Arial, sans-serif';
            }

            function draw() {
                if (!ready) return;
                var name = cleanName();
                ctx.fillStyle = '#f4eedd'; // görsel yüklenene kadarki zemin (tasarımın krem rengi)
                ctx.fillRect(0, 0, W, H);
                ctx.drawImage(template, 0, 0, W, H);
                if (!name) return;

                var size = FONT_MAX;
                ctx.font = font(size);
                while (size > FONT_MIN && ctx.measureText(name).width > NAME_MAX_WIDTH) {
                    size -= 2;
                    ctx.font = font(size);
                }
                ctx.fillStyle = '#fff';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(name, W / 2, number ? NAME_Y_NUMBERED : NAME_Y, NAME_MAX_WIDTH);
                if (number) {
                    ctx.font = font(34);
                    ctx.fillStyle = '#f1c75b';
                    ctx.fillText('DAVETİYE NO: ' + numberLabel(), W / 2, NUMBER_Y);
                }
            }

            function numberLabel() {
                return String(number).padStart(4, '0'); // 3.000 bilete kadar: 0001 … 3000
            }

            // Sunucudaki TurkishNationalId kuralıyla aynıdır.
            function nationalIdValid() {
                var v = nationalId.value.trim();
                if (foreign.checked) return v === '' || /^(?=.*\d)[A-Za-z0-9 \-]{5,20}$/.test(v);
                if (!/^[1-9]\d{10}$/.test(v)) return false;
                var d = v.split('').map(Number);
                var tenth = ((d[0] + d[2] + d[4] + d[6] + d[8]) * 7 - (d[1] + d[3] + d[5] + d[7])) % 10;
                var sum = d.slice(0, 10).reduce(function (a, b) { return a + b; }, 0);
                return d[9] === (tenth + 10) % 10 && d[10] === sum % 10;
            }

            function phoneValid() {
                var digits = phone.value.replace(/\D/g, '').length;
                return digits >= 10 && digits <= 15 && /^[0-9 +()\-]+$/.test(phone.value.trim());
            }

            function ageValue() {
                var value = /^\d{1,3}$/.test(age.value.trim()) ? parseInt(age.value, 10) : 0;
                return value >= 1 && value <= 120 ? value : 0;
            }

            function isMinor() {
                return ageValue() > 0 && ageValue() < 18;
            }

            function ageValid() {
                return ageValue() > 0 && (!isMinor() || guardian.value.trim().length >= 5);
            }

            function refresh() {
                guardianRow.hidden = !isMinor();
                button.disabled = sending || !ready || !nameValid() || !nationalIdValid() || !phoneValid() || !ageValid() || !terms.checked;
                error.textContent = '';
                info.textContent = '';
                number = null; // bilgiler değişti; numara yeni kayıtla yeniden verilir
                draw();
            }

            function fileName(name, extension) {
                var map = { 'Ç': 'c', 'Ğ': 'g', 'İ': 'i', 'I': 'i', 'Ö': 'o', 'Ş': 's', 'Ü': 'u' };
                var slug = name.replace(/[ÇĞİIÖŞÜ]/g, function (ch) { return map[ch]; })
                    .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                return 'davetiye-' + numberLabel() + (slug ? '-' + slug : '') + '.' + extension;
            }

            // Davetiyeyi PNG görseli olarak indirir.
            function download(name) {
                // Yazı tipi yüklenmeden çizilmiş olabilir; indirmeden önce son hâliyle yeniden çiz.
                return document.fonts.load(font(FONT_MAX), name).catch(function () {}).then(function () {
                    draw();
                    return new Promise(function (resolve, reject) {
                        canvas.toBlob(function (blob) {
                            if (!blob) return reject(new Error('png'));
                            var url = URL.createObjectURL(blob);
                            var link = document.createElement('a');
                            link.href = url;
                            link.download = fileName(name, 'png');
                            document.body.appendChild(link);
                            link.click();
                            link.remove();
                            setTimeout(function () { URL.revokeObjectURL(url); }, 60000);
                            resolve();
                        }, 'image/png');
                    });
                });
            }

            // Kaydı sunucuya gönderir (sunucu Google Form'a yazar); hata varsa gösterilecek iletiyle reddeder.
            // Yoğunlukta sunucu tek tük isteği düşürebiliyor, uzun süre açık kalan sayfanın oturumu da dolabiliyor:
            // bu durumlarda misafire hata göstermeden yeniden denenir. Aynı ad ve telefon hep aynı numarayı
            // aldığı için yeniden göndermek güvenlidir.
            var RETRY_STATUS = [419, 500, 502, 503, 504, 508];
            var RETRY_DELAYS = [1500, 4000];

            // Oturum jetonunu sayfayı yeniden yüklemeden tazeler; yazılan bilgiler kaybolmaz.
            function refreshToken() {
                return fetch(SHARE_URL, { cache: 'no-store' }).then(function (res) { return res.text(); }).then(function (html) {
                    var meta = new DOMParser().parseFromString(html, 'text/html').querySelector('meta[name="csrf-token"]');
                    if (meta) document.querySelector('meta[name="csrf-token"]').content = meta.content;
                }).catch(function () {});
            }

            function register(name, attempt) {
                attempt = attempt || 0;
                return fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        name: name,
                        national_id: nationalId.value.trim(),
                        foreign: foreign.checked,
                        phone: phone.value.trim(),
                        age: ageValue(),
                        guardian: isMinor() ? guardian.value.trim() : null,
                        terms: terms.checked,
                        website: document.getElementById('website').value
                    })
                }).then(function (res) {
                    if (res.ok) return res.json().then(function (body) { number = body.number; existing = !!body.existing; });
                    if (RETRY_STATUS.indexOf(res.status) !== -1 && attempt < RETRY_DELAYS.length) {
                        return new Promise(function (resolve) { setTimeout(resolve, RETRY_DELAYS[attempt]); })
                            .then(res.status === 419 ? refreshToken : null)
                            .then(function () { return register(name, attempt + 1); });
                    }
                    return res.json().catch(function () { return {}; }).then(function (body) {
                        var first = body.errors && Object.keys(body.errors)[0];
                        var message = first ? body.errors[first][0]
                            : res.status === 419 ? 'Oturum süresi doldu. Lütfen sayfayı yenileyip tekrar deneyin.'
                            : res.status === 429 ? 'Çok fazla deneme yapıldı. Lütfen bir dakika sonra tekrar deneyin.'
                            : (res.status === 503 || res.status === 422) && body.message ? body.message
                            : 'Kaydınız alınamadı. Lütfen tekrar deneyin.';
                        throw new Error(message);
                    });
                }, function () {
                    throw new Error('Bağlantı kurulamadı. İnternetinizi kontrol edip tekrar deneyin.');
                });
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (sending) return;
                var name = cleanName();
                if (!ready || !nameValid()) {
                    error.textContent = 'Lütfen adınızı ve soyadınızı yalnızca harflerle yazın.';
                    return;
                }
                if (!nationalIdValid()) {
                    error.textContent = foreign.checked ? 'Geçerli bir pasaport ya da kimlik numarası girin.' : 'Geçerli bir T.C. kimlik numarası girin.';
                    return;
                }
                if (!phoneValid()) {
                    error.textContent = 'Geçerli bir telefon numarası girin.';
                    return;
                }
                if (!ageValid()) {
                    error.textContent = isMinor() ? '18 yaşından küçükler için veli adı ve telefonu gereklidir.' : 'Lütfen yaşınızı yazın.';
                    return;
                }
                var label = button.textContent;
                sending = true;
                button.disabled = true;
                button.textContent = 'Kaydediliyor…';
                error.textContent = '';
                register(name).then(function () {
                    // Kayıt tamam: formu gizle, numaralı davetiyenin önizlemesini ve indirme düğmesini göster.
                    registeredName = name;
                    document.getElementById('result-title').textContent = existing ? 'Zaten kayıtlısınız' : 'Kaydınız alındı';
                    info.textContent = 'Davetiye numaranız: ' + numberLabel();
                    downloadError.textContent = '';
                    form.hidden = true;
                    result.hidden = false;
                    draw();
                    document.fonts.load(font(FONT_MAX), name).catch(function () {}).then(function () {
                        draw();
                        prepareShare();
                    });
                    window.scrollTo(0, 0);
                }).catch(function (err) {
                    error.textContent = err.message;
                }).then(function () {
                    sending = false;
                    button.textContent = label;
                    button.disabled = false;
                });
            });

            // Görsel tıklamadan önce hazırlanır; paylaşım menüsü tıklama anında bekletilmeden açılabilsin.
            // Düğme yalnızca cihaz dosya paylaşımını destekliyorsa görünür.
            function prepareShare() {
                shareFile = null;
                shareButton.hidden = true;
                if (!navigator.share || !navigator.canShare || !window.File) return;
                canvas.toBlob(function (blob) {
                    if (!blob) return;
                    var file = new File([blob], fileName(registeredName, 'jpg'), { type: 'image/jpeg' });
                    if (!navigator.canShare({ files: [file] })) return;
                    shareFile = file;
                    shareButton.hidden = false;
                }, 'image/jpeg', 0.92);
            }

            shareButton.addEventListener('click', function () {
                if (!shareFile) return;
                downloadError.textContent = '';
                navigator.share({ files: [shareFile], text: SHARE_TEXT }).catch(function (err) {
                    if (err && err.name === 'AbortError') return; // misafir menüyü kapattı
                    downloadError.textContent = 'Paylaşım açılamadı. Davetiyeyi indirip elle paylaşabilirsiniz.';
                });
            });

            downloadButton.addEventListener('click', function () {
                downloadButton.disabled = true;
                downloadError.textContent = '';
                download(registeredName).catch(function () {
                    downloadError.textContent = 'Davetiye oluşturulamadı. Lütfen tekrar deneyin.';
                }).then(function () {
                    downloadButton.disabled = false;
                });
            });

            // Bilgileri düzelt: forma geri dön; aynı ad ve telefonla yeniden kayıt aynı numarayı verir.
            document.getElementById('edit').addEventListener('click', function () {
                result.hidden = true;
                form.hidden = false;
                refresh();
            });

            input.addEventListener('input', refresh);
            phone.addEventListener('input', refresh);
            nationalId.addEventListener('input', refresh);
            // Yabancı uyruklu seçilince alan pasaport numarasına göre değişir
            foreign.addEventListener('change', function () {
                var on = foreign.checked;
                document.getElementById('national-id-label').textContent = on ? 'Pasaport No (bilmiyorsanız boş bırakın)' : 'T.C. Kimlik No';
                nationalId.placeholder = on ? 'Passport number (optional)' : '11 haneli numaranız';
                nationalId.maxLength = on ? 20 : 11;
                nationalId.inputMode = on ? 'text' : 'numeric';
                nationalId.value = '';
                refresh();
            });
            age.addEventListener('input', refresh);
            terms.addEventListener('change', refresh);
            guardian.addEventListener('input', refresh);

            template.onload = function () {
                ready = true;
                refresh();
            };
            template.onerror = function () {
                error.textContent = 'Davetiye görseli yüklenemedi. Lütfen sayfayı yenileyin.';
            };
            template.src = @json(asset('images/mekkeninfethi-davetiye.jpg'));

            if (document.fonts && document.fonts.load) {
                document.fonts.load(font(FONT_MAX), 'ĞÜŞİÖÇ').then(draw, function () {});
            }
        })();
    </script>
</body>
</html>
