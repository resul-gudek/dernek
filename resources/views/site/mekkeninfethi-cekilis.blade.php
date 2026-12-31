{{-- Mekke'nin Fethi ve Kudüs Gecesi — umre çekilişi ekranı (yalnızca yönetim paneli kullanıcıları açabilir).
     Katılımcı listesi Google Form yanıt tablosundan indirilen CSV dosyasından tarayıcıda okunur; sunucuya gönderilmez.
     1 asil + 3 yedek çekilir; salonda olmayan listeden çıkarılır ve aynı sıra için yeniden çekilir. --}}
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Umre Çekilişi | Mekke'nin Fethi ve Kudüs Gecesi</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b4f3f">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=poppins:500,600,700&subset=latin,latin-ext&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Üst bölüm düz kart yeşili: başlık görselinin zemini onunla aynı olduğu için görsel sayfaya karışır. */
            background: #06241d radial-gradient(ellipse 140% 90% at 50% 0%, #0b4f3f 0%, #0b4f3f 55%, #06241d 100%) no-repeat;
            color: #fff;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }
        [hidden] { display: none !important; }
        button {
            padding: 10px 18px;
            border: 2px solid rgba(255, 255, 255, .3);
            border-radius: 10px;
            background: transparent;
            color: #fff;
            font: 600 .9rem 'Poppins', system-ui, sans-serif;
            cursor: pointer;
        }
        button:hover:not(:disabled) { border-color: #f1c75b; background: rgba(255, 255, 255, .08); }
        button:disabled { opacity: .4; cursor: not-allowed; }
        button.primary { border-color: #f1c75b; background: #f1c75b; color: #06241d; }
        button.primary:hover:not(:disabled) { background: #f7d77f; }

        /* Hazırlık: liste yükleme */
        .setup { width: 100%; max-width: 640px; margin: auto; padding: 24px 16px; }
        .setup .panel { padding: 28px 24px; border: 1px solid rgba(255, 255, 255, .15); border-radius: 20px; background: #0b4f3f; box-shadow: 0 20px 50px rgba(0, 0, 0, .35); }
        .setup img { display: block; width: 100%; max-width: 360px; height: auto; margin: 0 auto 8px; }
        .setup h1 { margin: 0 0 8px; font-size: 1.5rem; color: #f1c75b; text-align: center; }
        .setup p, .setup li { color: rgba(255, 255, 255, .85); line-height: 1.6; font-size: .95rem; }
        .setup ol { padding-left: 20px; }
        .setup input[type=file] { width: 100%; margin: 8px 0 4px; padding: 14px; border: 2px dashed rgba(255, 255, 255, .35); border-radius: 12px; color: #fff; font: inherit; }
        .summary { margin-top: 16px; padding: 14px 16px; border-radius: 12px; background: rgba(255, 255, 255, .08); }
        .summary strong { color: #f1c75b; font-size: 1.3rem; }
        .summary ul { margin: 8px 0 0; padding-left: 20px; font-size: .85rem; color: rgba(255, 255, 255, .75); }
        .setup .error { min-height: 1.4em; margin: 8px 0 0; color: #ffb4a8; font-size: .9rem; }
        .setup .actions { display: flex; gap: 12px; margin-top: 16px; }
        .setup .actions button { flex: 1; padding: 14px; font-size: 1rem; }

        /* Sahne */
        .stage { flex: 1; display: grid; grid-template-rows: auto 1fr auto; min-height: 100vh; padding: 2.5vh 3vw 2vh; gap: 2vh; position: relative; }
        /* Çekiliş alanının arkasında yumuşak altın ışık */
        .stage::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 45% 40% at 34% 52%, rgba(241, 199, 91, .13), transparent 70%);
            pointer-events: none;
        }
        .stage > * { position: relative; }
        .stage header { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; }
        .stage header img { grid-column: 2; height: clamp(90px, 19vh, 210px); width: auto; }
        .stage header .count {
            justify-self: end;
            padding: 10px 20px;
            border: 1px solid rgba(241, 199, 91, .45);
            border-radius: 999px;
            background: rgba(0, 0, 0, .2);
            color: rgba(255, 255, 255, .85);
            font-size: clamp(.8rem, 1.2vw, 1.05rem);
            white-space: nowrap;
        }
        .stage header .count strong { margin-right: 6px; color: #f1c75b; font-size: 1.35em; font-variant-numeric: tabular-nums; }
        .board { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr); gap: 3vw; align-items: center; }
        @media (max-width: 900px) {
            .board { grid-template-columns: 1fr; }
            .stage header { grid-template-columns: 1fr; justify-items: center; }
            .stage header img { grid-column: 1; }
            .stage header .count { justify-self: center; }
        }

        .draw {
            padding: 4vh 2vw 4.5vh;
            border: 1px solid rgba(241, 199, 91, .28);
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(255, 255, 255, .06), rgba(0, 0, 0, .18));
            box-shadow: 0 30px 80px rgba(0, 0, 0, .35), inset 0 1px 0 rgba(255, 255, 255, .08);
            text-align: center;
        }
        .draw .role {
            display: inline-block;
            padding: .35em 1.4em;
            border: 2px solid #f1c75b;
            border-radius: 999px;
            color: #f1c75b;
            font-weight: 700;
            letter-spacing: .14em;
            font-size: clamp(1rem, 2vw, 1.7rem);
        }
        /* Numara, hane hane kartlarla gösterilir */
        .draw .number { display: flex; justify-content: center; gap: clamp(8px, 1.2vw, 20px); margin: 3.5vh 0 3vh; }
        .draw .digit {
            display: grid;
            place-items: center;
            width: clamp(64px, 9.5vw, 170px);
            aspect-ratio: 3 / 4;
            border: 2px solid rgba(241, 199, 91, .45);
            border-radius: clamp(12px, 1.4vw, 24px);
            background: linear-gradient(180deg, #11705a 0%, #0a4234 49%, #072f25 51%, #0b4f3f 100%);
            box-shadow: 0 14px 30px rgba(0, 0, 0, .4), inset 0 2px 0 rgba(255, 255, 255, .12);
            color: #fff;
            font-weight: 700;
            font-size: clamp(3.2rem, 8.5vw, 9.5rem);
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }
        .draw.idle .digit { color: rgba(241, 199, 91, .35); }
        .draw.rolling .digit { color: rgba(255, 255, 255, .7); }
        .draw.revealed .digit {
            border-color: #fff3c4;
            background: linear-gradient(180deg, #ffe08a 0%, #f1c75b 49%, #dcae3c 51%, #f1c75b 100%);
            color: #06241d;
            box-shadow: 0 14px 40px rgba(241, 199, 91, .35), inset 0 2px 0 rgba(255, 255, 255, .5);
            animation: pop .6s cubic-bezier(.2, 1.4, .4, 1) backwards;
        }
        .draw.revealed .digit:nth-child(2) { animation-delay: .08s; }
        .draw.revealed .digit:nth-child(3) { animation-delay: .16s; }
        .draw.revealed .digit:nth-child(4) { animation-delay: .24s; }
        .draw.revealed .digit:nth-child(5) { animation-delay: .32s; }
        .draw .name { font-weight: 700; font-size: clamp(1.5rem, 3.8vw, 3.6rem); line-height: 1.15; min-height: 1.2em; overflow-wrap: anywhere; }
        .draw .phone { margin-top: .8vh; color: rgba(255, 255, 255, .65); font-size: clamp(.95rem, 1.7vw, 1.5rem); min-height: 1.3em; font-variant-numeric: tabular-nums; letter-spacing: .04em; }
        .draw.idle .name { color: rgba(255, 255, 255, .6); font-weight: 500; font-size: clamp(1rem, 1.8vw, 1.5rem); }
        .draw.rolling .name { color: rgba(255, 255, 255, .55); }
        .draw.revealed .name { animation: rise .7s .3s ease-out backwards; }
        @keyframes pop { from { transform: scale(.5) rotateX(70deg); opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes rise { from { transform: translateY(24px); opacity: 0; } to { transform: none; opacity: 1; } }
        @media (prefers-reduced-motion: reduce) { .draw.revealed .digit, .draw.revealed .name { animation: none; } }

        .results { display: grid; gap: 1.4vh; margin: 0; padding: 0; list-style: none; }
        .results li {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 16px;
            min-height: 9.5vh;
            padding: 1.2vh 18px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 16px;
            background: rgba(0, 0, 0, .22);
        }
        .results .slot { color: rgba(255, 255, 255, .55); font-size: .75rem; font-weight: 600; letter-spacing: .1em; }
        .results .no {
            min-width: 3.4em;
            padding: .15em .35em;
            border-radius: 10px;
            background: rgba(255, 255, 255, .07);
            text-align: center;
            font-weight: 700;
            font-size: clamp(1.3rem, 2.1vw, 2rem);
            font-variant-numeric: tabular-nums;
            color: rgba(255, 255, 255, .25);
        }
        .results .who { font-weight: 600; font-size: clamp(.95rem, 1.4vw, 1.25rem); overflow-wrap: anywhere; }
        .results .who small { display: block; color: rgba(255, 255, 255, .55); font-weight: 500; font-size: .78em; font-variant-numeric: tabular-nums; }
        .results li.filled .no { background: rgba(255, 255, 255, .12); color: #fff; }
        .results li.winner { border-color: #f1c75b; background: linear-gradient(90deg, rgba(241, 199, 91, .22), rgba(241, 199, 91, .08)); box-shadow: 0 10px 30px rgba(241, 199, 91, .12); }
        .results li.winner .slot { color: #f1c75b; }
        .results li.winner .no { background: #f1c75b; color: #06241d; }
        .results .badge { display: inline-block; margin-left: 8px; padding: 2px 8px; border-radius: 999px; background: #f1c75b; color: #06241d; font-size: .68rem; font-weight: 700; letter-spacing: .06em; vertical-align: middle; }
        .results button { padding: 6px 10px; border-width: 1px; font-size: .72rem; font-weight: 500; white-space: nowrap; opacity: .7; }
        .results button:hover:not(:disabled) { opacity: 1; }
        .absent { margin-top: 1.6vh; padding: 0 4px; color: rgba(255, 255, 255, .6); font-size: .85rem; }
        .absent .slot { font-size: .72rem; font-weight: 600; letter-spacing: .08em; }
        .absent ul { margin: 6px 0 0; padding: 0; list-style: none; }
        .absent li { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 3px 0; }
        .absent li span { text-decoration: line-through; overflow-wrap: anywhere; }
        .absent button { padding: 3px 10px; border-width: 1px; font-size: .72rem; }

        .controls { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px; }
        .controls .primary { padding: 15px 44px; border-radius: 999px; font-size: 1.15rem; box-shadow: 0 10px 30px rgba(241, 199, 91, .3); }
        .controls .secondary { border-width: 1px; font-size: .8rem; font-weight: 500; }
        .controls button.secondary { opacity: .6; }
        .controls button.secondary:hover:not(:disabled) { opacity: 1; }
        .controls .hint { flex-basis: 100%; text-align: center; color: rgba(255, 255, 255, .4); font-size: .75rem; }
        /* Tam ekranda yalnızca çekiliş düğmesi kalır; diğerleri fare üste gelince görünür. */
        :fullscreen .controls .secondary { opacity: .12; transition: opacity .2s; }
        :fullscreen .controls:hover .secondary { opacity: 1; }

        #confetti { position: fixed; inset: 0; width: 100%; height: 100%; pointer-events: none; z-index: 5; }
    </style>
</head>
<body>
    {{-- 1. adım: katılımcı listesini yükle --}}
    <section id="setup" class="setup">
        <div class="panel">
            <img src="{{ asset('images/mekkeninfethi-baslik.webp') }}" width="720" height="336" alt="Mekke'nin Fethi ve Kudüs Gecesi">
            <h1>Umre Çekilişi</h1>
            <ol>
                <li>Google Form'un <strong>Yanıtlar</strong> sekmesinden yanıt tablosunu açın.</li>
                <li>Tabloda <strong>Dosya → İndir → Virgülle ayrılmış değerler (.csv)</strong> seçin.</li>
                <li>İnen dosyayı aşağıdan yükleyin. Dosya yalnızca bu tarayıcıda okunur, siteye gönderilmez.</li>
            </ol>
            <input id="file" type="file" accept=".csv,.tsv,.txt,text/csv">
            <div id="setup-error" class="error" role="alert"></div>
            <div id="summary" class="summary" hidden>
                <div><strong id="summary-count"></strong> katılımcı çekilişe girecek</div>
                <ul id="summary-notes"></ul>
            </div>
            <div class="actions">
                <button id="start" type="button" class="primary" disabled>Çekiliş Ekranına Geç</button>
            </div>
        </div>
    </section>

    {{-- 2. adım: sahne --}}
    <section id="stage" class="stage" hidden>
        <header>
            <img src="{{ asset('images/mekkeninfethi-baslik.webp') }}" width="720" height="336" alt="Mekke'nin Fethi ve Kudüs Gecesi">
            <div class="count"><strong id="count"></strong>katılımcı</div>
        </header>

        <div class="board">
            <div id="draw" class="draw" aria-live="polite">
                <div id="role" class="role">UMRE ÇEKİLİŞİ</div>
                <div id="number" class="number"></div>
                <div id="name" class="name"></div>
                <div id="phone" class="phone"></div>
            </div>
            <div>
                <ol id="results" class="results"></ol>
                <div id="absent" class="absent" hidden>
                    <div class="slot">SALONDA OLMAYANLAR · LİSTEDEN ÇIKARILDI</div>
                    <ul id="absent-list"></ul>
                </div>
            </div>
        </div>

        <div class="controls">
            <button id="next" type="button" class="primary"></button>
            <button id="fullscreen" type="button" class="secondary">Tam Ekran</button>
            <button id="export" type="button" class="secondary" disabled>Sonucu İndir</button>
            <button id="reset" type="button" class="secondary">Sıfırla</button>
            <div class="hint secondary">Boşluk tuşu da çekilişi başlatır. Okunan kişi salonda değilse satırındaki “Salonda yok” düğmesine basın: listeden çıkarılır ve aynı sıra için yeniden çekilir.</div>
        </div>
    </section>

    <script>
        (function () {
            var SLOTS = ['ASİL KAZANAN', '1. YEDEK', '2. YEDEK', '3. YEDEK'];
            var STORE = 'mekkeninfethi-cekilis-v2';
            var ROLL_MS = 4500;

            var el = function (id) { return document.getElementById(id); };
            var setup = el('setup'), stage = el('stage'), drawBox = el('draw');
            // results: her sıra için çekilen kişi ya da null (henüz çekilmedi / yeniden çekilecek); absent: salonda olmayanlar
            var state = { participants: [], notes: [], source: '', results: emptySlots(), absent: [] };
            var rolling = false;

            /* ---------- Liste okuma ---------- */

            // Tırnaklı alanları da destekleyen CSV/TSV ayrıştırıcı. Ayraç ilk satırdan anlaşılır.
            function parseTable(text) {
                text = text.replace(/^\uFEFF/, '');
                var firstLine = text.split(/\r?\n/, 1)[0];
                var count = function (ch) { return firstLine.split(ch).length - 1; };
                var sep = count('\t') > 0 ? '\t' : (count(';') > count(',') ? ';' : ',');
                var rows = [], row = [], field = '', quoted = false;
                for (var i = 0; i < text.length; i++) {
                    var ch = text[i];
                    if (quoted) {
                        if (ch === '"') {
                            if (text[i + 1] === '"') { field += '"'; i++; } else { quoted = false; }
                        } else { field += ch; }
                    } else if (ch === '"' && field === '') {
                        quoted = true;
                    } else if (ch === sep) {
                        row.push(field); field = '';
                    } else if (ch === '\n' || ch === '\r') {
                        if (ch === '\r' && text[i + 1] === '\n') i++;
                        row.push(field); field = '';
                        rows.push(row); row = [];
                    } else { field += ch; }
                }
                if (field !== '' || row.length) { row.push(field); rows.push(row); }
                return rows.filter(function (r) { return r.some(function (c) { return c.trim() !== ''; }); });
            }

            function upper(text) {
                return text.replace(/\s+/g, ' ').trim().toLocaleUpperCase('tr-TR');
            }

            function digits(text) {
                return text.replace(/\D/g, '');
            }

            // Başlıklardan Ad-Soyad, Telefon ve Davetiye No sütunlarını bulur. "Yaşınız (… veli ismini ve telefon
            // numarasını …)" başlığı ad ve telefonla karışmasın diye yaş sütunu dışarıda tutulur.
            function findColumns(header) {
                var h = header.map(function (c) { return c.trim().toLocaleLowerCase('tr-TR'); });
                var pick = function (test) {
                    for (var i = 0; i < h.length; i++) if (h[i].indexOf('yaş') === -1 && test(h[i])) return i;
                    return -1;
                };
                return {
                    name: pick(function (c) { return /^ad\b|^ad[\s-]*soyad|isim/.test(c) && c.indexOf('telefon') === -1; }),
                    phone: pick(function (c) { return c.indexOf('telefon') !== -1; }),
                    number: pick(function (c) { return c.indexOf('davetiye') !== -1 || /^(no|numara)\b/.test(c); })
                };
            }

            function buildParticipants(rows) {
                if (rows.length < 2) throw new Error('Dosyada kayıt bulunamadı.');
                var cols = findColumns(rows[0]);
                if (cols.name < 0 || cols.phone < 0) {
                    throw new Error('Sütunlar bulunamadı. Dosyanın ilk satırında "Ad-Soyad", "Telefon Numarası" ve "Davetiye No" başlıkları olmalı.');
                }

                var byNumber = {}, byPerson = {}, list = [];
                var skipped = { noNumber: 0, test: 0, sameNumber: [], samePerson: 0 };

                rows.slice(1).forEach(function (r) {
                    var name = upper(r[cols.name] || '');
                    var rawNumber = cols.number >= 0 ? (r[cols.number] || '') : '';
                    // Eski kayıtlarda numara ad hücresinin başında olabilir: "0007 - AD SOYAD"
                    var prefixed = name.match(/^(\d{1,5})\s*-\s*(.+)$/);
                    if (prefixed) { name = prefixed[2]; if (!digits(rawNumber)) rawNumber = prefixed[1]; }

                    var number = parseInt(digits(rawNumber), 10);
                    var phone = digits(r[cols.phone] || '').slice(-10);

                    if (/TEST/.test(name) && /KAYDI|KAYIT|SİLEBİLİR/.test(name)) { skipped.test++; return; }
                    if (!name || !(number >= 1)) { skipped.noNumber++; return; }
                    if (byNumber[number]) { skipped.sameNumber.push(number); return; }
                    var person = name + '|' + phone;
                    if (byPerson[person]) { skipped.samePerson++; return; }

                    byNumber[number] = byPerson[person] = true;
                    list.push({ number: number, name: name, phone: phone });
                });

                if (!list.length) throw new Error('Geçerli katılımcı bulunamadı. Davetiye No sütununu kontrol edin.');

                var notes = [];
                if (skipped.test) notes.push(skipped.test + ' test satırı çıkarıldı.');
                if (skipped.noNumber) notes.push(skipped.noNumber + ' satırda ad ya da davetiye numarası yok; çıkarıldı.');
                if (skipped.sameNumber.length) {
                    notes.push(skipped.sameNumber.length + ' satır aynı davetiye numarasını tekrar ediyor; ilk satır geçerli sayıldı (No: '
                        + skipped.sameNumber.slice(0, 12).map(label).join(', ') + (skipped.sameNumber.length > 12 ? ' …' : '') + ').');
                }
                if (skipped.samePerson) notes.push(skipped.samePerson + ' satırda aynı ad ve telefon ikinci kez geçiyor; ilk numarası geçerli sayıldı.');
                return { participants: list, notes: notes };
            }

            /* ---------- Yardımcılar ---------- */

            function emptySlots() {
                return SLOTS.map(function () { return null; });
            }

            function label(number) {
                return String(number).padStart(4, '0');
            }

            // Ekranda telefonun yalnızca başı ve son iki hanesi görünür.
            function maskPhone(phone) {
                return phone.length === 10 ? '0' + phone.slice(0, 3) + ' *** ** ' + phone.slice(-2) : '';
            }

            function fullPhone(phone) {
                return phone.length === 10 ? '0' + phone : phone;
            }

            // Yansız rastgele tam sayı [0, n): tarayıcının kriptografik üretecinden, kalan yanlılığı reddedilerek.
            function randomInt(n) {
                var limit = Math.floor(4294967296 / n) * n, box = new Uint32Array(1);
                do { crypto.getRandomValues(box); } while (box[0] >= limit);
                return box[0] % n;
            }

            // Çekilebilecek kişiler: daha önce çekilenler ve salonda olmadığı için çıkarılanlar listeye yeniden girmez.
            function pool() {
                var out = {};
                state.results.concat(state.absent).forEach(function (r) { if (r) out[r.number] = true; });
                return state.participants.filter(function (p) { return !out[p.number]; });
            }

            // Sıradaki boş sıra (ilk çekiliş ya da salonda olmayanın yerine yeniden çekiliş); hepsi doluysa -1.
            function nextSlot() {
                return state.results.indexOf(null);
            }

            function save() {
                try { sessionStorage.setItem(STORE, JSON.stringify(state)); } catch (e) { /* depolama kapalıysa yalnızca yenilemede kaybolur */ }
            }

            /* ---------- Ekran ---------- */

            function showSummary() {
                el('summary').hidden = false;
                el('summary-count').textContent = state.participants.length.toLocaleString('tr-TR');
                var notes = el('summary-notes');
                notes.textContent = '';
                state.notes.forEach(function (text) {
                    var li = document.createElement('li');
                    li.textContent = text;
                    notes.appendChild(li);
                });
                el('start').disabled = false;
            }

            // Numarayı hane hane kartlara yazar ("?" kartları: henüz çekilmedi).
            function show(entry, role) {
                var text = entry ? label(entry.number) : '????', box = el('number');
                el('role').textContent = role;
                box.textContent = '';
                text.split('').forEach(function (ch) {
                    var digit = document.createElement('span');
                    digit.className = 'digit';
                    digit.textContent = ch;
                    box.appendChild(digit);
                });
                drawBox.classList.toggle('idle', !entry);
                el('name').textContent = entry ? entry.name : 'Çekiliş için düğmeye basın';
                el('phone').textContent = entry ? maskPhone(entry.phone) : '';
            }

            // Asil kazanan açıklandığında kısa bir konfeti.
            function confetti() {
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                var canvas = document.createElement('canvas');
                canvas.id = 'confetti';
                document.body.appendChild(canvas);
                var w = canvas.width = window.innerWidth, h = canvas.height = window.innerHeight;
                var ctx = canvas.getContext('2d'), colors = ['#f1c75b', '#ffe08a', '#ffffff', '#2fa385'];
                var pieces = [], started = performance.now(), life = 4200;
                for (var i = 0; i < 180; i++) {
                    pieces.push({
                        x: Math.random() * w, y: -20 - Math.random() * h * .5,
                        vx: (Math.random() - .5) * 3, vy: 2 + Math.random() * 4,
                        size: 6 + Math.random() * 8, spin: Math.random() * Math.PI, vs: (Math.random() - .5) * .3,
                        color: colors[i % colors.length]
                    });
                }
                (function frame(now) {
                    var age = now - started;
                    ctx.clearRect(0, 0, w, h);
                    if (age > life) { canvas.remove(); return; }
                    ctx.globalAlpha = Math.min(1, (life - age) / 800);
                    pieces.forEach(function (p) {
                        p.x += p.vx; p.y += p.vy; p.spin += p.vs;
                        ctx.save();
                        ctx.translate(p.x, p.y);
                        ctx.rotate(p.spin);
                        ctx.fillStyle = p.color;
                        ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
                        ctx.restore();
                    });
                    requestAnimationFrame(frame);
                })(started);
            }

            function renderResults() {
                var list = el('results');
                list.textContent = '';
                SLOTS.forEach(function (slot, i) {
                    var r = state.results[i];
                    var redraw = !r && state.absent.some(function (a) { return a.slot === i; });
                    var li = document.createElement('li');
                    var no = document.createElement('div');
                    no.className = 'no';
                    no.textContent = r ? label(r.number) : '—';
                    var who = document.createElement('div');
                    who.className = 'who';
                    var slotLabel = document.createElement('div');
                    slotLabel.className = 'slot';
                    slotLabel.textContent = slot + (redraw ? ' · yeniden çekilecek' : '');
                    who.appendChild(slotLabel);
                    li.appendChild(no);
                    li.appendChild(who);

                    if (r) {
                        li.classList.add('filled');
                        if (i === 0) li.classList.add('winner');
                        var nameLine = document.createElement('span');
                        nameLine.textContent = r.name;
                        who.appendChild(nameLine);
                        if (i === 0) {
                            var badge = document.createElement('span');
                            badge.className = 'badge';
                            badge.textContent = 'KAZANAN';
                            who.appendChild(badge);
                        }
                        var small = document.createElement('small');
                        small.textContent = maskPhone(r.phone);
                        who.appendChild(small);

                        var absentButton = document.createElement('button');
                        absentButton.type = 'button';
                        absentButton.className = 'secondary';
                        absentButton.textContent = 'Salonda yok';
                        absentButton.disabled = rolling;
                        absentButton.addEventListener('click', function () { markAbsent(i); });
                        li.appendChild(absentButton);
                    }
                    list.appendChild(li);
                });

                // Salonda olmayanlar: listeden çıkarıldılar. Yerine henüz çekilmediyse geri alınabilir.
                var absentBox = el('absent'), absentList = el('absent-list');
                absentBox.hidden = !state.absent.length;
                absentList.textContent = '';
                state.absent.forEach(function (a, index) {
                    var li = document.createElement('li');
                    var text = document.createElement('span');
                    text.textContent = label(a.number) + ' · ' + a.name + ' (' + SLOTS[a.slot] + ')';
                    li.appendChild(text);
                    if (!state.results[a.slot] && !rolling) {
                        var undo = document.createElement('button');
                        undo.type = 'button';
                        undo.className = 'secondary';
                        undo.textContent = 'Geri al';
                        undo.addEventListener('click', function () { undoAbsent(index); });
                        li.appendChild(undo);
                    }
                    absentList.appendChild(li);
                });

                var next = el('next'), slot = nextSlot(), started = state.results.some(Boolean) || state.absent.length;
                next.hidden = slot < 0 || !pool().length;
                next.disabled = rolling;
                next.textContent = !started ? 'Çekilişi Başlat'
                    : SLOTS[slot] + (state.absent.some(function (a) { return a.slot === slot; }) ? ' İçin Yeniden Çek' : ' İçin Çek');
                el('export').disabled = !started || rolling;
                el('reset').disabled = rolling;
            }

            // Salonda olmayan kişi listeden çıkarılır; sırası boşalır ve aynı sıra için yeniden çekilir.
            function markAbsent(slot) {
                var r = state.results[slot];
                if (!r || rolling) return;
                state.absent.push({ number: r.number, name: r.name, phone: r.phone, slot: slot });
                state.results[slot] = null;
                save();
                drawBox.classList.remove('revealed');
                show(null, SLOTS[slot]);
                el('name').textContent = 'Yeniden çekilecek';
                renderResults();
            }

            function undoAbsent(index) {
                var a = state.absent[index];
                if (!a || state.results[a.slot] || rolling) return;
                state.absent.splice(index, 1);
                state.results[a.slot] = { number: a.number, name: a.name, phone: a.phone };
                save();
                drawBox.classList.add('revealed');
                show(a, SLOTS[a.slot]);
                renderResults();
            }

            function openStage() {
                setup.hidden = true;
                stage.hidden = false;
                el('count').textContent = state.participants.length.toLocaleString('tr-TR');
                if (state.results[0]) { drawBox.classList.add('revealed'); show(state.results[0], SLOTS[0]); } else { show(null, 'UMRE ÇEKİLİŞİ'); }
                renderResults();
            }

            /* ---------- Çekiliş ---------- */

            function drawNext() {
                var candidates = pool(), slot = nextSlot();
                if (rolling || slot < 0 || !candidates.length) return;

                // Kazanan baştan, yansız seçilir; dönen numaralar yalnızca gösteridir.
                var chosen = candidates[randomInt(candidates.length)];
                var role = SLOTS[slot];
                rolling = true;
                drawBox.classList.remove('revealed');
                drawBox.classList.add('rolling');
                renderResults();

                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var duration = reduced ? 600 : ROLL_MS, started = performance.now();

                (function tick() {
                    var progress = (performance.now() - started) / duration;
                    if (progress >= 1) {
                        rolling = false;
                        state.results[slot] = { number: chosen.number, name: chosen.name, phone: chosen.phone };
                        save();
                        drawBox.classList.remove('rolling');
                        show(chosen, role);
                        void drawBox.offsetWidth; // animasyonu yeniden başlat
                        drawBox.classList.add('revealed');
                        renderResults();
                        if (slot === 0) confetti();
                        return;
                    }
                    show(candidates[randomInt(candidates.length)], role);
                    setTimeout(tick, 45 + 260 * progress * progress * progress); // sona doğru yavaşlar
                })();
            }

            function exportResults() {
                var lines = [
                    "Mekke'nin Fethi ve Kudüs Gecesi — Umre Çekilişi Sonucu",
                    'Tarih: ' + new Date().toLocaleString('tr-TR'),
                    'Liste: ' + state.source,
                    'Çekilişe giren katılımcı: ' + state.participants.length,
                    ''
                ];
                state.results.forEach(function (r, i) {
                    lines.push(SLOTS[i] + ': ' + (r ? 'No ' + label(r.number) + ' — ' + r.name + ' — ' + fullPhone(r.phone) : '(çekilmedi)'));
                });
                if (state.absent.length) lines.push('', 'Salonda olmadığı için listeden çıkarılanlar:');
                state.absent.forEach(function (a) {
                    lines.push('- No ' + label(a.number) + ' — ' + a.name + ' — ' + fullPhone(a.phone) + ' (' + SLOTS[a.slot] + ' olarak çekilmişti)');
                });
                state.notes.forEach(function (n, i) { lines.push((i ? '' : '\nListe notları:\n') + '- ' + n); });

                var url = URL.createObjectURL(new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/plain;charset=utf-8' }));
                var link = document.createElement('a');
                link.href = url;
                link.download = 'umre-cekilisi-sonucu.txt';
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(function () { URL.revokeObjectURL(url); }, 60000);
            }

            /* ---------- Olaylar ---------- */

            el('file').addEventListener('change', function () {
                var file = this.files[0];
                el('setup-error').textContent = '';
                el('summary').hidden = true;
                el('start').disabled = true;
                if (!file) return;
                file.text().then(function (text) {
                    var built = buildParticipants(parseTable(text));
                    state = { participants: built.participants, notes: built.notes, source: file.name, results: emptySlots(), absent: [] };
                    showSummary();
                }).catch(function (err) {
                    el('setup-error').textContent = err && err.message ? err.message : 'Dosya okunamadı.';
                });
            });

            el('start').addEventListener('click', function () { save(); openStage(); });
            el('next').addEventListener('click', drawNext);
            el('export').addEventListener('click', exportResults);

            el('fullscreen').addEventListener('click', function () {
                if (document.fullscreenElement) document.exitFullscreen(); else document.documentElement.requestFullscreen().catch(function () {});
            });

            el('reset').addEventListener('click', function () {
                if (!confirm('Çekiliş sonuçları ve yüklenen liste silinecek. Emin misiniz?')) return;
                try { sessionStorage.removeItem(STORE); } catch (e) {}
                location.reload();
            });

            document.addEventListener('keydown', function (e) {
                if (e.code !== 'Space' || stage.hidden || e.target.tagName === 'BUTTON') return;
                e.preventDefault();
                drawNext();
            });

            // Sayfa yenilenirse yarım kalan çekiliş kaldığı yerden sürer (sekme kapanınca silinir).
            try {
                var saved = JSON.parse(sessionStorage.getItem(STORE) || 'null');
                if (saved && saved.participants && saved.participants.length && saved.absent) { state = saved; openStage(); }
            } catch (e) {}
        })();
    </script>
</body>
</html>
