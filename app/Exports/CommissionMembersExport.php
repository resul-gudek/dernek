<?php

namespace App\Exports;

use App\Enums\Commission;
use App\Models\CommissionMember;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CommissionMembersExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Commission $commission) {}

    public function query(): Builder
    {
        return CommissionMember::query()->where('commission', $this->commission)->orderBy('name');
    }

    public function headings(): array
    {
        return ['Ad Soyad', 'Telefon', 'Okul', 'Sınıf'];
    }

    /** @param  CommissionMember  $member */
    public function map($member): array
    {
        return [$member->name, $member->phone, $member->school, $member->grade];
    }
}
