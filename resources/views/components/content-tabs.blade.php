@props(['active' => null])
@php
    $items = [
        'all' => ['Tümü', route('feed')],
        'haber' => ['Haberler', route('posts.index')],
        'duyuru' => ['Duyurular', route('announcements.index')],
        'etkinlik' => ['Etkinlikler', route('events.index')],
    ];
@endphp
<div class="mb-6 flex flex-wrap gap-2">
    @foreach ($items as $key => [$label, $url])
        <x-chip :href="$url" :active="$active === $key">{{ $label }}</x-chip>
    @endforeach
</div>
