<x-layouts.site :title="$gallery->title" :description="$gallery->description" :image="$gallery->thumbUrl('photos') ?: null">
    <x-page-header :title="$gallery->title" :subtitle="$gallery->description" :breadcrumbs="['Foto Galeri' => route('galleries.index')]" />
    <div class="container-site py-10">
        @if (($photos = $gallery->getMedia('photos'))->isNotEmpty())
            <x-gallery-lightbox :photos="$photos" :alt="$gallery->title" class="lg:grid-cols-4" />
        @else
            <p class="text-slate-500">Bu galeriye henüz fotoğraf eklenmedi.</p>
        @endif
    </div>
</x-layouts.site>
