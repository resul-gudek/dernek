<x-layouts.site :title="$page->title" :description="$page->meta_description" :image="$page->getFirstMediaUrl('cover') ?: null">
    <x-page-header :title="$page->title" />
    <div class="container-site py-10">
        <article class="card p-6 md:p-10">
            @if ($cover = $page->getFirstMediaUrl('cover'))
                <img src="{{ $cover }}" alt="{{ $page->title }}" class="mx-auto mb-8 max-h-96 w-auto max-w-full rounded-lg">
            @endif
            <x-content :html="$page->content" />
        </article>
    </div>
</x-layouts.site>
