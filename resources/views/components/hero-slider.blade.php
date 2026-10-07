@props(['slides'])

@php($multi = $slides->count() > 1)

<section class="hero-slider relative isolate overflow-hidden bg-brand-dark text-white"
         aria-roledescription="carousel" aria-label="Öne çıkanlar" data-hero-slider>
    {{-- Dekor: nokta deseni ve marka rengi parıltıları --}}
    <div class="pointer-events-none absolute inset-0 z-20 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
    <div class="hero-glow pointer-events-none absolute -left-40 -top-40 z-20 h-[32rem] w-[32rem] rounded-full bg-brand/40 blur-3xl"></div>
    <div class="hero-glow pointer-events-none absolute -bottom-48 right-0 z-20 h-[28rem] w-[28rem] rounded-full bg-brand/25 blur-3xl [animation-delay:-6s]"></div>

    <div class="relative h-[600px] md:h-[640px]">
        @foreach ($slides as $i => $slide)
            @php($image = $slide->getFirstMediaUrl('image'))
            <article class="hero-slide absolute inset-0" @if ($i === 0) data-active @endif
                     aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $slides->count() }}" @if ($i) aria-hidden="true" @endif>
                {{-- Arka plan: aynı görselin bulanık, yavaşça yakınlaşan hâli --}}
                <div class="absolute inset-0 overflow-hidden">
                    <img src="{{ $image }}" alt="" class="hero-kenburns h-full w-full scale-125 object-cover opacity-50 blur-md md:opacity-40 md:blur-2xl"
                         @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/85 to-brand-dark/30"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-transparent to-brand-dark/40"></div>

                <div class="container-site relative z-30 grid h-full items-center gap-10 pb-28 pt-10 md:grid-cols-[1.15fr_1fr] md:pb-24">
                    <div>
                        @if ($slide->eyebrow)
                            <span class="hero-in inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] backdrop-blur [--d:100ms]">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand"></span>{{ $slide->eyebrow }}
                            </span>
                        @endif
                        <h2 class="hero-in mt-5 text-4xl font-extrabold leading-[1.05] tracking-tight [--d:220ms] sm:text-5xl lg:text-6xl">
                            <span class="bg-gradient-to-br from-white via-white to-white/60 bg-clip-text text-transparent">{{ $slide->title }}</span>
                        </h2>
                        @if ($slide->subtitle)
                            <p class="hero-in mt-5 max-w-xl text-base leading-relaxed text-white/75 [--d:340ms] md:text-lg">{{ $slide->subtitle }}</p>
                        @endif
                        <div class="hero-in mt-8 flex flex-wrap gap-3 [--d:460ms]">
                            @if ($slide->link)
                                <a href="{{ $slide->link }}" @if ($slide->isExternalLink()) target="_blank" rel="noopener" @endif
                                   class="group inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-semibold shadow-lg shadow-brand/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-brand/40">
                                    {{ $slide->button_text ?: 'Detaylı Bilgi' }}
                                    <span class="transition group-hover:translate-x-1">→</span>
                                </a>
                            @endif
                            <a href="{{ route('application') }}"
                               class="inline-flex items-center rounded-full border border-white/25 bg-white/5 px-6 py-3 text-sm font-semibold backdrop-blur transition hover:bg-white/15">
                                Aramıza Katıl
                            </a>
                        </div>
                    </div>

                    {{-- Ön plan: süzülen görsel kartı --}}
                    <div class="hero-in-card relative hidden justify-center md:flex">
                        <div class="absolute inset-8 rounded-[2rem] bg-brand/40 blur-3xl"></div>
                        <div class="hero-float relative">
                            <img src="{{ $image }}" alt="{{ $slide->title }}"
                                 class="max-h-[420px] w-auto rounded-3xl object-cover shadow-2xl shadow-black/50 ring-1 ring-white/15"
                                 @if ($i) loading="lazy" @endif>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if ($multi)
        {{-- Alt kontrol çubuğu: ilerleme sekmeleri + oklar --}}
        <div class="absolute inset-x-0 bottom-0 z-40 border-t border-white/10 bg-brand-dark/40 backdrop-blur-md">
            <div class="container-site flex items-center gap-4 py-4">
                <div class="flex flex-1 gap-3" role="tablist">
                    @foreach ($slides as $i => $slide)
                        <button type="button" class="hero-tab group min-w-0 flex-1 text-left" data-index="{{ $i }}" role="tab"
                                aria-label="{{ $slide->title }}" @if ($i === 0) data-active aria-selected="true" @else aria-selected="false" @endif>
                            <span class="block h-[3px] overflow-hidden rounded-full bg-white/20">
                                <span class="hero-progress block h-full w-full origin-left scale-x-0 rounded-full bg-white"></span>
                            </span>
                            <span class="mt-2 hidden items-baseline gap-2 text-xs text-white/50 transition group-hover:text-white/90 group-data-[active]:text-white sm:flex">
                                <span class="font-mono font-semibold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="truncate">{{ $slide->title }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <button type="button" data-prev aria-label="Önceki"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/5 transition hover:scale-105 hover:bg-white hover:text-brand-dark">←</button>
                    <button type="button" data-next aria-label="Sonraki"
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/5 transition hover:scale-105 hover:bg-white hover:text-brand-dark">→</button>
                </div>
            </div>
        </div>

        <script>
            (() => {
                const root = document.currentScript.closest('[data-hero-slider]');
                const slides = [...root.querySelectorAll('.hero-slide')];
                const tabs = [...root.querySelectorAll('.hero-tab')];
                let current = 0;

                const go = (n) => {
                    const next = (n + slides.length) % slides.length;
                    [slides, tabs].forEach((list) => list.forEach((el, i) => el.toggleAttribute('data-active', i === next)));
                    slides.forEach((el, i) => el.setAttribute('aria-hidden', i !== next));
                    tabs.forEach((el, i) => el.setAttribute('aria-selected', i === next));
                    current = next;
                };

                // Otomatik geçiş: aktif sekmenin ilerleme çubuğu dolunca sonraki slayta geçilir
                // (üzerine gelince CSS ile duraklar).
                tabs.forEach((tab, i) => {
                    tab.addEventListener('click', () => go(i));
                    tab.querySelector('.hero-progress').addEventListener('animationend', () => i === current && go(i + 1));
                });
                root.querySelector('[data-prev]').addEventListener('click', () => go(current - 1));
                root.querySelector('[data-next]').addEventListener('click', () => go(current + 1));

                root.tabIndex = 0;
                root.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') go(current - 1);
                    if (e.key === 'ArrowRight') go(current + 1);
                });

                let startX = null;
                root.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
                root.addEventListener('touchend', (e) => {
                    if (startX === null) return;
                    const dx = e.changedTouches[0].clientX - startX;
                    if (Math.abs(dx) > 50) go(current + (dx < 0 ? 1 : -1));
                    startX = null;
                });
            })();
        </script>
    @endif
</section>
