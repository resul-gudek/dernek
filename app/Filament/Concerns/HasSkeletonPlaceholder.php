<?php

namespace App\Filament\Concerns;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget;
use Illuminate\Contracts\View\View;

/**
 * Lazy yüklenen pano bileşenleri için, veriler gelene kadar boş alan yerine iskelet gösterir.
 */
trait HasSkeletonPlaceholder
{
    /** İstatistik bileşenlerinde gösterilecek iskelet kart sayısı. */
    protected static int $skeletonCount = 3;

    public function placeholder(): View
    {
        return view('filament.widgets.skeleton', [
            'type' => match (true) {
                $this instanceof StatsOverviewWidget => 'stats',
                $this instanceof ChartWidget => 'chart',
                default => 'table',
            },
            'count' => static::$skeletonCount,
        ]);
    }
}
