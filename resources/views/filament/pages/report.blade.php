<x-filament-panels::page>
    <style>
        .rp-stats { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); }
        .rp-stat .l, .rp-stat .h { font-size: .8rem; color: rgb(107 114 128); }
        .rp-stat .v { font-size: 1.5rem; font-weight: 700; margin-top: .25rem; }
        .rp-stat .h { font-size: .75rem; margin-top: .25rem; }
        .rp-stat .v.success { color: rgb(22 163 74); }
        .rp-stat .v.danger { color: rgb(220 38 38); }
        .rp-stat .v.warning { color: rgb(217 119 6); }
        .rp-tbl { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .rp-tbl th, .rp-tbl td { padding: .5rem .75rem; border-bottom: 1px solid rgb(229 231 235); text-align: right; white-space: nowrap; }
        .dark .rp-tbl th, .dark .rp-tbl td { border-color: rgb(255 255 255 / .1); }
        .rp-tbl th:first-child, .rp-tbl td:first-child { text-align: left; white-space: normal; }
        .rp-tbl th { font-weight: 600; color: rgb(107 114 128); font-size: .75rem; }
        .rp-tbl tfoot td { font-weight: 700; border-bottom: 0; }
        .rp-range { display: flex; flex-wrap: wrap; gap: .75rem; align-items: end; }
        .rp-range span { display: block; font-size: .75rem; margin-bottom: .25rem; }
        .rp-scroll { overflow-x: auto; }
    </style>

    @if ($this->hasDateRange())
        <x-filament::section>
            <div class="rp-range">
                <label>
                    <span>Başlangıç</span>
                    <x-filament::input.wrapper><x-filament::input type="date" wire:model.live="from" /></x-filament::input.wrapper>
                </label>
                <label>
                    <span>Bitiş</span>
                    <x-filament::input.wrapper><x-filament::input type="date" wire:model.live="until" /></x-filament::input.wrapper>
                </label>
                <x-filament::button size="sm" color="gray" wire:click="setRange('month')">Bu ay</x-filament::button>
                <x-filament::button size="sm" color="gray" wire:click="setRange('year')">Bu yıl</x-filament::button>
                <x-filament::button size="sm" color="gray" wire:click="setRange('last_year')">Geçen yıl</x-filament::button>
                <x-filament::button size="sm" color="gray" wire:click="setRange('all')">Tümü</x-filament::button>
            </div>
        </x-filament::section>
    @endif

    {{-- Tarih aralığı değişirken sonuçların yerine iskelet gösterilir --}}
    <div wire:loading.delay.block wire:target="from, until, setRange" style="display: none;">
        <div class="rp-stats" style="margin-bottom: 1.5rem;">
            @foreach (range(1, 3) as $i)
                <x-filament::loading-section height="6.5rem" />
            @endforeach
        </div>
        <x-filament::loading-section height="18rem" />
    </div>

    <div wire:loading.delay.remove wire:target="from, until, setRange">
    <div style="display: grid; gap: 1.5rem;">
    <div class="rp-stats">
        @foreach ($this->getStats() as $stat)
            <x-filament::section class="rp-stat">
                <div class="l">{{ $stat['label'] }}</div>
                <div class="v {{ $stat['color'] ?? '' }}">{{ $stat['value'] }}</div>
                @if (! empty($stat['hint']))<div class="h">{{ $stat['hint'] }}</div>@endif
            </x-filament::section>
        @endforeach
    </div>

    @foreach ($this->getTables() as $table)
        <x-filament::section :heading="$table['title']">
            @if (empty($table['rows']))
                <p style="color: rgb(107 114 128); font-size: .875rem;">Kayıt yok.</p>
            @else
                <div class="rp-scroll">
                    <table class="rp-tbl">
                        <thead><tr>@foreach ($table['headers'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach ($table['rows'] as $row)
                                <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                        @if (! empty($table['footer']))
                            <tfoot><tr>@foreach ($table['footer'] as $cell)<td>{{ $cell }}</td>@endforeach</tr></tfoot>
                        @endif
                    </table>
                </div>
            @endif
        </x-filament::section>
    @endforeach
    </div>
    </div>
</x-filament-panels::page>
