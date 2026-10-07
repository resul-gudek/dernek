<?php

namespace Tests\Feature;

use App\Enums\Commission;
use App\Filament\Resources\LiseCommission\LiseCommissionResource;
use App\Filament\Resources\LiseCommission\Pages\ManageLiseCommissionMembers;
use App\Filament\Resources\UniversityCommission\UniversityCommissionResource;
use App\Models\CommissionMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CommissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_commission_pages_list_only_their_own_members(): void
    {
        CommissionMember::create(['commission' => Commission::HighSchool, 'name' => 'Lise Öğrencisi']);
        CommissionMember::create(['commission' => Commission::University, 'name' => 'Üni Öğrencisi']);

        $this->actingAs($this->adminUser())
            ->get(LiseCommissionResource::getUrl('index'))
            ->assertOk()->assertSee('Lise Öğrencisi')->assertDontSee('Üni Öğrencisi');

        $this->get(UniversityCommissionResource::getUrl('index'))->assertOk()->assertSee('Üni Öğrencisi');
    }

    public function test_member_is_created_in_the_current_commission(): void
    {
        $this->actingAs($this->adminUser());

        Livewire::test(ManageLiseCommissionMembers::class)
            ->callAction('create', [
                'name' => 'Ali Veli', 'phone' => '5551234567', 'school' => 'Anadolu Lisesi', 'grade' => '10',
            ])
            ->assertHasNoActionErrors();

        $this->assertSame(Commission::HighSchool, CommissionMember::firstWhere('name', 'Ali Veli')->commission);
    }
}
