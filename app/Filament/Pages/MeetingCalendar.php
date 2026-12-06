<?php

namespace App\Filament\Pages;

use App\Enums\DecisionStatus;
use App\Enums\MeetingStatus;
use App\Enums\Role;
use App\Filament\Resources\Meetings\MeetingResource;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class MeetingCalendar extends Page
{
    protected static ?string $slug = 'takvim';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $navigationLabel = 'Takvim';

    protected static ?string $title = 'Takvim';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.meeting-calendar';

    public string $month = '';

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyRole([Role::SuperAdmin->value, Role::Manager->value, Role::UnitLead->value]);
    }

    public function shift(int $months): void
    {
        $this->month = $this->firstOfMonth()->addMonths($months)->format('Y-m');
    }

    public function today(): void
    {
        $this->month = now()->format('Y-m');
    }

    private function firstOfMonth(): CarbonImmutable
    {
        // $month tarayıcıdan değiştirilebilen bir Livewire alanıdır; geçersizse bu aya dön.
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $this->month)) {
            $this->month = now()->format('Y-m');
        }

        return CarbonImmutable::createFromFormat('Y-m-d', $this->month.'-01')->startOfDay();
    }

    /** Ayın görünen haftaları (pazartesi başlangıçlı); her güne toplantılar ve görev son tarihleri eklenir. */
    public function getWeeks(): array
    {
        $first = $this->firstOfMonth();
        $start = $first->startOfWeek();
        $end = $first->endOfMonth()->endOfWeek();

        // Komisyon/birim sorumluları yalnızca kendi birimlerinin toplantı ve görevlerini görür.
        $user = auth()->user();
        $unitIds = $user->isOrgWide() ? null : $user->managedOrgUnitIds();

        $meetings = Meeting::with('unit')
            ->when($unitIds !== null, fn ($q) => $q->whereIn('org_unit_id', $unitIds))
            ->whereBetween('held_at', [$start, $end])->orderBy('held_at')->get()
            ->groupBy(fn (Meeting $m) => $m->held_at->toDateString());
        $deadlines = MeetingDecision::with('assignees')
            ->when($unitIds !== null, fn ($q) => $q->whereHas('meeting', fn ($m) => $m->whereIn('org_unit_id', $unitIds)))
            ->whereBetween('due_date', [$start, $end])
            ->where('status', '!=', DecisionStatus::Done)
            ->get()
            ->groupBy(fn (MeetingDecision $d) => $d->due_date->toDateString());

        $weeks = [];
        for ($day = $start; $day <= $end; $day = $day->addDay()) {
            $key = $day->toDateString();
            $weeks[intdiv((int) $start->diffInDays($day), 7)][] = [
                'date' => $day,
                'inMonth' => $day->month === $first->month,
                'isToday' => $day->isToday(),
                'createUrl' => MeetingResource::getUrl('create', ['date' => $key]),
                'meetings' => ($meetings[$key] ?? collect())->map(fn (Meeting $m) => [
                    'label' => $m->held_at->format('H:i').' '.($m->unit ? "{$m->unit->name} · " : '').$m->title,
                    'url' => MeetingResource::getUrl('edit', ['record' => $m]),
                    'status' => $m->status,
                ]),
                'deadlines' => $deadlines[$key] ?? collect(),
            ];
        }

        return $weeks;
    }

    public function getMonthLabel(): string
    {
        return $this->firstOfMonth()->locale('tr')->translatedFormat('F Y');
    }

    /** @return list<array{string, string}> */
    public function getLegend(): array
    {
        return array_map(fn (MeetingStatus $s) => [$s->getLabel(), $s->getColor()], MeetingStatus::cases());
    }
}
