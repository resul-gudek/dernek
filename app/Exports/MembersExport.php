<?php

namespace App\Exports;

use App\Enums\DueStatus;
use App\Models\Member;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function query(): Builder
    {
        return Member::query()
            ->withSum(['dues as debt' => fn (Builder $q) => $q->whereIn('status', DueStatus::unpaid())], 'amount')
            ->orderBy('member_no');
    }

    public function headings(): array
    {
        return ['Üye No', 'Ad', 'Soyad', 'Telefon', 'E-posta', 'İl', 'İlçe', 'Durum', 'Üyelik Tarihi', 'Borç (TL)'];
    }

    /** @param  Member  $member */
    public function map($member): array
    {
        return [
            $member->member_no,
            $member->first_name,
            $member->last_name,
            $member->phone,
            $member->email,
            $member->city,
            $member->district,
            $member->status->getLabel(),
            $member->joined_at?->format('d.m.Y'),
            (float) ($member->debt ?? 0),
        ];
    }
}
