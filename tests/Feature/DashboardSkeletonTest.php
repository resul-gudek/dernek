<?php

namespace Tests\Feature;

use App\Filament\Pages\Reports\IncomeExpenseReport;
use App\Filament\Widgets\AssociationStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardSkeletonTest extends TestCase
{
    use RefreshDatabase;

    public function test_lazy_widgets_render_a_skeleton_before_their_data_loads(): void
    {
        $this->actingAs($this->adminUser());

        Livewire::test(AssociationStats::class, ['lazy' => true])->assertSeeHtml('fi-loading-section');
        Livewire::test(AssociationStats::class)->assertSee('Aktif üye');
    }

    public function test_report_pages_include_a_loading_skeleton(): void
    {
        $this->actingAs($this->adminUser());

        $this->get(IncomeExpenseReport::getUrl())->assertOk()->assertSee('fi-loading-section', false);
    }
}
