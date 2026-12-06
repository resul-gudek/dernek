@props(['post'])
<a href="{{ route('posts.show', $post) }}" class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-slate-900/10">
    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
        @if ($cover = $post->thumbUrl('cover'))
            <div class="skel h-full w-full">
                <img src="{{ $cover }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover group-hover:scale-110">
            </div>
        @else
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-brand/15 to-brand/5 text-5xl"><i class="fa-regular fa-newspaper"></i></div>
        @endif
        @if ($tag = $post->tags->first())
            <span class="absolute left-4 top-4 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-brand shadow">{{ $tag->name }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6">
        @if ($post->isEvent())
            <p class="text-xs font-semibold text-brand"><i class="fa-regular fa-calendar mr-1.5"></i>{{ $post->starts_at ? $post->starts_at->translatedFormat('d F Y, H:i') : $post->recurrence }}</p>
        @else
            <time class="text-xs font-medium text-slate-500">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
        @endif
        <h3 class="mt-2 text-lg font-bold leading-snug text-slate-900 transition group-hover:text-brand">{{ $post->title }}</h3>
        @if ($post->excerpt)
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
        @endif
        <span class="mt-auto pt-4 text-sm font-semibold text-brand">Devamını oku <span class="inline-block transition group-hover:translate-x-1">→</span></span>
    </div>
</a>
