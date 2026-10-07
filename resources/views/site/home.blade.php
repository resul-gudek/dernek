<x-layouts.site>
    {{-- Slider --}}
    @if ($sliders->isNotEmpty())
        <x-hero-slider :slides="$sliders" />
    @else
        <section class="relative isolate overflow-hidden bg-brand-dark text-white">
            <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
            <div class="hero-glow pointer-events-none absolute -left-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-brand/40 blur-3xl"></div>
            <div class="hero-glow pointer-events-none absolute -bottom-48 right-0 h-[28rem] w-[28rem] rounded-full bg-brand/25 blur-3xl [animation-delay:-6s]"></div>
            <div class="container-site relative py-24 md:py-32">
                <h1 class="text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">{{ $general->site_name }}</h1>
                <p class="mt-5 max-w-2xl text-lg text-white/80">{{ $general->site_description }}</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('application') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-semibold shadow-lg shadow-brand/30 transition hover:-translate-y-0.5">Aramıza Katıl →</a>
                    @if ($onlinePayment)
                        <a href="{{ route('member.login') }}" class="inline-flex items-center rounded-full border border-white/25 bg-white/5 px-6 py-3 text-sm font-semibold backdrop-blur transition hover:bg-white/15">Aidat Öde</a>
                    @endif
                </div>
            </div>
        </section>
    @endif


    {{-- Kayan anahtar kelime bandı --}}
    <div class="overflow-hidden border-y border-slate-200 bg-white py-4" aria-hidden="true">
        <div class="marquee font-display text-sm font-bold uppercase tracking-[0.25em] text-slate-400">
            @for ($r = 0; $r < 2; $r++)
                @foreach (['Eğitim', 'Kaşif Grupları', 'İzcilik', 'Spor', 'Siyer-i Nebi', 'Sosyal Sorumluluk', 'Gençlik', 'Kültür', 'Dayanışma', 'Üniversite'] as $word)
                    <span class="flex items-center">{{ $word }}<span class="mx-8 h-1.5 w-1.5 rounded-full bg-brand"></span></span>
                @endforeach
            @endfor
        </div>
    </div>

    {{-- Hızlı erişim --}}
    <section class="container-site relative z-10 mt-10 grid gap-4 sm:grid-cols-3">
        @php
            $quick = [
                ['route' => route('application'), 'icon' => 'fa-solid fa-handshake', 'title' => 'Üyelik Başvurusu', 'text' => 'Online başvurun, aramıza katılın.'],
                $onlinePayment
                    ? ['route' => route('member.login'), 'icon' => 'fa-solid fa-credit-card', 'title' => 'Online Aidat Ödeme', 'text' => 'Üye panelinden aidatlarınızı güvenle ödeyin.']
                    : ['route' => route('events.index'), 'icon' => 'fa-solid fa-calendar-days', 'title' => 'Etkinlikler', 'text' => 'Yaklaşan etkinliklerimizi kaçırmayın.'],
                ['route' => $phone['tel'], 'icon' => 'fa-solid fa-phone', 'title' => 'Hemen Arayın', 'text' => $phone['display']],
            ];
        @endphp
        @foreach ($quick as $i => $q)
            <a href="{{ $q['route'] }}" data-reveal style="--d:{{ $i * 90 }}ms" class="spot group flex items-center gap-4 rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand group-hover:text-white transition group-hover:scale-110 group-hover:bg-brand group-hover:shadow-lg"><i class="{{ $q['icon'] }}"></i></span>
                <span>
                    <span class="block font-bold text-slate-900">{{ $q['title'] }}</span>
                    <span class="block text-sm text-slate-500">{{ $q['text'] }}</span>
                </span>
                <span class="ml-auto text-xl text-slate-300 transition group-hover:translate-x-1 group-hover:text-brand">→</span>
            </a>
        @endforeach
    </section>

    {{-- Hakkımızda --}}
    <section class="container-site mt-24 max-w-3xl text-center">
        <div data-reveal>
            <span class="eyebrow">Biz Kimiz</span>
            <h2 class="h-section">Gelenekten geleceğe uzanan bir köprü.</h2>
            <p class="mt-5 leading-relaxed text-slate-600">Anadolu Gençlik Derneği; kendi zamanının tanıklığını yaparak kadim olan iyinin gelenekten geleceğe taşınmasında köprü görevi üstlenmiş bir yapılanmadır. Çorlu İlçe Temsilciliği olarak ortaokul, lise ve üniversite öğrencisi gençlerimizle birlikte öğreniyor, üretiyor ve paylaşıyoruz.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('page', 'hakkimizda') }}" class="pill bg-brand-dark text-white hover:-translate-y-0.5 hover:bg-brand">Hakkımızda →</a>
                <a href="{{ route('contact') }}" class="pill border border-slate-300 bg-white text-slate-700 hover:border-brand hover:text-brand">Bize Ulaşın</a>
            </div>
        </div>
    </section>

    {{-- Kademeler: etkileşimli sekmeler --}}
    <section class="mt-24 bg-brand-dark py-20 text-white" data-tabs>
        <div class="container-site">
            <div data-reveal class="max-w-2xl">
                <span class="eyebrow !text-accent before:!bg-accent">Kademelerimiz</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Her yaşa uygun bir yol arkadaşlığı.</h2>
            </div>

            @php
                $levels = [
                    ['Kaşif Grupları', 'fa-solid fa-compass', 'Ortaokullar Komisyonu', '"Hem eğleniyoruz, hem keşfediyoruz." Dünya bir alemdir; onu keşfedecek olan da bir Âdem’dir. Kaşif gruplarında oyun, harita, doğa ve teknolojiyle merakı beslerken değerlerimizi birlikte yaşıyoruz.', ['Eğlenerek öğrenme ve keşif', 'Doğa, harita ve teknoloji', 'Baba-oğul buluşmaları', 'Siyer-i Nebi yarışmaları'], 'https://www.instagram.com/kasifgruplari/', '@kasifgruplari'],
                    ['Lise ve Karavan', 'fa-solid fa-user-group', 'Liseler Komisyonu', '#VarOlsunLiseler #BizSevdalıyız #FetihNesli — Liselilerin kendini keşfettiği, sorumluluk aldığı ve hedeflerine birlikte yürüdüğü bir ortam: sabah namazı buluşmaları, karavan grupları, kamplar ve turnuvalar.', ['Lise grupları', 'Karavan grupları', 'Sabah namazı buluşmaları', 'İzcilik ve spor'], 'https://www.instagram.com/agdcorluliseler/', '@agdcorluliseler'],
                    ['Üniversite', 'fa-solid fa-graduation-cap', 'Üniversite Komisyonu', 'Üniversite yıllarında akademik, sosyal ve manevi gelişime destek; AGD Akademi, atölyeler ve sosyal sorumluluk projeleri.', ['AGD Akademi', 'Dijital sinema atölyesi', 'Sosyal sorumluluk'], null, null],
                    ['Hanım Üyeler', 'fa-solid fa-heart', 'Hanım Üyeler Komisyonu', 'Hanım üyelerimizin sohbet, eğitim ve dayanışma faaliyetleriyle bir araya geldiği, ailelere dokunan çalışmalar.', ['Sohbet ve eğitim', 'Dayanışma', 'Aile buluşmaları'], null, null],
                ];
            @endphp

            <div data-reveal class="mt-10 flex flex-wrap gap-2" role="tablist" aria-label="Kademeler">
                @foreach ($levels as $i => $level)
                    <button type="button" role="tab" class="tab-btn rounded-full border border-white/20 px-6 py-3 text-sm font-bold text-white/80 transition hover:border-white/50 hover:text-white" aria-selected="false">
                        <i class="{{ $level[1] }} mr-1"></i> {{ $level[0] }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8">
                @foreach ($levels as $level)
                    <div class="tab-panel gap-8 rounded-[2rem] border border-white/10 bg-white/5 p-8 backdrop-blur sm:p-10 lg:grid-cols-[1.3fr_1fr]" role="tabpanel">
                        <div>
                            <div class="text-sm font-semibold uppercase tracking-widest text-accent">{{ $level[2] }}</div>
                            <h3 class="mt-2 text-3xl font-extrabold">{{ $level[0] }}</h3>
                            <p class="mt-4 max-w-xl leading-relaxed text-white/70">{{ $level[3] }}</p>
                            <a href="{{ route('application') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:bg-accent">Başvur →</a>
                            @if ($level[5])<a href="{{ $level[5] }}" target="_blank" rel="noopener" class="ml-2 mt-8 inline-flex items-center gap-2 rounded-full border border-white/30 px-6 py-3 text-sm font-semibold transition hover:bg-white/10"><x-social-icon name="instagram" />{{ $level[6] }}</a>@endif
                        </div>
                        <ul class="mt-6 space-y-3 lg:mt-0">
                            @foreach ($level[4] as $item)
                                <li class="flex items-center gap-3 rounded-2xl bg-white/10 px-5 py-4 font-semibold"><span class="flex h-7 w-7 items-center justify-center rounded-full bg-accent text-xs text-brand-dark"><i class="fa-solid fa-check"></i></span>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Neler Yapıyoruz? --}}
    <section class="container-site mt-24">
        <div data-reveal class="mx-auto max-w-2xl text-center">
            <span class="eyebrow">Faaliyetlerimiz</span>
            <h2 class="h-section">Neler Yapıyoruz?</h2>
            <p class="mt-3 text-slate-600">{{ $general->site_description }}</p>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['fa-solid fa-graduation-cap', 'Eğitim Faaliyetleri', 'Seminer, kurs ve atölyelerle bilgi ve becerileri paylaşıyoruz.'],
                ['fa-solid fa-compass', 'İzcilik ve Spor', 'Doğa, kamp ve turnuvalarla sağlıklı, disiplinli bir gençlik.'],
                ['fa-solid fa-seedling', 'Sosyal Sorumluluk', 'Topluma dokunan yardım ve dayanışma projeleri yürütüyoruz.'],
                ['fa-solid fa-microphone-lines', 'Etkinlik ve Organizasyon', 'Sohbet, konferans ve kültür etkinlikleri düzenliyoruz.'],
            ] as $i => [$icon, $title, $text])
                <div data-reveal style="--d:{{ $i * 90 }}ms" class="spot group rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand transition duration-300 group-hover:-rotate-6 group-hover:scale-110"><i class="{{ $icon }}"></i></div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Haberler --}}
    <section class="mt-24" data-news>
        <div class="container-site">
            <div data-reveal class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="eyebrow">Gündem</span>
                    <h2 class="h-section">Bizden Haberler</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-news-prev aria-label="Önceki" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-300 bg-white transition hover:bg-brand-dark hover:text-white">←</button>
                    <button type="button" data-news-next aria-label="Sonraki" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-300 bg-white transition hover:bg-brand-dark hover:text-white">→</button>
                    <a href="{{ route('posts.index') }}" class="pill ml-2 bg-brand text-white hover:opacity-90">Tüm Haberler</a>
                </div>
            </div>

            @if ($posts->isEmpty())
                <p class="text-slate-500">Henüz haber eklenmedi.</p>
            @else
                <div data-news-track data-reveal style="--d:120ms" class="-mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach ($posts as $post)
                        <a href="{{ route('posts.show', $post) }}" class="group relative aspect-[4/5] w-72 shrink-0 snap-start overflow-hidden rounded-3xl bg-slate-800 sm:w-80">
                            @if ($cover = $post->getFirstMediaUrl('cover'))
                                <img src="{{ $cover }}" alt="{{ $post->title }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-brand to-brand-dark text-5xl"><i class="fa-regular fa-newspaper"></i></div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                                <div class="mb-3 flex items-center gap-2 text-xs text-white/70">
                                    @foreach ($post->tags->take(1) as $tag)<span class="rounded-full bg-accent px-3 py-1 font-bold text-brand-dark">{{ $tag->name }}</span>@endforeach
                                    <span>{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3 class="line-clamp-3 text-lg font-bold leading-snug">{{ $post->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-news]').forEach(function (root) {
            var track = root.querySelector('[data-news-track]');
            if (!track) return;
            var step = function () { return track.clientWidth * 0.8; };
            root.querySelector('[data-news-prev]').addEventListener('click', function () { track.scrollBy({ left: -step() }); });
            root.querySelector('[data-news-next]').addEventListener('click', function () { track.scrollBy({ left: step() }); });
        });
    </script>

    {{-- Duyurular + Etkinlikler --}}
    <div class="container-site mt-20 grid gap-12 lg:grid-cols-2">
        <section data-reveal>
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight">Duyurular</h2>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-brand">Tümü →</a>
            </div>
            <ul class="divide-y divide-slate-100 overflow-hidden rounded-3xl border border-slate-200 bg-white">
                @forelse ($announcements as $a)
                    <li>
                        <a href="{{ route('posts.show', $a) }}" class="group flex items-center gap-4 px-5 py-4 transition hover:bg-slate-50">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-brand transition group-hover:scale-150"></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs text-slate-500">{{ $a->published_at?->translatedFormat('d F Y') }}</span>
                                <span class="block font-semibold text-slate-800 transition group-hover:text-brand">{{ $a->title }}</span>
                            </span>
                            <span class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-brand">→</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-slate-500">Duyuru yok.</li>
                @endforelse
            </ul>
        </section>

        <section data-reveal style="--d:120ms">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight">Yaklaşan Etkinlikler</h2>
                <a href="{{ route('events.index') }}" class="text-sm font-bold text-brand">Tümü →</a>
            </div>
            <div class="space-y-3">
                @forelse ($events as $event)
                    <x-event-card :event="$event" />
                @empty
                    <p class="rounded-3xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Planlanmış etkinlik yok.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Sosyal medya --}}
    @php
        $fbUrl = $contact->facebook;
        $igUrl = $contact->instagram;
        $igUser = $igUrl ? trim(parse_url($igUrl, PHP_URL_PATH) ?? '', '/') : null;
        $fbFrame = $fbUrl ? 'https://www.facebook.com/plugins/page.php?'.http_build_query([
            'href' => $fbUrl, 'tabs' => 'timeline', 'width' => 500, 'height' => 600,
            'small_header' => 'true', 'adapt_container_width' => 'true', 'hide_cover' => 'false',
            'show_facepile' => 'false', 'locale' => 'tr_TR',
        ]) : null;
    @endphp
    @if ($fbFrame || $igUser)
        <section data-reveal class="container-site mt-24">
            <div class="mb-8 text-center"><span class="eyebrow">Bizi Takip Edin</span><h2 class="h-section">Sosyal Medya</h2></div>
            <div class="grid gap-6 md:grid-cols-2">
                @if ($fbFrame)
                    <div class="card">
                        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                            <span class="font-semibold text-[#1877f2]">Facebook</span>
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener" class="rounded-full border border-brand px-4 py-1 text-xs font-bold uppercase text-brand hover:bg-brand hover:text-white">Takip Et</a>
                        </div>
                        <iframe src="{{ $fbFrame }}" title="Facebook akışı" loading="lazy" class="h-[600px] w-full border-0" allow="encrypted-media"></iframe>
                    </div>
                @endif
                @if ($igUser)
                    <div class="card">
                        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                            <span class="font-semibold text-[#c13584]">Instagram</span>
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener" class="rounded-full border border-brand px-4 py-1 text-xs font-bold uppercase text-brand hover:bg-brand hover:text-white">Takip Et</a>
                        </div>
                        <iframe src="https://www.instagram.com/{{ $igUser }}/embed" title="Instagram akışı" loading="lazy" class="h-[600px] w-full border-0" allow="encrypted-media"></iframe>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($galleries->isNotEmpty())
        <section data-reveal class="container-site mt-24">
            <div class="mb-6 flex items-center justify-between">
                <div><span class="eyebrow">Kareler</span><h2 class="h-section">Foto Galeri</h2></div>
                <a href="{{ route('galleries.index') }}" class="text-sm font-semibold text-brand">Tümü →</a>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($galleries as $gallery)
                    <a href="{{ route('galleries.show', $gallery) }}" class="group relative aspect-square overflow-hidden rounded-3xl bg-slate-200">
                        <img src="{{ $gallery->getFirstMediaUrl('photos') }}" alt="{{ $gallery->title }}" loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 p-3 text-sm font-semibold text-white">{{ $gallery->title }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
