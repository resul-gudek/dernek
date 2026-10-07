<?php

namespace App\Filament\Pages\Reports;

use App\Enums\Role;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Rapor sayfalarının ortak tabanı: tarih aralığı filtresi + özet kutuları + tablolar.
 * Alt sınıf `getStats()` ve `getTables()` döndürür; görünüm ortaktır.
 */
abstract class ReportPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Raporlar';

    protected string $view = 'filament.pages.report';

    /** Tarih aralığı filtresi gösterilsin mi (anlık durum raporlarında kapalı). */
    protected bool $hasDateRange = true;

    public ?string $from = null;

    public ?string $until = null;

    public function mount(): void
    {
        $this->setRange('year');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyRole([Role::SuperAdmin->value, Role::Manager->value, Role::Accountant->value]);
    }

    public function hasDateRange(): bool
    {
        return $this->hasDateRange;
    }

    public function setRange(string $preset): void
    {
        [$this->from, $this->until] = match ($preset) {
            'month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'last_year' => [now()->subYear()->startOfYear()->toDateString(), now()->subYear()->endOfYear()->toDateString()],
            'all' => [null, null],
            default => [now()->startOfYear()->toDateString(), now()->toDateString()],
        };
    }

    public function getSubheading(): ?string
    {
        if (! $this->hasDateRange) {
            return null;
        }

        $format = fn (?string $d) => $d ? Carbon::parse($d)->format('d.m.Y') : null;

        return match (true) {
            $this->from && $this->until => $format($this->from).' – '.$format($this->until),
            (bool) $this->from => $format($this->from).' ve sonrası',
            (bool) $this->until => $format($this->until).' ve öncesi',
            default => 'Tüm zamanlar',
        };
    }

    protected static function money(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', '.').' ₺';
    }

    /** @return list<array{label: string, value: string, color?: string, hint?: string|null}> */
    abstract public function getStats(): array;

    /**
     * @return list<array{title: string, headers: list<string>, rows: list<list<string>>, footer?: list<string>}>
     */
    abstract public function getTables(): array;
}
