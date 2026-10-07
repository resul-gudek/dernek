@props(['title', 'subtitle' => null, 'breadcrumbs' => []])
<section class="relative isolate overflow-hidden bg-brand-dark text-white">
    <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
    <div class="orb pointer-events-none absolute -left-24 -top-32 h-80 w-80 rounded-full bg-brand/50 blur-3xl"></div>
    <div class="orb pointer-events-none absolute -bottom-40 right-10 h-80 w-80 rounded-full bg-amber-400/15 blur-3xl [animation-delay:-5s]"></div>
    <div class="container-site relative py-14 sm:py-16">
        <nav class="mb-4 flex flex-wrap items-center gap-1 text-xs text-white/60" aria-label="Sayfa yolu">
            <a href="{{ route('home') }}" class="transition hover:text-white">Ana Sayfa</a>
            @foreach ($breadcrumbs as $label => $url)
                <span>/</span><a href="{{ $url }}" class="transition hover:text-white">{{ $label }}</a>
            @endforeach
            <span>/</span><span class="text-white/90">{{ $title }}</span>
        </nav>
        <h1 class="max-w-3xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-lg text-white/70">{{ $subtitle }}</p>
        @endif
        <div class="mt-6 h-1 w-16 rounded-full bg-accent"></div>
    </div>
</section>
