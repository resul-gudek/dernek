<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StudentGroupType;
use App\Filament\Resources\CaravanGroups\CaravanGroupResource;
use App\Filament\Resources\CaravanGroups\Pages\CreateCaravanGroup;
use App\Filament\Resources\HighSchoolUnits\HighSchoolUnitResource;
use App\Filament\Resources\HighSchoolUnits\Pages\CreateHighSchoolUnit;
use App\Filament\Resources\KasifGroups\KasifGroupResource;
use App\Filament\Resources\MiddleSchoolUnits\MiddleSchoolUnitResource;
use App\Filament\Support\StudentsRelationManager;
use App\Filament\Resources\CaravanGroups\Pages\EditCaravanGroup;
use App\Models\GroupStudent;
use App\Models\OrgUnit;
use App\Models\StudentGroup;
use Database\Seeders\OrgStructureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CommissionPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_pages_show_the_commission_and_its_units_and_create_under_it(): void
    {
        $this->seed(OrgStructureSeeder::class);
        $this->actingAs($this->adminUser());

        $this->get(HighSchoolUnitResource::getUrl())->assertOk()
            ->assertSee('Liseler Komisyonu')->assertSee('Sınavlara Hazırlık Birimi')->assertDontSee('Kâşif Grupları Birimi');
        $this->get(MiddleSchoolUnitResource::getUrl())->assertOk()
            ->assertSee('Ortaokullar Komisyonu')->assertSee('Kâşif Grupları Birimi')->assertDontSee('Sınavlara Hazırlık Birimi');

        Livewire::test(CreateHighSchoolUnit::class)
            ->fillForm(['name' => 'Yeni Lise Birimi', 'sort' => 99, 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $unit = OrgUnit::firstWhere('name', 'Yeni Lise Birimi');
        $this->assertSame(OrgUnit::where('key', 'lise')->value('id'), $unit->parent_id);
        $this->get(HighSchoolUnitResource::getUrl('edit', ['record' => $unit]))->assertOk();
        $this->get(HighSchoolUnitResource::getUrl('edit', ['record' => OrgUnit::where('key', 'lise')->first()]))->assertOk();
    }

    public function test_caravan_and_kasif_groups_hold_their_own_students(): void
    {
        $this->actingAs($this->adminUser());

        Livewire::test(CreateCaravanGroup::class)->fillForm(['name' => 'Karavan 1'])->call('create')->assertHasNoFormErrors();
        $caravan = StudentGroup::firstWhere('name', 'Karavan 1');
        $this->assertSame(StudentGroupType::Caravan, $caravan->type);
        $kasif = StudentGroup::create(['type' => StudentGroupType::Kasif, 'name' => 'Kâşif 1']);

        Livewire::test(StudentsRelationManager::class, ['ownerRecord' => $caravan, 'pageClass' => EditCaravanGroup::class])
            ->callTableAction('create', data: [
                'name' => 'Ali Veli', 'phone' => '5551112233', 'grade' => '10', 'school' => 'Anadolu Lisesi',
                'parent_name' => 'Hasan Veli', 'parent_phone' => '5559998877',
            ])
            ->assertHasNoTableActionErrors();

        $student = GroupStudent::firstWhere('name', 'Ali Veli');
        $this->assertSame($caravan->id, $student->student_group_id);
        $this->assertSame('Hasan Veli', $student->parent_name);

        $this->get(CaravanGroupResource::getUrl())->assertOk()->assertSee('Karavan 1')->assertDontSee('Kâşif 1');
        $this->get(KasifGroupResource::getUrl())->assertOk()->assertSee('Kâşif 1')->assertDontSee('Karavan 1');
        $this->get(CaravanGroupResource::getUrl('edit', ['record' => $caravan]))->assertOk()->assertSee('Karavan 1');
        $this->get(KasifGroupResource::getUrl('edit', ['record' => $caravan]))->assertNotFound();
    }

    public function test_access_by_role(): void
    {
        $this->actingAs($this->adminUser(Role::Editor));
        $this->get(CaravanGroupResource::getUrl())->assertOk();
        $this->get(HighSchoolUnitResource::getUrl())->assertForbidden();
    }
}
