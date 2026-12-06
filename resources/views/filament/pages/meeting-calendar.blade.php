<x-filament-panels::page>
    <style>
        .cal { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .cal th { padding: .5rem; font-size: .75rem; font-weight: 600; text-align: left; color: rgb(107 114 128); }
        .cal td { height: 6.5rem; padding: .25rem; vertical-align: top; border: 1px solid rgb(229 231 235); overflow: hidden; }
        .dark .cal td { border-color: rgb(255 255 255 / .1); }
        .cal td.out { opacity: .45; }
        .cal .num { display: flex; justify-content: space-between; font-size: .75rem; margin-bottom: .125rem; }
        .cal .num a { color: rgb(156 163 175); text-decoration: none; opacity: 0; padding: 0 .25rem; }
        .cal td:hover .num a { opacity: 1; }
        .cal .today .d { background: rgb(var(--primary-600)); color: #fff; border-radius: 9999px; padding: 0 .4rem; }
        .cal .ev, .cal .due { display: block; margin-bottom: 2px; padding: 1px 5px; border-radius: 4px; font-size: .7rem; line-height: 1.25; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; text-decoration: none; }
        .ev { color: #fff; }
        .ev.warning { background: rgb(217 119 6); }
        .ev.success { background: rgb(22 163 74); }
        .ev.gray { background: rgb(107 114 128); }
        .cal .due { border: 1px dashed rgb(220 38 38); color: rgb(185 28 28); }
        .dark .cal .due { color: rgb(252 165 165); }
        /* Ay değişirken hücreler iskelet gibi görünür */
        .cal.cal-busy td > * { visibility: hidden; }
        .cal.cal-busy td { background: rgb(107 114 128 / .12); animation: cal-pulse 1.2s ease-in-out infinite; }
        @keyframes cal-pulse { 50% { background: rgb(107 114 128 / .04); } }
        @media (prefers-reduced-motion: reduce) { .cal.cal-busy td { animation: none; } }
        .legend { display: flex; flex-wrap: wrap; gap: 1rem; font-size: .75rem; margin-top: .75rem; }
        .legend i { display: inline-block; width: .7rem; height: .7rem; border-radius: 3px; margin-right: .3rem; vertical-align: -1px; }
    </style>

    <x-filament::section>
        <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:1rem; flex-wrap:wrap;">
            <x-filament::icon-button icon="heroicon-m-chevron-left" wire:click="shift(-1)" label="Önceki ay" />
            <x-filament::icon-button icon="heroicon-m-chevron-right" wire:click="shift(1)" label="Sonraki ay" />
            <h2 style="font-size:1.125rem; font-weight:600; margin:0 .5rem;">{{ $this->getMonthLabel() }}</h2>
            <x-filament::button size="sm" color="gray" wire:click="today">Bugün</x-filament::button>
            <span style="flex:1"></span>
            <x-filament::button size="sm" tag="a" :href="\App\Filament\Resources\Meetings\MeetingResource::getUrl('create')" icon="heroicon-m-plus">Toplantı planla</x-filament::button>
        </div>

        <table class="cal" wire:loading.delay.class="cal-busy" wire:target="shift, today" wire:loading.attr="aria-busy">
            <thead>
                <tr>@foreach (['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'] as $name)<th>{{ $name }}</th>@endforeach</tr>
            </thead>
            <tbody>
                @foreach ($this->getWeeks() as $week)
                    <tr>
                        @foreach ($week as $day)
                            <td class="{{ $day['inMonth'] ? '' : 'out' }} {{ $day['isToday'] ? 'today' : '' }}">
                                <div class="num">
                                    <span class="d">{{ $day['date']->day }}</span>
                                    <a href="{{ $day['createUrl'] }}" title="Bu güne toplantı planla">+</a>
                                </div>
                                @foreach ($day['meetings'] as $meeting)
                                    <a class="ev {{ $meeting['status']->getColor() }}" href="{{ $meeting['url'] }}" title="{{ $meeting['label'] }}">{{ $meeting['label'] }}</a>
                                @endforeach
                                @foreach ($day['deadlines'] as $decision)
                                    <span class="due" title="Görev son tarihi: {{ $decision->description }} — {{ $decision->assignees->pluck('name')->join(', ') }}">⏰ {{ $decision->description }}</span>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="legend">
            @foreach ($this->getLegend() as [$label, $color])
                <span><i class="ev {{ $color }}"></i>{{ $label }}</span>
            @endforeach
            <span><i style="border:1px dashed rgb(220 38 38)"></i>Tamamlanmamış görev son tarihi</span>
        </div>
    </x-filament::section>
</x-filament-panels::page>
