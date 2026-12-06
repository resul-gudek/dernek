<x-layouts.site title="Etkinlikler">
    <x-page-header title="Etkinlikler" />
    <div class="container-site py-10">
        <x-content-tabs :active="$active" />
        <div class="mb-6 flex gap-2">
            <x-chip :href="route('events.index')" :active="! $past" size="sm">Yaklaşan</x-chip>
            <x-chip :href="route('events.index', ['gecmis' => 1])" :active="(bool) $past" size="sm">Geçmiş</x-chip>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($events as $event)
                <x-event-card :event="$event" />
            @empty
                <p class="text-slate-500">{{ $past ? 'Geçmiş etkinlik bulunamadı.' : 'Planlanmış etkinlik yok.' }}</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $events->links() }}</div>
    </div>
</x-layouts.site>
