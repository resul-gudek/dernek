{{-- Pano bileşenleri (lazy) yüklenirken gösterilen iskelet. --}}
<div class="fi-wi-widget" style="grid-column: 1 / -1;">
    @if ($type === 'stats')
        <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr));">
            @foreach (range(1, $count) as $i)
                <x-filament::loading-section height="7.25rem" />
            @endforeach
        </div>
    @else
        <x-filament::loading-section :height="$type === 'chart' ? '22rem' : '16rem'" />
    @endif
</div>
