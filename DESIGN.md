# Tasarım Kuralları

Bu dosya, ziyaretçilerin gördüğü sitenin (`resources/views/site`, `resources/views/components`) görsel kurallarını anlatır. Yeni bir sayfa ya da bölüm eklerken buradaki renkleri, sınıfları ve kalıpları kullanın; yeni bir stil icat etmeden önce aynı işi gören kalıbın burada olup olmadığına bakın.

Yönetim paneli (Filament) kendi temasını kullanır ve bu dosyanın kapsamı dışındadır.

Kaynak dosyalar:

- Renk, yazı tipi ve ortak sınıflar: `resources/css/app.css`
- Sayfa iskeleti (menü, çağrı bandı, footer): `resources/views/components/layouts/site.blade.php`
- Etkileşimler (kaydırınca belirme, mobil menü, ışık efekti): `resources/js/app.js`

## Karakter

Sıcak, güven veren ve genç bir dernek sitesi. Koyu marka rengi zeminler ciddiyeti, amber vurgu ve yuvarlak köşeler sıcaklığı taşır. Hareket vardır ama süs olarak değil, yönlendirmek için kullanılır.

## Renk

Marka rengi kodda sabit değildir: panelden (**Ayarlar > Genel > Ana renk**) gelir ve `<html>` üzerinde `--brand` olarak tanımlanır. Bu yüzden görünümlerde marka rengi için **hex yazmayın**, aşağıdaki sınıfları kullanın.

| Rol | Sınıf | Değer | Nerede |
|---|---|---|---|
| Marka | `bg-brand`, `text-brand` | `--brand` (şu an `#0069b3`) | Bağlantılar, etiketler, ikon zeminleri, birincil buton |
| Koyu marka | `bg-brand-dark`, `text-brand-dark` | Marka renginin %30'u + siyah | Menü çubuğu, sayfa başlığı, çağrı bandı, footer, bölüm başlıkları |
| Vurgu | `bg-accent`, `text-accent` | `#f5b942` | Koyu zemindeki ana buton, duyuru şeridi, küçük üst başlıklar |
| Sayfa zemini | `bg-slate-50` | | `<body>` |
| Kart zemini | `bg-white` + `border-slate-200` | | Tüm kartlar |
| Başlık metni | `text-slate-900` | | Kart ve bölüm başlıkları |
| Gövde metni | `text-slate-600` / `text-slate-800` | | Paragraflar |
| İkincil metin | `text-slate-500` | | Tarih, açıklama, not |
| Koyu zeminde metin | `text-white`, `text-white/70` | | Ana metin beyaz, açıklama %70 |

Kurallar:

- **Soluk marka tonu** gerektiğinde opaklık kullanın: `bg-brand/10` (ikon ve etiket zemini), `hover:bg-brand/10`, `border-brand/40`.
- **Vurgu rengi koyu zeminin rengidir.** Açık zeminde buton rengi olarak `accent` kullanmayın; orada `brand` kullanılır.
- **Durum renkleri:** başarı `emerald`, hata `red` (`border-red-400`, `text-red-600`).
- Sosyal medya butonları kendi marka renklerini taşır (WhatsApp `#25d366` vb.); bunlar istisnadır.

## Yazı

| Rol | Yazı tipi | Not |
|---|---|---|
| Başlıklar (`h1`–`h4`) | Figtree | Otomatik uygulanır; başlık olmayan öğede `font-display` |
| Gövde | Noto Sans | Varsayılan |

Ölçek:

| Kullanım | Sınıflar |
|---|---|
| Sayfa başlığı (`h1`) | `text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight` |
| Bölüm başlığı | `.h-section` (`text-3xl sm:text-4xl font-extrabold`) |
| Liste bölümü başlığı | `border-l-4 border-brand pl-3 text-2xl font-extrabold text-brand-dark` |
| Kart başlığı | `text-lg font-bold text-slate-900` |
| Gövde | `text-base`, kart içinde `text-sm leading-relaxed` |
| Küçük üst başlık | `.eyebrow` (büyük harf, geniş harf aralığı, önünde kısa çizgi) |

Başlıklar hep `font-extrabold` ve `tracking-tight`; gövdede kalın yazı yalnızca vurgu içindir.

## Yerleşim ve boşluk

- **Genişlik:** her bölüm `.container-site` içindedir (en fazla `max-w-6xl`, yanlarda `px-4`).
- **Bölüm arası:** ana sayfada bölümler arasında `mt-24`; iç sayfalarda içerik `py-10`.
- **Izgara boşluğu:** kartlar arası `gap-4`–`gap-6`, geniş iki sütunlu düzenlerde `gap-8`–`gap-10`.
- **Kırılım:** mobil öncelikli. Kartlar `sm:grid-cols-2`, geniş ekranda `lg:grid-cols-3` ya da `4`. Masaüstü menü `lg` ve üzerinde görünür.

## Köşe ve gölge

| Öğe | Köşe |
|---|---|
| Buton, etiket, rozet | `rounded-full` |
| Form alanı | `rounded-xl` (`.input`) |
| Kart | `rounded-3xl` (küçük kartlarda `rounded-2xl`) |
| Büyük blok (çağrı bandı, form bloğu) | `rounded-[2rem]` |
| İkon zemini | `rounded-2xl` |

Kartlar durağan halde gölgesizdir, yalnızca ince kenarlık taşır. Gölge, üzerine gelince ortaya çıkar: `hover:shadow-xl hover:shadow-slate-900/5`.

## Bileşenler

### Butonlar

- **Birincil (açık zemin):** `.btn` — marka rengi, tam yuvarlak.
- **İkincil (açık zemin):** `.btn-outline` ya da `.pill border border-slate-300 bg-white text-brand-dark`.
- **Ana çağrı (koyu zemin):** `rounded-full bg-accent text-brand-dark font-bold` ve sonunda üzerine gelince kayan `→`.
- **İkincil (koyu zemin):** `rounded-full border border-white/25 text-white hover:bg-white/10`.

Bir bölümde yalnızca **bir** ana çağrı butonu olur; diğerleri ikincil stildedir.

### Kartlar

Ortak kalıp: `rounded-3xl border border-slate-200 bg-white` + üzerine gelince `-translate-y-1` ve gölge. Hazır bileşenler:

- `<x-post-card>` — haber/duyuru kartı (kapak 16:10, üstte etiket rozeti).
- `<x-event-card>` — etkinlik kartı.
- `.card` — form ve içerik kutuları için sade kart.
- `.spot` — fareyi izleyen hafif ışık efekti; öne çıkan kartlara eklenir.

### Koyu bloklar

Sayfa başlığı, çağrı bandı, mega menünün sol sütunu ve gönüllü formunun sol paneli aynı dokuyu paylaşır:

1. `bg-brand-dark text-white` zemin,
2. üstünde %7 opaklıkta nokta deseni (`radial-gradient`, 22px),
3. köşelerde bulanık renk hâleleri (`bg-brand/50 blur-3xl`, isteğe bağlı `bg-amber-400/20`).

Yeni bir koyu blok yaparken bu üçlüyü kopyalayın; düz koyu zemin bırakmayın.

### Sekme ve filtre düğmeleri

`<x-chip :href="…" :active="…">` kullanın (`size="sm"` küçük sürüm). İçerik sekmeleri, etkinlik filtresi ve konu etiketleri bu bileşeni paylaşır; elle `rounded-full` bağlantı yazmayın.

### Sayfa başlığı

İç sayfalar `<x-page-header title="…" subtitle="…" :breadcrumbs="[…]" />` ile başlar. Kendi başlık bölümünüzü yazmayın.

### Formlar

- Alanlar `.input`, etiketler `.label`; zorunlu alanın etiketinde `*`.
- Hata: alana `border-red-400`, altına `text-xs text-red-600` mesaj.
- Kişisel veri toplayan her formda KVKK onay kutusu ve aydınlatma metni bağlantısı bulunur.
- Her formda gizli `website` alanı (bot tuzağı) vardır.
- Gönder butonu `.btn`; gönderim sırasında `is-busy` sınıfı otomatik eklenir.

### Menü

- Alt öğesi 5'ten fazla olan başlık geniş (mega) panel olarak açılır, diğerleri küçük açılır menü olur (`MenuItem::MEGA_THRESHOLD`).
- Mobilde alt öğeler akordeon içindedir.
- Menü öğeleri ve açıklamaları panelden yönetilir; görünüme sabit bağlantı eklemeyin.

### İkonlar

- **Arayüz ikonları:** Font Awesome 6 (`fa-solid`, `fa-regular`, `fa-brands`).
- **Öne çıkan ikonlar:** `public/images/3d/` altındaki 3B görseller (3dicons.co, CC0). `icon-3d` sınıfıyla kullanılır, `alt=""` verilir. Yalnızca ana sayfadaki tanıtım kartlarında kullanılır; her yere yayılmamalıdır.

## Hareket

| Efekt | Nasıl |
|---|---|
| Kaydırınca belirme | Öğeye `data-reveal`; sıralı gecikme için `style="--d:90ms"` |
| Kart üzerine gelme | `transition duration-300 hover:-translate-y-1` |
| Ok kayması | `group` içinde `group-hover:translate-x-1` |
| Görsel yüklenirken | Sarmalayıcıya `.skel` (parlayan yer tutucu) |

Kurallar:

- Süreler 300 ms civarındadır; yumuşatma eğrisi `cubic-bezier(0.22, 1, 0.36, 1)`.
- **Her yeni animasyon `prefers-reduced-motion` altında kapatılmalıdır.** `app.css` içindeki mevcut bloklar örnektir.
- Sürekli dönen animasyon yalnızca dekor öğelerinde (hâleler, hero ikonları) bulunur; içerikte kullanılmaz.

## Görseller

- Kapak görselleri `aspect-[16/10]`, galeri kareleri `aspect-square`, hepsi `object-cover`.
- Her görselde `loading="lazy" decoding="async"`; yalnızca ilk slayt `fetchpriority="high"` alır.
- Görsel yoksa marka renginde geçişli bir zemin ve ikon gösterilir; boş gri kutu bırakılmaz.

## Erişilebilirlik

- Dokunma hedefleri en az 44px (`h-11 w-11`).
- İkon-only butonlarda `aria-label`; dekor öğelerinde `aria-hidden="true"` ve `pointer-events-none`.
- Açılır menüler klavyeyle de açılır (`group-focus-within`).
- Koyu zeminde gövde metni için `text-white/70` altına inmeyin.

## Bilinen istisnalar

- **Hero slider'daki süzülen ikonlar sabit renklidir** (sarı ve mercan tonları). Zemin ana renkten türetilir, ama bu dekor ikonları ana rengi izlemez.
- **3B ikonların paleti kırmızı-turuncudur** ve marka rengiyle aynı aileden değildir; bilinçli bir sıcak vurgu olarak kullanılır.
