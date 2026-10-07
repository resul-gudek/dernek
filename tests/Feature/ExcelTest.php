<?php

namespace Tests\Feature;

use App\Enums\Commission;
use App\Enums\StudentGroupType;
use App\Exports\CommissionMembersExport;
use App\Exports\GroupStudentsExport;
use App\Filament\Resources\CaravanGroups\Pages\EditCaravanGroup;
use App\Filament\Resources\CaravanGroups\Pages\ListCaravanGroups;
use App\Filament\Resources\LiseCommission\Pages\ManageLiseCommissionMembers;
use App\Filament\Support\StudentsRelationManager;
use App\Imports\CommissionMembersImport;
use App\Imports\GroupStudentsImport;
use App\Models\CommissionMember;
use App\Models\GroupStudent;
use App\Models\StudentGroup;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Maatwebsite\Excel\Excel as ExcelType;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ExcelTest extends TestCase
{
    use RefreshDatabase;

    private function xlsx(object $export): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('liste.xlsx', Excel::raw($export, ExcelType::XLSX));
    }

    public function test_commission_members_round_trip_and_skip_duplicates(): void
    {
        CommissionMember::create(['commission' => Commission::HighSchool, 'name' => 'Ali Veli', 'phone' => '5551112233', 'school' => 'Anadolu Lisesi', 'grade' => '10']);
        CommissionMember::create(['commission' => Commission::University, 'name' => 'Üniversiteli', 'phone' => '5550000000']);

        $this->actingAs($this->adminUser());

        // Dışa aktarma yalnızca ilgili komisyonu içerir.
        Livewire::test(ManageLiseCommissionMembers::class)->callAction('export')->assertFileDownloaded();

        $file = $this->xlsx(new CommissionMembersExport(Commission::HighSchool));
        $rows = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray
        {
            public function array(array $array): void {}
        }, $file)[0];
        $this->assertSame(['Ad Soyad', 'Telefon', 'Okul', 'Sınıf'], $rows[0]);
        $this->assertCount(2, $rows);

        // Aynı dosya aynı komisyona yüklenirse kayıt çoğalmaz; başka komisyona yüklenirse eklenir.
        $same = new CommissionMembersImport(Commission::HighSchool);
        Excel::import($same, $file);
        $this->assertSame(0, $same->created);
        $this->assertCount(1, $same->skipped);

        $other = new CommissionMembersImport(Commission::MiddleSchool);
        Excel::import($other, $file);
        $this->assertSame(1, $other->created);
        $copy = CommissionMember::where('commission', Commission::MiddleSchool)->first();
        $this->assertSame(['Ali Veli', '5551112233', 'Anadolu Lisesi', '10'], [$copy->name, $copy->phone, $copy->school, $copy->grade]);
    }

    public function test_import_action_uploads_a_file_for_a_commission(): void
    {
        Storage::fake('local');
        CommissionMember::create(['commission' => Commission::University, 'name' => 'Zeynep', 'phone' => '5321112233', 'school' => 'ODTÜ', 'grade' => '2']);
        $file = $this->xlsx(new CommissionMembersExport(Commission::University));

        $this->actingAs($this->adminUser());

        Livewire::test(ManageLiseCommissionMembers::class)
            ->callAction('import', ['file' => $file])
            ->assertHasNoActionErrors();

        $this->assertSame('Zeynep', CommissionMember::where('commission', Commission::HighSchool)->value('name'));
    }

    public function test_group_students_export_import_for_one_group_and_for_all(): void
    {
        $a = StudentGroup::create(['type' => StudentGroupType::Caravan, 'name' => 'Karavan A']);
        $b = StudentGroup::create(['type' => StudentGroupType::Caravan, 'name' => 'Karavan B']);
        $kasif = StudentGroup::create(['type' => StudentGroupType::Kasif, 'name' => 'Kâşif A']);
        $a->students()->create(['name' => 'Ali', 'phone' => '5551112233', 'grade' => '9', 'school' => 'Fen Lisesi', 'parent_name' => 'Veli Baba', 'parent_phone' => '5559998877']);
        $b->students()->create(['name' => 'Ayşe']);
        $kasif->students()->create(['name' => 'Kâşif Öğrenci']);

        $this->actingAs($this->adminUser());

        // Genel dışa aktarma yalnızca karavan gruplarını içerir ve grup sütunu taşır.
        $all = $this->xlsx(new GroupStudentsExport(StudentGroupType::Caravan));
        $rows = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray
        {
            public function array(array $array): void {}
        }, $all)[0];
        $this->assertSame(['Grup', 'Ad Soyad', 'Telefon', 'Sınıf', 'Okul', 'Veli Ad Soyad', 'Veli Telefon'], $rows[0]);
        $this->assertCount(3, $rows);

        // Genel yükleme: grup adlarına göre gruplar otomatik açılır (yeni türde bile).
        $import = new GroupStudentsImport(StudentGroupType::Kasif);
        Excel::import($import, $all);
        $this->assertSame(2, $import->created);
        $copied = StudentGroup::where('type', StudentGroupType::Kasif)->where('name', 'Karavan A')->first();
        $this->assertSame('Veli Baba', $copied->students->first()->parent_name);
        $this->assertSame('5559998877', $copied->students->first()->parent_phone);

        // Tek gruba yükleme: dosyadaki Grup sütunu yok sayılır, öğrenciler seçili gruba eklenir.
        $target = StudentGroup::create(['type' => StudentGroupType::Caravan, 'name' => 'Karavan C']);
        Livewire::test(StudentsRelationManager::class, ['ownerRecord' => $target, 'pageClass' => EditCaravanGroup::class])
            ->callTableAction('import', data: ['file' => $all])
            ->assertHasNoTableActionErrors();
        Storage::disk('local')->assertDirectoryEmpty('imports');
        $this->assertSame(['Ali', 'Ayşe'], $target->students()->orderBy('name')->pluck('name')->all());

        // Aynı dosya tekrar yüklenince kayıtlar çoğalmaz.
        Livewire::test(StudentsRelationManager::class, ['ownerRecord' => $target, 'pageClass' => EditCaravanGroup::class])
            ->callTableAction('import', data: ['file' => $this->xlsx(new GroupStudentsExport(StudentGroupType::Caravan))]);
        $this->assertSame(2, $target->students()->count());

        Livewire::test(ListCaravanGroups::class)->callAction('export')->assertFileDownloaded();
        Livewire::test(StudentsRelationManager::class, ['ownerRecord' => $a, 'pageClass' => EditCaravanGroup::class])->callTableAction('export')->assertFileDownloaded();
    }
}
