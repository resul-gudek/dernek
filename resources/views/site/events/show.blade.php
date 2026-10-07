<x-layouts.site :title="$event->title" :image="$event->getFirstMediaUrl('cover') ?: null">
    <x-page-header :title="$event->title" :breadcrumbs="['Etkinlikler' => route('events.index')]" />
    <div class="container-site grid gap-8 py-10 lg:grid-cols-3">
        <article class="card p-6 md:p-8 lg:col-span-2">
            @if ($cover = $event->getFirstMediaUrl('cover'))
                <img src="{{ $cover }}" alt="{{ $event->title }}" class="mb-6 w-full rounded-lg">
            @endif
            <x-content :html="$event->description" />
        </article>
        <aside class="card h-fit space-y-3 p-6 text-sm">
            <h2 class="text-lg font-bold">Etkinlik Bilgileri</h2>
            <p><span class="font-semibold">Başlangıç:</span> {{ $event->starts_at->translatedFormat('d F Y l, H:i') }}</p>
            @if ($event->ends_at)
                <p><span class="font-semibold">Bitiş:</span> {{ $event->ends_at->translatedFormat('d F Y, H:i') }}</p>
            @endif
            @if ($event->location)
                <p><span class="font-semibold">Yer:</span> {{ $event->location }}</p>
            @endif
        </aside>
    </div>
</x-layouts.site>
