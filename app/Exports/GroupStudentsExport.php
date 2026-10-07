<?php

namespace App\Exports;

use App\Enums\StudentGroupType;
use App\Models\GroupStudent;
use App\Models\StudentGroup;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/** Belirli bir grubun veya (grup verilmezse) türdeki tüm grupların öğrencileri. */
class GroupStudentsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private StudentGroupType $type, private ?StudentGroup $group = null) {}

    public function query(): Builder
    {
        return GroupStudent::query()
            ->with('group')
            ->when(
                $this->group,
                fn (Builder $q) => $q->where('student_group_id', $this->group->id),
                fn (Builder $q) => $q->whereHas('group', fn (Builder $g) => $g->where('type', $this->type)),
            )
            ->orderBy('student_group_id')
            ->orderBy('name');
    }

    public function headings(): array
    {
        return ['Grup', 'Ad Soyad', 'Telefon', 'Sınıf', 'Okul', 'Veli Ad Soyad', 'Veli Telefon'];
    }

    /** @param  GroupStudent  $student */
    public function map($student): array
    {
        return [
            $student->group->name,
            $student->name,
            $student->phone,
            $student->grade,
            $student->school,
            $student->parent_name,
            $student->parent_phone,
        ];
    }
}
