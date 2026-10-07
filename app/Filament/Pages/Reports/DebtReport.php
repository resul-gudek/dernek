<?php

namespace App\Filament\Pages\Reports;

use App\Enums\DebtUnit;
use App\Models\Debt;
use Illuminate\Support\Collection;

class DebtReport extends ReportPage
{
    protected static ?string $slug = 'raporlar/borclar';

    protected static ?string $navigationLabel = 'Borç Raporu';

    protected static ?string $title = 'Borç Raporu';

    protected static ?int $navigationSort = 3;

    protected bool $hasDateRange = false;

    /** @return Collection<int, Debt> */
    private function debts(): Collection
    {
        return Debt::query()->withSum('payments as paid_total', 'amount')->orderBy('due_date')->get();
    }

    public function getStats(): array
    {
        $debts = $this->debts();
        $stats = [];

        foreach (DebtUnit::cases() as $unit) {
            $ofUnit = $debts->where('unit', $unit);

            if ($ofUnit->isEmpty()) {
                continue;
            }

            $stats[] = [
                'label' => "Kalan borç ({$unit->getLabel()})",
                'value' => $unit->format($ofUnit->sum(fn (Debt $d) => $d->remaining)),
                'color' => 'danger',
                'hint' => 'Toplam '.$unit->format($ofUnit->sum('amount')).' · ödenen '.$unit->format($ofUnit->sum('paid_total')),
            ];
        }

        $overdue = $debts->filter(fn (Debt $d) => ! $d->isPaidOff() && $d->due_date?->isPast())->count();
        $stats[] = ['label' => 'Vadesi geçmiş borç', 'value' => (string) $overdue, 'color' => $overdue ? 'danger' : 'success'];

        return $stats;
    }

    public function getTables(): array
    {
        $debts = $this->debts();

        $open = $debts->reject(fn (Debt $d) => $d->isPaidOff())->map(fn (Debt $d) => [
            $d->creditor.($d->description ? ' – '.$d->description : ''),
            $d->due_date?->format('d.m.Y') ?? '—',
            $d->format($d->amount),
            $d->format($d->remaining),
        ])->values()->all();

        // Alacaklı + birim bazında; farklı birimler (TL / gram) toplanmaz.
        $creditors = $debts->groupBy(fn (Debt $d) => $d->creditor.'|'.$d->unit->value)->map(function (Collection $group) {
            $unit = $group->first()->unit;

            return [
                $group->first()->creditor.' ('.$unit->getLabel().')',
                (string) $group->count(),
                $unit->format($group->sum('amount')),
                $unit->format($group->sum('paid_total')),
                $unit->format($group->sum(fn (Debt $d) => $d->remaining)),
            ];
        })->values()->all();

        return [
            ['title' => 'Açık borçlar', 'headers' => ['Alacaklı', 'Vade', 'Tutar', 'Kalan'], 'rows' => $open],
            ['title' => 'Alacaklıya göre', 'headers' => ['Alacaklı', 'Borç sayısı', 'Toplam', 'Ödenen', 'Kalan'], 'rows' => $creditors],
        ];
    }
}
