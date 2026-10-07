@php
    $headerMenu = \App\Models\MenuItem::tree('header');
    $footerMenu = \App\Models\MenuItem::tree('footer');
    $defaultMenu = [
        ['label' => 'Ana Sayfa', 'url' => route('home')],
        ['label' => 'Haberler', 'url' => route('posts.index')],
        ['label' => 'Duyurular', 'url' => route('announcements.index')],
        ['label' => 'Etkinlikler', 'url' => route('events.index')],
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
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.bunny.net/css?family=figtree:500,600,700,800&family=noto-sans:400,500,600,700&subset=latin,latin-ext" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    <div id="scroll-progress" class="fixed inset-x-0 top-0 z-[60] h-0.5 origin-left scale-x-0 bg-gradient-to-r from-brand to-amber-400"></div>

    <header id="site-header" class="sticky top-0 z-50 bg-brand-dark/95 text-white backdrop-blur-md transition-shadow">
        <div class="container-site flex items-center justify-between gap-4 py-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $general->site_name }}" class="h-12 w-auto sm:h-14">
            </a>

            <nav class="hidden min-w-0 flex-1 items-center justify-center lg:flex" aria-label="Ana menü">
                @forelse ($headerMenu as $item)
                    <div class="group relative">
                        <a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="nav-link">{{ $item->label }}@if ($item->children->isNotEmpty())<svg class="ml-1 inline h-3 w-3 opacity-60" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 4.5 3 3 3-3"/></svg>@endif</a>
                        @if ($item->children->isNotEmpty())
                            <div class="invisible absolute left-1/2 top-full z-50 w-max min-w-56 max-w-72 -translate-x-1/2 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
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
                        <a href="{{ $item['url'] }}" class="nav-link">{{ $item['label'] }}</a>
                    @endforeach
                @endforelse
            </nav>

            <div class="flex items-center gap-2">
                @auth('member')
                    <a href="{{ route('member.dashboard') }}" class="hidden rounded-full bg-white px-5 py-2 text-sm font-bold text-brand-dark transition hover:bg-amber-300 sm:inline-flex">Üye Paneli</a>
                @else
                    <a href="{{ route('member.login') }}" class="hidden rounded-full border border-white/20 px-4 py-2 text-sm font-semibold transition hover:bg-white/10 md:inline-flex">Üye Girişi</a>
                    <a href="{{ route('application') }}" class="hidden rounded-full bg-white px-5 py-2 text-sm font-bold text-brand-dark transition hover:bg-amber-300 sm:inline-flex">Üye Ol</a>
                @endauth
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
                @forelse ($headerMenu as $item)
                    <a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="rounded-xl px-3 py-3 font-semibold hover:bg-white/10">{{ $item->label }}</a>
                    @foreach ($item->children as $child)
                        <a href="{{ $child->href }}" @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif class="rounded-xl py-2 pl-7 pr-3 text-sm text-white/70 hover:bg-white/10 hover:text-white">{{ $child->label }}</a>
                    @endforeach
                @empty
                    @foreach ($defaultMenu as $item)
                        <a href="{{ $item['url'] }}" class="rounded-xl px-3 py-3 font-semibold hover:bg-white/10">{{ $item['label'] }}</a>
                    @endforeach
                @endforelse
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('member.login') }}" class="rounded-full border border-white/25 py-3 text-center text-sm font-semibold">Üye Girişi</a>
                    <a href="{{ route('application') }}" class="rounded-full bg-white py-3 text-center text-sm font-bold text-brand-dark">Üye Ol</a>
                </div>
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
                <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
                <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-xl">
                        <h2 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Gençliğin yanında yerini al.</h2>
                        <p class="mt-3 text-white/70">Sorularınız ve üyelik için bize ulaşın; sizi aramızda görmekten mutluluk duyarız.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ $phone['tel'] }}" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:bg-amber-300"><i class="fa-solid fa-phone"></i> {{ $phone['display'] }}</a>
                        <a href="{{ route('application') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-6 py-3.5 text-sm font-semibold transition hover:bg-white/10">Online Başvuru →</a>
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
                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube'] as $key => $label)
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
                    <li><a href="{{ route('posts.index') }}" class="footer-link">Haberler</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="footer-link">Duyurular</a></li>
                    <li><a href="{{ route('events.index') }}" class="footer-link">Etkinlikler</a></li>
                    <li><a href="{{ route('galleries.index') }}" class="footer-link">Foto Galeri</a></li>
                    <li><a href="{{ route('reports.index') }}" class="footer-link">Faaliyet Raporları</a></li>
                </ul>
            </div>
            <div>
                <h3 class="footer-title">Bağlantılar</h3>
                <ul class="space-y-2.5 text-sm">
                    @forelse ($footerMenu as $item)
                        <li><a href="{{ $item->href }}" @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif class="footer-link">{{ $item->label }}</a></li>
                    @empty
                        <li><a href="{{ route('application') }}" class="footer-link">Üyelik Başvurusu</a></li>
                        <li><a href="{{ route('member.login') }}" class="footer-link">{{ $onlinePayment ? 'Üye Girişi / Aidat Ödeme' : 'Üye Girişi' }}</a></li>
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
        <div class="border-t border-white/10 py-5 text-center text-xs text-slate-500">
            © {{ date('Y') }} {{ $general->site_name }}. Tüm hakları saklıdır.
        </div>
    </footer>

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
