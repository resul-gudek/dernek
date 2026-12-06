<x-layouts.site title="Faaliyet Raporları">
    <x-page-header title="Faaliyet Raporları" />
    <div class="container-site py-10">
        <ul class="card divide-y divide-slate-100">
            @forelse ($reports as $report)
                <li class="flex items-center justify-between gap-4 px-5 py-4">
                    <div>
                        <span class="mr-2 rounded bg-brand/10 px-2 py-0.5 text-sm font-semibold text-brand">{{ $report->year }}</span>
                        <span class="font-medium">{{ $report->title }}</span>
                        @if ($report->description)<p class="mt-1 text-sm text-slate-500">{{ $report->description }}</p>@endif
                    </div>
                    @if ($file = $report->getFirstMediaUrl('file'))
                        <a href="{{ $file }}" target="_blank" rel="noopener" class="btn-outline shrink-0">PDF İndir</a>
                    @endif
                </li>
            @empty
                <li class="px-5 py-4 text-slate-500">Henüz rapor yayınlanmadı.</li>
            @endforelse
        </ul>
    </div>
</x-layouts.site>
