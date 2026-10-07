<?php

namespace App\Filament\Pages\Reports;

use App\Enums\TransactionType;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class IncomeExpenseReport extends ReportPage
{
    protected static ?string $slug = 'raporlar/gelir-gider';

    protected static ?string $navigationLabel = 'Gelir / Gider Raporu';

    protected static ?string $title = 'Gelir / Gider Raporu';

    protected static ?int $navigationSort = 1;

    private function query(): Builder
    {
        return Transaction::query()
            ->when($this->from, fn (Builder $q, $d) => $q->whereDate('date', '>=', $d))
            ->when($this->until, fn (Builder $q, $d) => $q->whereDate('date', '<=', $d));
    }

    public function getStats(): array
    {
        $totals = $this->query()->selectRaw('type, sum(amount) as total')->groupBy('type')->pluck('total', 'type');
        $income = (float) ($totals[TransactionType::Income->value] ?? 0);
        $expense = (float) ($totals[TransactionType::Expense->value] ?? 0);
        $net = $income - $expense;

        return [
            ['label' => 'Toplam gelir', 'value' => self::money($income), 'color' => 'success'],
            ['label' => 'Toplam gider', 'value' => self::money($expense), 'color' => 'danger'],
            ['label' => $net >= 0 ? 'Net (fazla)' : 'Net (açık)', 'value' => self::money($net), 'color' => $net >= 0 ? 'success' : 'danger'],
        ];
    }

    public function getTables(): array
    {
        return [
            $this->monthlyTable(),
            $this->categoryTable(TransactionType::Income),
            $this->categoryTable(TransactionType::Expense),
        ];
    }

    private function monthlyTable(): array
    {
        $months = $this->query()->get(['type', 'amount', 'date'])
            ->groupBy(fn (Transaction $t) => $t->date->format('Y-m'))
            ->sortKeys();

        $rows = [];
        $income = $expense = 0.0;

        foreach ($months as $key => $items) {
            $i = (float) $items->where('type', TransactionType::Income)->sum('amount');
            $e = (float) $items->where('type', TransactionType::Expense)->sum('amount');
            $income += $i;
            $expense += $e;
            $rows[] = [
                Carbon::createFromFormat('Y-m-d', $key.'-01')->locale('tr')->translatedFormat('F Y'),
                self::money($i),
                self::money($e),
                self::money($i - $e),
                self::money($income - $expense),
            ];
        }

        return [
            'title' => 'Aylık döküm',
            'headers' => ['Ay', 'Gelir', 'Gider', 'Net', 'Kümülatif net'],
            'rows' => $rows,
            'footer' => ['Toplam', self::money($income), self::money($expense), self::money($income - $expense), ''],
        ];
    }

    private function categoryTable(TransactionType $type): array
    {
        $data = $this->query()
            ->where('type', $type->value)
            ->with('category:id,name')
            ->selectRaw('transaction_category_id, sum(amount) as total, count(*) as cnt')
            ->groupBy('transaction_category_id')
            ->get()
            ->sortByDesc('total');

        $sum = (float) $data->sum('total');

        return [
            'title' => $type->getLabel().' kategorileri',
            'headers' => ['Kategori', 'Adet', 'Tutar', 'Oran'],
            'rows' => $data->map(fn ($r) => [
                $r->category?->name ?? '—',
                (string) $r->cnt,
                self::money($r->total),
                $sum > 0 ? number_format($r->total / $sum * 100, 1, ',', '.').'%' : '—',
            ])->values()->all(),
            'footer' => ['Toplam', (string) $data->sum('cnt'), self::money($sum), ''],
        ];
    }
}
