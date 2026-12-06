<x-layouts.site title="Foto Galeri">
    <x-page-header title="Foto Galeri" />
    <div class="container-site py-10">
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($galleries as $gallery)
                <a href="{{ route('galleries.show', $gallery) }}" class="group relative aspect-square overflow-hidden rounded-3xl bg-slate-200">
                    @if ($img = $gallery->thumbUrl('photos'))
                        <div class="skel h-full w-full">
                            <img src="{{ $img }}" alt="{{ $gallery->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover group-hover:scale-105">
                        </div>
                    @endif
                    <span class="absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-black/70 p-3 text-sm font-semibold text-white">
                        {{ $gallery->title }} <span class="font-normal opacity-80">({{ $gallery->getMedia('photos')->count() }})</span>
                    </span>
                </a>
            @empty
                <p class="text-slate-500">Galeri bulunamadı.</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $galleries->links() }}</div>
    </div>
</x-layouts.site>
