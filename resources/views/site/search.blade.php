<x-layouts.site title="Arama">
    <x-page-header title="Arama" />
    <div class="container-site py-10">
        <form action="{{ route('search') }}" class="mb-8 flex gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Aranacak kelime (en az 3 harf)" class="input" minlength="3" required>
            <button class="btn">Ara</button>
        </form>

        @if ($q !== '')
            <p class="mb-4 text-sm text-slate-500">"{{ $q }}" için {{ $results->count() }} sonuç bulundu.</p>
            <ul class="card divide-y divide-slate-100">
                @forelse ($results as $r)
                    <li>
                        <a href="{{ $r['url'] }}" class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-slate-50">
                            <span><span class="mr-2 rounded bg-slate-100 px-2 py-0.5 text-xs">{{ $r['type'] }}</span>{{ $r['title'] }}</span>
                            <span class="text-xs text-slate-400">{{ $r['date']?->format('d.m.Y') }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-4 text-slate-500">Sonuç bulunamadı.</li>
                @endforelse
            </ul>
        @endif
    </div>
</x-layouts.site>
