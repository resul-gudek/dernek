<x-layouts.site :title="$title">
    <x-page-header :title="$title" />
    <div class="container-site py-10">
        @if ($tags->isNotEmpty())
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach ($tags as $t)
                    <a href="{{ route('posts.tag', $t) }}" class="rounded-full px-4 py-1.5 text-sm {{ $tag?->is($t) ? 'bg-brand text-white' : 'border bg-white text-gray-700' }}">{{ $t->name }}</a>
                @endforeach
            </div>
        @endif

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="text-gray-500">İçerik bulunamadı.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
</x-layouts.site>
