<?php

namespace App\Filament\Widgets;

use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Filament\Concerns\HasSkeletonPlaceholder;
use App\Models\Due;
use App\Models\Member;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class AssociationStats extends StatsOverviewWidget
{
    use HasSkeletonPlaceholder;

    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasAnyRole([Role::SuperAdmin->value, Role::Manager->value, Role::Accountant->value]);
    }

    protected function getStats(): array
    {
        $collectedThisMonth = Payment::where('status', PaymentStatus::Success)
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        $outstanding = Due::whereIn('status', DueStatus::unpaid())->sum('amount');
        $debtors = Member::whereHas('dues', fn ($q) => $q->whereIn('status', DueStatus::unpaid()))->count();

        return [
            Stat::make('Aktif üye', Member::where('status', MemberStatus::Active)->count())
                ->description(Member::where('status', MemberStatus::Candidate)->count().' başvuru onay bekliyor')
                ->icon('heroicon-o-users'),
            Stat::make('Bu ay tahsilat', Number::currency($collectedThisMonth, 'TRY'))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('Toplam alacak', Number::currency($outstanding, 'TRY'))
                ->description("{$debtors} üyenin ödenmemiş aidatı var")
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
