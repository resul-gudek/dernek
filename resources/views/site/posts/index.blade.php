<x-layouts.site :title="$title">
    <x-page-header :title="$title" />
    <div class="container-site py-10">
        <x-content-tabs :active="$active" />

        @if ($tags->isNotEmpty())
            <div class="mb-6 flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Konular</span>
                @foreach ($tags as $t)
                    <x-chip :href="route('posts.tag', $t)" :active="(bool) $tag?->is($t)" size="sm">{{ $t->name }}</x-chip>
                @endforeach
            </div>
        @endif

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="text-slate-500">İçerik bulunamadı.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
</x-layouts.site>
