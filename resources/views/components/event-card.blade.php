@props(['event'])
<a href="{{ route('posts.show', $event) }}" class="group flex items-center gap-5 rounded-3xl border border-slate-200 bg-white p-4 transition duration-300 hover:-translate-y-1 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
    <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-brand-dark text-white transition group-hover:bg-brand">
        @if ($event->starts_at)
            <span class="font-display text-3xl font-extrabold leading-none">{{ $event->starts_at->format('d') }}</span>
            <span class="mt-1 text-[11px] font-semibold uppercase tracking-widest text-white/70">{{ $event->starts_at->translatedFormat('M') }}</span>
        @else
            <i class="fa-solid fa-rotate text-2xl"></i>
            <span class="mt-1.5 text-[10px] font-semibold uppercase tracking-widest text-white/70">Düzenli</span>
        @endif
    </div>
    <div class="min-w-0">
        <h3 class="font-bold leading-snug text-slate-900 transition group-hover:text-brand">{{ $event->title }}</h3>
        <p class="mt-1 text-sm text-slate-500">
            <i class="fa-regular fa-clock mr-1.5 w-4 text-brand"></i>{{ $event->starts_at ? $event->starts_at->translatedFormat('l, H:i') : $event->recurrence }}
        </p>
        @if ($event->location)<p class="truncate text-sm text-slate-500"><i class="fa-solid fa-location-dot mr-1.5 w-4 text-brand"></i>{{ $event->location }}</p>@endif
    </div>
</a>
