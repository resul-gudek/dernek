<x-layouts.site :title="$gallery->title" :description="$gallery->description">
    <x-page-header :title="$gallery->title" :subtitle="$gallery->description" :breadcrumbs="['Foto Galeri' => route('galleries.index')]" />
    <div class="container-site py-10">
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($gallery->getMedia('photos') as $photo)
                <a href="{{ $photo->getUrl() }}" target="_blank" class="aspect-square overflow-hidden rounded-lg bg-gray-200">
                    <img src="{{ $photo->getUrl() }}" alt="{{ $gallery->title }}" loading="lazy" class="h-full w-full object-cover transition hover:scale-105">
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.site>
