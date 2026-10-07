<x-layouts.site title="Duyurular">
    <x-page-header title="Duyurular" />
    <div class="container-site py-10">
        <ul class="card divide-y divide-gray-100">
            @forelse ($announcements as $a)
                <li>
                    <a href="{{ route('announcements.show', $a) }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-gray-50">
                        <span class="font-medium text-gray-800">{{ $a->title }}</span>
                        <span class="shrink-0 text-sm text-gray-500">{{ $a->published_at?->translatedFormat('d F Y') }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-4 text-gray-500">Duyuru bulunamadı.</li>
            @endforelse
        </ul>
        <div class="mt-8">{{ $announcements->links() }}</div>
    </div>
</x-layouts.site>
