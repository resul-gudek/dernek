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
            </div>
        </section>
    @endif

    {{-- Gündem --}}
    <section class="container-site mt-24">
        <div data-reveal class="mb-8 flex items-center justify-between gap-4">
            <h2 class="border-l-4 border-brand pl-3 text-2xl font-extrabold tracking-tight text-brand-dark">Gündem</h2>
            <a href="{{ route('feed') }}" class="pill border border-slate-300 bg-white text-brand-dark hover:bg-slate-50">Tüm haberler</a>
        </div>

        @if ($posts->isEmpty())
            <p class="text-slate-500">Henüz içerik eklenmedi.</p>
        @else
            @php $lead = $posts->first(); @endphp
            <div data-reveal class="grid gap-10 lg:grid-cols-5">
                <a href="{{ route('posts.show', $lead) }}" class="group lg:col-span-3">
                    <div class="{{ $lead->hasMedia('cover') ? 'skel' : '' }} aspect-[16/10] overflow-hidden rounded-2xl">
                        @if ($cover = $lead->getFirstMediaUrl('cover'))
                            <img src="{{ $cover }}" alt="{{ $lead->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-brand to-brand-dark text-5xl text-white"><i class="fa-regular fa-newspaper"></i></div>
                        @endif
                    </div>
                    <div class="mt-5 flex items-center gap-3 text-sm text-slate-500">
                        @if ($t = $lead->tags->first())<span class="rounded-md bg-brand/10 px-2.5 py-0.5 text-xs font-bold text-brand">{{ $t->name }}</span>@endif
                        <span>{{ $lead->starts_at ? $lead->starts_at->translatedFormat('d F Y, H:i') : ($lead->recurrence ?: $lead->published_at?->translatedFormat('d F Y')) }}</span>
                    </div>
                    <h3 class="mt-2 text-2xl font-extrabold leading-snug text-brand-dark transition group-hover:text-brand">{{ $lead->title }}</h3>
                    @if ($lead->excerpt)<p class="mt-2 line-clamp-3 text-slate-600">{{ $lead->excerpt }}</p>@endif
                </a>

                <div class="divide-y divide-slate-200 lg:col-span-2">
                    @foreach ($posts->skip(1) as $post)
                        <a href="{{ route('posts.show', $post) }}" class="group flex gap-4 py-5 first:pt-0">
                            <div class="{{ $post->thumbUrl('cover') ? 'skel' : 'bg-slate-100' }} h-24 w-32 shrink-0 overflow-hidden rounded-xl">
                                @if ($cover = $post->thumbUrl('cover'))
                                    <img src="{{ $cover }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover group-hover:scale-105">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="mb-1.5 flex items-center gap-2 text-xs text-slate-500">
                                    @if ($t = $post->tags->first())<span class="rounded-md bg-brand/10 px-2 py-0.5 font-bold text-brand">{{ $t->name }}</span>@endif
                                    <span>{{ $post->starts_at ? $post->starts_at->translatedFormat('d F Y, H:i') : ($post->recurrence ?: $post->published_at?->translatedFormat('d F Y')) }}</span>
                                </div>
                                <h3 class="line-clamp-3 font-bold leading-snug text-slate-900 transition group-hover:text-brand">{{ $post->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Neler Yapıyoruz? --}}
    <section class="container-site mt-24">
        <div data-reveal class="mx-auto max-w-2xl text-center">
            <span class="eyebrow">Faaliyetlerimiz</span>
            <h2 class="h-section">Neler Yapıyoruz?</h2>
            <p class="mt-3 text-slate-600">Eğitimden spora, sosyal sorumluluktan kültür etkinliklerine uzanan çalışmalarla gençlerimizin yanındayız.</p>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['egitim', 'Eğitim Faaliyetleri', 'Seminer, kurs ve atölyelerle bilgi ve becerileri paylaşıyoruz.'],
                ['izcilik', 'İzcilik ve Spor', 'Doğa, kamp ve turnuvalarla sağlıklı, disiplinli bir gençlik.'],
                ['sosyal', 'Sosyal Sorumluluk', 'Topluma dokunan yardım ve dayanışma projeleri yürütüyoruz.'],
                ['etkinlik', 'Etkinlik ve Organizasyon', 'Sohbet, konferans ve kültür etkinlikleri düzenliyoruz.'],
            ] as $i => [$icon, $title, $text])
                <div data-reveal style="--d:{{ $i * 90 }}ms" class="spot group rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
                    <img src="{{ asset('images/3d/'.$icon.'.webp') }}" alt="" width="80" height="80" loading="lazy" decoding="async" class="icon-3d -ml-1.5 h-20 w-20 transition duration-300 group-hover:-rotate-6 group-hover:scale-110">
                    <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Sosyal medya --}}
    @php
        $fbUrl = $contact->facebook;
        $igUrl = $contact->instagram;
        $igUser = $igUrl ? trim(parse_url($igUrl, PHP_URL_PATH) ?? '', '/') : null;
        $ig2Url = $contact->instagram_secondary;
        $ig2User = $ig2Url ? trim(parse_url($ig2Url, PHP_URL_PATH) ?? '', '/') : null;
        $socials = collect([
            ['facebook', 'Facebook', $fbUrl, '#1877f2'],
            ['instagram', 'Instagram', $igUrl, '#c13584'],
            ['instagram', 'Instagram'.($contact->instagram_secondary_label ? ' · '.$contact->instagram_secondary_label : ''), $ig2Url, '#c13584'],
            ['x', 'X', $contact->x, '#0f1419'],
            ['youtube', 'YouTube', $contact->youtube, '#ff0000'],
            ['nsosyal', 'NSosyal', $contact->nsosyal, '#0b5fa5'],
        ])->filter(fn ($s) => filled($s[2]));
    @endphp
    @if ($socials->isNotEmpty())
        <section data-reveal class="container-site mt-24">
            <div class="mb-8 text-center">
                <span class="eyebrow">Bizi Takip Edin</span><h2 class="h-section">Sosyal Medya</h2>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    @foreach ($socials as [$icon, $label, $url, $color])
                        <a href="{{ $url }}" target="_blank" rel="noopener" style="background: {{ $color }}" class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:opacity-90"><x-social-icon :name="$icon" />{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                @if ($igUser)
                    <div class="card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <span class="font-semibold text-[#c13584]">Instagram</span>
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener" class="rounded-full border border-brand px-4 py-1 text-xs font-bold uppercase text-brand hover:bg-brand hover:text-white">Takip Et</a>
                        </div>
                        <div class="skel h-[600px]"><iframe src="https://www.instagram.com/{{ $igUser }}/embed" title="Instagram akışı" loading="lazy" class="h-full w-full border-0" allow="encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
                    </div>
                @endif
                @if ($ig2User)
                    <div class="card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <span class="font-semibold text-[#c13584]">Instagram{{ $contact->instagram_secondary_label ? ' · '.$contact->instagram_secondary_label : '' }}</span>
                            <a href="{{ $ig2Url }}" target="_blank" rel="noopener" class="rounded-full border border-brand px-4 py-1 text-xs font-bold uppercase text-brand hover:bg-brand hover:text-white">Takip Et</a>
                        </div>
                        <div class="skel h-[600px]"><iframe src="https://www.instagram.com/{{ $ig2User }}/embed" title="Instagram akışı" loading="lazy" class="h-full w-full border-0" allow="encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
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
                    <a href="{{ route('galleries.show', $gallery) }}" class="{{ $gallery->hasMedia('photos') ? 'skel' : 'relative bg-slate-200' }} group block aspect-square overflow-hidden rounded-3xl">
                        @if ($img = $gallery->thumbUrl('photos'))<img src="{{ $img }}" alt="{{ $gallery->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover group-hover:scale-105">@endif
                        <span class="absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-black/70 p-3 text-sm font-semibold text-white">{{ $gallery->title }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
