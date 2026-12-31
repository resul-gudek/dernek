@php
    $headerMenu = \App\Models\MenuItem::tree('header');
    $footerMenu = \App\Models\MenuItem::tree('footer');
    $footerQuickMenu = \App\Models\MenuItem::tree('footer_quick');
    $announcementUrl = trim((string) $general->announcement_url);
    if ($announcementUrl !== '' && ! \Illuminate\Support\Str::startsWith($announcementUrl, ['#', 'mailto:', 'tel:', '//']) && ! \Illuminate\Support\Str::isUrl($announcementUrl)) {
        $announcementUrl = url($announcementUrl);
    }
    $defaultMenu = [
        ['label' => 'Ana Sayfa', 'url' => route('home')],
        ['label' => 'Haber ve Etkinlikler', 'url' => route('feed')],
        ['label' => 'Galeri', 'url' => route('galleries.index')],
        ['label' => 'Faaliyet Raporları', 'url' => route('reports.index')],
        ['label' => 'İletişim', 'url' => route('contact')],
    ];
    $pageTitle = isset($title) && $title ? $title.' | '.$general->site_name : $general->site_name;
@endphp
<!DOCTYPE html>
<html lang="tr" style="--brand: {{ $general->primary_color }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description ?? $general->site_description }}">
    <meta name="theme-color" content="{{ $general->primary_color }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description ?? $general->site_description }}">
    @isset($image)<meta property="og:image" content="{{ $image }}">@endisset
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.bunny.net/css?family=figtree:500,600,700,800&family=noto-sans:400,500,600,700&subset=latin,latin-ext&display=swap" rel="stylesheet">
    {{-- İskelet durumu: görsel/iframe yüklenince sarmalayıcıya .is-loaded ekler (load olayı yakalama aşamasında dinlenir). --}}
    <script>
        document.documentElement.classList.add('js');
        ['load', 'error'].forEach(function (type) {
            document.addEventListener(type, function (e) {
                var el = e.target;
                if (!el || (el.tagName !== 'IMG' && el.tagName !== 'IFRAME')) return;
                if (el.tagName === 'IMG' && !el.getAttribute('src')) return;
                el.classList.add('is-loaded');
                var wrap = el.closest('.skel');
                if (wrap) wrap.classList.add('is-loaded');
            }, true);
        });
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    <div id="scroll-progress" class="fixed inset-x-0 top-0 z-[60] h-0.5 origin-left scale-x-0 bg-gradient-to-r from-brand to-accent"></div>

    {{-- Duyuru şeridi (Ayarlar > Genel) --}}
    @if ($general->announcement_enabled && filled($general->announcement_text))
        <div class="bg-accent text-brand-dark">
            <div class="container-site flex items-center justify-center gap-2 py-2 text-sm font-semibold">
                <i class="fa-solid fa-bullhorn shrink-0 text-xs"></i>
                @if ($announcementUrl !== '')
                    <a href="{{ $announcementUrl }}" class="group inline-flex min-w-0 items-center gap-1.5 hover:underline">
                        <span class="truncate">{{ $general->announcement_text }}</span>
                        <span class="shrink-0 transition group-hover:translate-x-1">→</span>
                    </a>
                @else
                    <span class="truncate">{{ $general->announcement_text }}</span>
                @endif
            </div>
        </div>
    @endif

    <header id="site-header" class="sticky top-0 z-50 bg-brand-dark/95 text-white backdrop-blur-md transition-shadow">
        <div class="container-site relative flex items-center gap-4 py-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $general->site_name }}" class="h-12 w-auto sm:h-14">
            </a>

            <nav class="hidden min-w-0 items-stretch self-stretch lg:ml-8 lg:flex" aria-label="Ana menü">
                @forelse ($headerMenu as $item)
                    @php
                        $hasChildren = $item->children->isNotEmpty();
                        $isMega = $item->children->count() > \App\Models\MenuItem::MEGA_THRESHOLD;
                    @endphp
                    <div class="group flex items-center {{ $isMega ? '' : 'relative' }}">
                        <a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif @if ($hasChildren) aria-haspopup="true" @endif class="nav-link">{{ $item->label }}@if ($hasChildren)<svg class="ml-1 inline h-3 w-3 opacity-60 transition-transform duration-300 group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 4.5 3 3 3-3"/></svg>@endif</a>
                        @if ($isMega)
                            {{-- Geniş (mega) panel: başlık çubuğunun tüm genişliğine yayılır --}}
                            <div class="mega-panel invisible absolute inset-x-4 top-full z-50 -mt-3 pt-3 opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <div class="grid grid-cols-[17rem_1fr] overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xl shadow-slate-900/20">
                                    <div class="relative isolate flex flex-col overflow-hidden bg-brand-dark p-7 text-white">
                                        <div class="pointer-events-none absolute -right-16 -top-16 -z-10 h-48 w-48 rounded-full bg-brand/60 blur-3xl"></div>
                                        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
                                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-accent">{{ $general->site_name }}</span>
                                        <p class="mt-3 font-display text-2xl font-extrabold leading-tight">{{ $item->label }}</p>
                                        <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $item->description ?: $general->site_description }}</p>
                                        <a href="{{ route('volunteer') }}" class="group/cta mt-auto inline-flex items-center gap-2 self-start pt-6 text-sm font-bold text-accent hover:underline">Gönüllü Ol <span class="transition group-hover/cta:translate-x-1">→</span></a>
                                    </div>
                                    <div class="grid content-start gap-1 p-4 {{ $item->children->count() > 8 ? 'grid-cols-3' : 'grid-cols-2' }}">
                                        @foreach ($item->children as $child)
                                            <a href="{{ $child->href }}" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif
                                               class="group/item flex items-start gap-3 rounded-2xl px-4 py-3 transition hover:bg-brand/10">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand/30 transition group-hover/item:scale-150 group-hover/item:bg-brand"></span>
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-bold text-slate-900 transition group-hover/item:text-brand">{{ $child->label }}</span>
                                                    @if ($child->description)<span class="mt-0.5 block text-xs leading-snug text-slate-500">{{ $child->description }}</span>@endif
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @elseif ($hasChildren)
                            <div class="invisible absolute left-1/2 top-full z-50 -mt-1 w-max min-w-56 max-w-72 -translate-x-1/2 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <div class="rounded-2xl border border-slate-100 bg-white p-2 shadow-xl shadow-slate-900/10">
                                    @foreach ($item->children as $child)
                                        <a href="{{ $child->href }}" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif
                                           class="block rounded-xl px-4 py-2 text-sm text-slate-700 transition hover:bg-brand/10 hover:text-brand">{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    @foreach ($defaultMenu as $item)
                        <a href="{{ $item['url'] }}" class="nav-link self-center">{{ $item['label'] }}</a>
                    @endforeach
                @endforelse
            </nav>

            <div class="ml-auto flex items-center gap-2 lg:ml-2">
                <a href="{{ route('search') }}" aria-label="Sitede ara" class="hidden h-11 w-11 items-center justify-center rounded-full border border-white/20 text-sm transition hover:bg-white/10 lg:flex"><i class="fa-solid fa-magnifying-glass"></i></a>
                @auth('member')
                    <a href="{{ route('member.dashboard') }}" class="hidden rounded-full border border-white/25 px-5 py-2 text-sm font-bold text-white transition hover:bg-white/10 sm:inline-flex">Üye Paneli</a>
                @endauth
                <a href="{{ route('volunteer') }}" class="hidden rounded-full bg-white px-5 py-2 text-sm font-bold text-brand-dark transition hover:bg-accent sm:inline-flex">Gönüllü Ol</a>
                <button type="button" id="menu-toggle" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 lg:hidden" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="relative block h-3.5 w-5">
                        <span class="menu-bar absolute left-0 top-0 h-0.5 w-full rounded bg-white transition"></span>
                        <span class="menu-bar absolute left-0 top-[6px] h-0.5 w-full rounded bg-white transition"></span>
                        <span class="menu-bar absolute left-0 top-[12px] h-0.5 w-full rounded bg-white transition"></span>
                    </span>
                </button>
            </div>
        </div>

        <nav id="mobile-menu" class="mobile-menu border-t border-white/10 lg:hidden" aria-label="Mobil menü">
            <div class="container-site flex flex-col gap-1 py-4">
                <form action="{{ route('search') }}" role="search" class="relative mb-2">
                    <input type="search" name="q" minlength="3" required placeholder="Sitede ara" aria-label="Sitede ara"
                           class="w-full rounded-full border border-white/20 bg-white/10 py-3 pl-5 pr-12 text-sm text-white placeholder:text-white/50 focus:border-white/50 focus:outline-none">
                    <button aria-label="Ara" class="absolute right-1.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full text-white/80 hover:bg-white/10"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                @forelse ($headerMenu as $item)
                    @if ($item->children->isEmpty())
                        <a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="rounded-xl px-3 py-3 font-semibold hover:bg-white/10">{{ $item->label }}</a>
                    @else
                        {{-- Alt öğeler akordeon içinde; başlığa dokununca açılır --}}
                        <details class="mobile-sub group/sub">
                            <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-3 font-semibold hover:bg-white/10 [&::-webkit-details-marker]:hidden">
                                {{ $item->label }}
                                <svg class="h-4 w-4 opacity-70 transition-transform duration-300 group-open/sub:rotate-180" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 4.5 3 3 3-3"/></svg>
                            </summary>
                            <div class="mb-2 ml-3 flex flex-col border-l border-white/15 pl-2">
                                @if (! in_array(trim((string) $item->url), ['', '#'], true))
                                    <a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="rounded-xl px-3 py-2 text-sm font-semibold text-white/90 hover:bg-white/10">{{ $item->label }} · Tümü</a>
                                @endif
                                @foreach ($item->children as $child)
                                    <a href="{{ $child->href }}" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif class="rounded-xl px-3 py-2 text-sm text-white/70 hover:bg-white/10 hover:text-white">{{ $child->label }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                @empty
                    @foreach ($defaultMenu as $item)
                        <a href="{{ $item['url'] }}" class="rounded-xl px-3 py-3 font-semibold hover:bg-white/10">{{ $item['label'] }}</a>
                    @endforeach
                @endforelse
                <a href="{{ route('volunteer') }}" class="mt-3 rounded-full bg-white py-3 text-center text-sm font-bold text-brand-dark">Gönüllü Ol</a>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="container-site pt-6">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">{{ session('success') }}</div>
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Çağrı bandı --}}
    <section class="mt-20">
        <div class="container-site">
            <div data-reveal class="relative isolate overflow-hidden rounded-[2rem] bg-brand-dark px-6 py-12 text-white sm:px-12 sm:py-14">
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand/50 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-accent/20 blur-3xl"></div>
                <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
                <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-xl">
                        <h2 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Gençliğin yanında yerini al.</h2>
                        <p class="mt-3 text-white/70">Gönüllümüz olun, faaliyetlerimize katılın. Sorularınız için bize her zaman ulaşabilirsiniz.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('volunteer') }}" class="group inline-flex items-center gap-2 rounded-full bg-accent px-7 py-3.5 text-sm font-bold text-brand-dark shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:shadow-xl">Gönüllü Ol <span class="transition group-hover:translate-x-1">→</span></a>
                        <a href="{{ $phone['tel'] }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-6 py-3.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-white/10"><i class="fa-solid fa-phone"></i> {{ $phone['display'] }}</a>
                        <a href="{{ $phone['whatsapp'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-6 py-3.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-white/10"><i class="fa-brands fa-whatsapp text-base"></i> WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="mt-20 bg-brand-dark text-slate-300">
        <div class="container-site grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
            <div>
                <img src="{{ asset('images/logo.png') }}" alt="{{ $general->site_name }}" class="mb-4 h-20 w-auto">
                <p class="max-w-xs text-sm leading-relaxed text-slate-400">{{ $general->site_description }}</p>
                <div class="mt-5 flex gap-2">
                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube', 'nsosyal' => 'NSosyal'] as $key => $label)
                        @if ($contact->$key)
                            <a href="{{ $contact->$key }}" target="_blank" rel="noopener" aria-label="{{ $label }}"
                               class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:-translate-y-0.5 hover:bg-brand"><x-social-icon :name="$key" /></a>
                        @endif
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="footer-title">Hızlı Erişim</h3>
                <ul class="space-y-2.5 text-sm">
                    @forelse ($footerQuickMenu as $item)
                        <li><a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="footer-link">{{ $item->label }}</a></li>
                    @empty
                        <li><a href="{{ route('feed') }}" class="footer-link">Haber ve Etkinlikler</a></li>
                        <li><a href="{{ route('events.index') }}" class="footer-link">Etkinlikler</a></li>
                        <li><a href="{{ route('galleries.index') }}" class="footer-link">Galeri</a></li>
                        <li><a href="{{ route('reports.index') }}" class="footer-link">Faaliyet Raporları</a></li>
                        <li><a href="{{ route('volunteer') }}" class="footer-link">Gönüllü Ol</a></li>
                        <li><a href="{{ route('contact') }}" class="footer-link">İletişim</a></li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h3 class="footer-title">Bağlantılar</h3>
                <ul class="space-y-2.5 text-sm">
                    @forelse ($footerMenu as $item)
                        <li><a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="footer-link">{{ $item->label }}</a></li>
                    @empty
                        <li><a href="{{ route('kvkk') }}" class="footer-link">KVKK Aydınlatma Metni</a></li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h3 class="footer-title">İletişim</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ $phone['tel'] }}" class="footer-link text-base font-semibold text-white">{{ $phone['display'] }}</a></li>
                    <li><a href="{{ $phone['whatsapp'] }}" target="_blank" rel="noopener" class="footer-link">WhatsApp ile yazın</a></li>
                    @if ($contact->email)<li><a href="mailto:{{ $contact->email }}" class="footer-link">{{ $contact->email }}</a></li>@endif
                    @if ($contact->address)<li class="text-slate-400">{{ $contact->address }}</li>@endif
                </ul>
            </div>
        </div>
        {{-- Büyük tipografi: dernek adı --}}
        <div class="container-site pointer-events-none select-none overflow-hidden pb-6" aria-hidden="true">
            <p class="font-display text-balance text-center text-[clamp(1.75rem,5.5vw,4rem)] font-extrabold leading-[1.05] tracking-tight text-white/[0.07]">{{ $general->site_name }}</p>
        </div>
        <div class="border-t border-white/10">
            <div class="container-site flex flex-col items-center justify-between gap-2 py-5 text-xs text-slate-500 sm:flex-row">
                <span>© {{ date('Y') }} {{ $general->site_name }}. Tüm hakları saklıdır.</span>
                <a href="{{ route('kvkk') }}" class="transition hover:text-white">KVKK Aydınlatma Metni</a>
            </div>
        </div>
    </footer>

    {{-- Siteye ilk girişte açılan duyuru penceresi (süresi dolunca kendiliğinden kalkar) --}}
    <x-notice-popup />

    {{-- Yüzen eylem düğmeleri --}}
    <div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
        <button type="button" id="to-top" aria-label="Yukarı çık" class="pointer-events-none flex h-11 w-11 translate-y-3 items-center justify-center rounded-full bg-white text-brand-dark opacity-0 shadow-lg ring-1 ring-slate-200 transition hover:bg-slate-100">↑</button>
        <a href="{{ $phone['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"
           class="wa-fab relative isolate flex h-14 w-14 items-center justify-center rounded-full bg-[#25d366] text-white shadow-xl shadow-emerald-900/25 transition hover:scale-110">
            <i class="fa-brands fa-whatsapp text-[2rem] leading-none"></i>
        </a>
        <a href="{{ $phone['tel'] }}" aria-label="Hemen ara" class="flex h-14 w-14 items-center justify-center rounded-full bg-brand text-white shadow-xl shadow-brand/30 transition hover:scale-110 sm:hidden">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
        </a>
    </div>
</body>
</html>
