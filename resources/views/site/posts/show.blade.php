<x-layouts.site :title="$post->title" :description="$post->excerpt" :image="$post->getFirstMediaUrl('cover') ?: null">
    <x-page-header :title="$post->title" :breadcrumbs="$post->isEvent() ? ['Etkinlikler' => route('events.index')] : ['Haberler' => route('posts.index')]" />
    <div class="container-site grid gap-10 py-10 lg:grid-cols-3">
        <article class="card p-6 md:p-8 lg:col-span-2">
            <div class="mb-4 flex items-center gap-3 text-sm text-slate-500">
                @foreach ($post->tags as $t)
                    <a href="{{ route('posts.tag', $t) }}" class="rounded-md bg-brand/10 px-2.5 py-0.5 text-xs font-bold text-brand">{{ $t->name }}</a>
                @endforeach
                <span>{{ $post->published_at?->translatedFormat('d F Y, H:i') }}</span>
            </div>
            @if ($cover = $post->getFirstMediaUrl('cover'))
                <div class="skel skel-auto mb-6 min-h-48 overflow-hidden rounded-2xl"><img src="{{ $cover }}" alt="{{ $post->title }}" decoding="async" class="w-full"></div>
            @endif
            @if ($post->excerpt)
                <p class="mb-6 text-lg font-medium text-slate-700">{{ $post->excerpt }}</p>
            @endif
            <x-content :html="$post->content" />
            @if (($photos = $post->getMedia('gallery'))->isNotEmpty())
                <h2 class="mb-4 mt-8 text-lg font-bold">Fotoğraflar</h2>
                <x-gallery-lightbox :photos="$photos" :alt="$post->title" />
            @endif
        </article>

        <aside class="space-y-6">
            @if ($post->isEvent())
                <div class="card space-y-3 p-6 text-sm">
                    <h2 class="text-lg font-bold">Etkinlik Bilgileri</h2>
                    @if ($post->recurrence)
                        <p><span class="font-semibold">Zaman:</span> {{ $post->recurrence }}</p>
                    @endif
                    @if ($post->starts_at)
                        <p><span class="font-semibold">Başlangıç:</span> {{ $post->starts_at->translatedFormat('d F Y l, H:i') }}</p>
                    @endif
                    @if ($post->ends_at)
                        <p><span class="font-semibold">Bitiş:</span> {{ $post->ends_at->translatedFormat('d F Y, H:i') }}</p>
                    @endif
                    @if ($post->location)
                        <p><span class="font-semibold">Yer:</span> {{ $post->location }}</p>
                    @endif
                </div>
            @endif
            <div>
            <h2 class="mb-4 text-lg font-bold">Diğer İçerikler</h2>
            <div class="space-y-4">
                @foreach ($related as $item)
                    <x-post-card :post="$item" />
                @endforeach
            </div>
            </div>
        </aside>
    </div>
</x-layouts.site>
