@props(['slides'])

@php($multi = $slides->count() > 1)

<section class="hero-slider relative isolate overflow-hidden text-white"
         aria-roledescription="carousel" aria-label="Öne çıkanlar" data-hero-slider>
    {{-- Dekor: nokta deseni ve yumuşak ışık hâleleri --}}
    <div class="pointer-events-none absolute inset-0 z-20 opacity-[0.08] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
    <div class="hero-glow pointer-events-none absolute -left-40 -top-40 z-20 h-[32rem] w-[32rem] rounded-full bg-white/20 blur-3xl"></div>
    <div class="hero-glow pointer-events-none absolute -bottom-48 right-0 z-20 h-[28rem] w-[28rem] rounded-full bg-accent/25 blur-3xl [animation-delay:-6s]"></div>

    {{-- Süzülen küçük ikonlar --}}
    <div class="pointer-events-none absolute inset-0 z-20 overflow-hidden" aria-hidden="true">
        @foreach ([
            ['fa-solid fa-star', 'left-[4%] top-[14%] text-3xl text-[#ffd335]', 9, 0],
            ['fa-solid fa-moon', 'left-[44%] top-[8%] text-2xl text-[#ffd335]/90', 11, -3],
            ['fa-solid fa-book-open', 'left-[7%] bottom-[24%] text-3xl text-white/70', 10, -5],
            ['fa-solid fa-mosque', 'left-[48%] bottom-[18%] hidden text-4xl text-white/40 md:block', 12, -2],
            ['fa-solid fa-kaaba', 'right-[5%] top-[12%] text-3xl text-[#ffbf00]', 8, -4],
            ['fa-solid fa-heart', 'right-[9%] bottom-[16%] text-2xl text-[#ff7a7b]', 9, -1],
            ['fa-solid fa-star-and-crescent', 'right-[44%] top-[40%] hidden text-2xl text-white/50 lg:block', 13, -6],
        ] as [$icon, $pos, $dur, $delay])
            <i class="hero-drift absolute {{ $icon }} {{ $pos }}" style="--t:{{ $dur }}s;--dl:{{ $delay }}s"></i>
        @endforeach
    </div>

    {{-- Slaytlar aynı hücrede üst üste durur; yükseklik en uzun slayta göre uzar, dar ekranda düğme kesilmez. --}}
    <div class="relative grid min-h-[600px] grid-cols-1 md:min-h-[640px]">
        @foreach ($slides as $i => $slide)
            @php($image = $slide->thumbUrl('image'))
            <article class="hero-slide relative min-w-0 [grid-area:1/1]" @if ($i === 0) data-active @endif
                     aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $slides->count() }}" @if ($i) aria-hidden="true" @endif>
                <div class="container-site relative z-30 grid h-full items-center gap-10 pt-10 md:grid-cols-[1.15fr_1fr] @if ($multi) pb-28 md:pb-24 @else pb-10 @endif">
                    <div>
                        @if ($slide->eyebrow)
                            <span class="hero-in inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] backdrop-blur [--d:100ms]">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-accent"></span>{{ $slide->eyebrow }}
                            </span>
                        @endif
                        <h2 class="hero-in mt-5 text-4xl font-extrabold leading-[1.05] tracking-tight [--d:220ms] sm:text-5xl lg:text-6xl">
                            <span class="bg-gradient-to-br from-white via-white to-white/85 bg-clip-text text-transparent">{{ $slide->title }}</span>
                        </h2>
                        @if ($slide->subtitle)
                            <p class="hero-in mt-5 max-w-xl text-base leading-relaxed text-white/90 [--d:340ms] md:text-lg">{{ $slide->subtitle }}</p>
                        @endif
                        @if ($slide->highlight)
                            <div class="hero-in mt-6 flex max-w-xl items-center gap-4 rounded-2xl border border-accent/40 bg-accent/10 px-5 py-4 [--d:400ms]">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-accent text-xl text-brand-dark"><i class="fa-solid fa-kaaba"></i></span>
                                <p class="font-semibold leading-snug text-accent">{{ $slide->highlight }}</p>
                            </div>
                        @endif
                        @if ($slide->facts)
                            <dl class="hero-in mt-4 grid max-w-md grid-cols-2 gap-3 [--d:430ms]">
                                @foreach ($slide->facts as $label => $value)
                                    <div class="rounded-2xl bg-white/10 px-5 py-4">
                                        <dt class="text-xs font-semibold uppercase tracking-widest text-white/60">{{ $label }}</dt>
                                        <dd class="mt-1 text-lg font-extrabold">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif
                        <div class="hero-in mt-8 flex flex-wrap gap-3 [--d:460ms]">
                            @if ($slide->link)
                                <a href="{{ $slide->link }}" @if ($slide->isExternalLink()) target="_blank" rel="noopener" @endif
                                   class="group inline-flex items-center gap-2 rounded-full bg-accent px-9 py-4 text-lg font-extrabold uppercase tracking-wide md:px-12 md:py-5 md:text-xl text-brand-dark shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                                    {{ $slide->button_text ?: 'Detaylı Bilgi' }}
                                    <span class="transition group-hover:translate-x-1">→</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Ön plan: süzülen görsel kartı --}}
                    <div class="hero-in-card relative hidden justify-center md:flex">
                        <div class="absolute inset-8 rounded-[2rem] bg-brand/40 blur-3xl"></div>
                        @if ($image)
                            <div class="hero-float skel skel-auto skel-dark min-h-40 min-w-56 rounded-3xl">
                                <img src="{{ $image }}" alt="{{ $slide->title }}"
                                     class="max-h-[420px] w-auto rounded-3xl object-cover shadow-2xl shadow-black/50 ring-1 ring-white/15"
                                     decoding="async" @if ($i) loading="lazy" @else fetchpriority="high" @endif>
                            </div>
                        @endif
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
