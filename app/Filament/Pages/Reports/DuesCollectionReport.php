<?php

namespace App\Filament\Pages\Reports;

use App\Enums\DueStatus;
use App\Models\Due;
use Illuminate\Database\Eloquent\Builder;

class DuesCollectionReport extends ReportPage
{
    protected static ?string $slug = 'raporlar/aidat-tahsilat';

    protected static ?string $navigationLabel = 'Aidat Tahsilat Raporu';

    protected static ?string $title = 'Aidat Tahsilat Raporu';

    protected static ?int $navigationSort = 2;

    /** Vadesi seçilen aralıktaki, iptal edilmemiş aidatlar. */
    private function query(): Builder
    {
        return Due::query()
            ->where('status', '!=', DueStatus::Cancelled)
            ->when($this->from, fn (Builder $q, $d) => $q->whereDate('due_date', '>=', $d))
            ->when($this->until, fn (Builder $q, $d) => $q->whereDate('due_date', '<=', $d));
    }

    public function getStats(): array
    {
        $dues = $this->query()->get(['member_id', 'amount', 'status']);
        $total = (float) $dues->sum('amount');
        $paid = (float) $dues->where('status', DueStatus::Paid)->sum('amount');
        $unpaid = $dues->whereIn('status', DueStatus::unpaid());

        return [
            ['label' => 'Tahakkuk eden', 'value' => self::money($total), 'hint' => $dues->count().' aidat'],
            [
                'label' => 'Tahsil edilen',
                'value' => self::money($paid),
                'color' => 'success',
                'hint' => $total > 0 ? '%'.number_format($paid / $total * 100, 1, ',', '.').' tahsilat oranı' : null,
            ],
            [
                'label' => 'Kalan alacak',
                'value' => self::money($total - $paid),
                'color' => 'warning',
                'hint' => $unpaid->pluck('member_id')->unique()->count().' üye',
            ],
            ['label' => 'Gecikmiş', 'value' => self::money($dues->where('status', DueStatus::Overdue)->sum('amount')), 'color' => 'danger'],
        ];
    }

    public function getTables(): array
    {
        return [$this->periodTable(), $this->debtorTable()];
    }

    private function periodTable(): array
    {
        $dues = $this->query()->with('period:id,name,year,month')->get(['dues_period_id', 'amount', 'status']);

        $rows = [];
        $count = 0;
        $total = $paid = 0.0;

        $groups = $dues->groupBy('dues_period_id')
            ->sortByDesc(fn ($g) => ($g->first()->period?->year ?? 0) * 100 + ($g->first()->period?->month ?? 0));

        foreach ($groups as $group) {
            $t = (float) $group->sum('amount');
            $p = (float) $group->where('status', DueStatus::Paid)->sum('amount');
            $count += $group->count();
            $total += $t;
            $paid += $p;
            $rows[] = [
                $group->first()->period?->name ?? 'Dönemsiz',
                (string) $group->count(),
                self::money($t),
                self::money($p),
                self::money($t - $p),
                $t > 0 ? number_format($p / $t * 100, 1, ',', '.').'%' : '—',
            ];
        }

        return [
            'title' => 'Dönem bazında tahsilat',
            'headers' => ['Dönem', 'Aidat', 'Tahakkuk', 'Tahsil', 'Kalan', 'Oran'],
            'rows' => $rows,
            'footer' => [
                'Toplam', (string) $count, self::money($total), self::money($paid), self::money($total - $paid),
                $total > 0 ? number_format($paid / $total * 100, 1, ',', '.').'%' : '—',
            ],
        ];
    }

    /** Ödenmemiş aidat tutarı en yüksek 25 üye. */
    private function debtorTable(): array
    {
        $rows = $this->query()
            ->whereIn('status', DueStatus::unpaid())
            ->with('member')
            ->get(['member_id', 'amount'])
            ->groupBy('member_id')
            ->map(fn ($g) => ['member' => $g->first()->member, 'count' => $g->count(), 'total' => (float) $g->sum('amount')])
            ->sortByDesc('total')
            ->take(25);

        return [
            'title' => 'En yüksek aidat borcu olan üyeler (ilk 25)',
            'headers' => ['Üye', 'Ödenmemiş aidat', 'Borç'],
            'rows' => $rows->map(fn ($r) => [
                $r['member']?->full_name ?? '—',
                (string) $r['count'],
                self::money($r['total']),
            ])->values()->all(),
        ];
    }
}
