<x-layouts.site :title="$page->title" :description="$page->meta_description" :image="$page->getFirstMediaUrl('cover') ?: null">
    <x-page-header :title="$page->title" />
    <div class="container-site py-10">
        <article class="card p-6 md:p-10">
            @if ($cover = $page->getFirstMediaUrl('cover'))
                <div class="skel skel-auto mx-auto mb-8 min-h-40 min-w-64 w-fit max-w-full overflow-hidden rounded-2xl"><img src="{{ $cover }}" alt="{{ $page->title }}" decoding="async" class="max-h-96 w-auto max-w-full"></div>
            @endif
            <x-content :html="$page->content" />
        </article>
    </div>
</x-layouts.site>
