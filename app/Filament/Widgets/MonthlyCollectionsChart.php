<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Filament\Concerns\HasSkeletonPlaceholder;
use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class MonthlyCollectionsChart extends ChartWidget
{
    use HasSkeletonPlaceholder;

    protected ?string $heading = 'Son 12 ay tahsilat (₺)';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return AssociationStats::canView();
    }

    protected function getData(): array
    {
        $months = collect(range(11, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));

        $totals = Payment::where('status', PaymentStatus::Success)
            ->where('paid_at', '>=', $months->first())
            ->get(['amount', 'paid_at'])
            ->groupBy(fn (Payment $p) => $p->paid_at->format('Y-m'))
            ->map(fn ($group) => round($group->sum('amount'), 2));

        return [
            'datasets' => [[
                'label' => 'Tahsilat',
                'data' => $months->map(fn ($m) => $totals->get($m->format('Y-m'), 0))->all(),
            ]],
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
