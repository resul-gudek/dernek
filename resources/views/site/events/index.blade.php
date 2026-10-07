<x-layouts.site title="Etkinlikler">
    <x-page-header title="Etkinlikler" />
    <div class="container-site py-10">
        <div class="mb-6 flex gap-2">
            <a href="{{ route('events.index') }}" class="rounded-full px-4 py-1.5 text-sm {{ $past ? 'border bg-white text-gray-700' : 'bg-brand text-white' }}">Yaklaşan</a>
            <a href="{{ route('events.index', ['gecmis' => 1]) }}" class="rounded-full px-4 py-1.5 text-sm {{ $past ? 'bg-brand text-white' : 'border bg-white text-gray-700' }}">Geçmiş</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($events as $event)
                <x-event-card :event="$event" />
            @empty
                <p class="text-gray-500">{{ $past ? 'Geçmiş etkinlik bulunamadı.' : 'Planlanmış etkinlik yok.' }}</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $events->links() }}</div>
    </div>
</x-layouts.site>
