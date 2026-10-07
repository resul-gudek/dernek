<x-layouts.site :title="$announcement->title">
    <x-page-header :title="$announcement->title" :subtitle="$announcement->published_at?->translatedFormat('d F Y')" :breadcrumbs="['Duyurular' => route('announcements.index')]" />
    <div class="container-site py-10">
        <article class="card p-6 md:p-10">
            <x-content :html="$announcement->content" />
        </article>
    </div>
</x-layouts.site>
