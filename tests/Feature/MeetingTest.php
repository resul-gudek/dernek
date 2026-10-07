<?php

namespace Tests\Feature;

use App\Enums\DecisionStatus;
use App\Enums\Role;
use App\Filament\Pages\MeetingCalendar;
use App\Filament\Resources\DistrictBoardMembers\DistrictBoardMemberResource;
use App\Filament\Resources\DistrictBoardMembers\Pages\CreateDistrictBoardMember;
use App\Filament\Resources\MeetingDecisions\MeetingDecisionResource;
use App\Filament\Resources\Meetings\MeetingResource;
use App\Filament\Resources\Meetings\Pages\CreateMeeting;
use App\Filament\Resources\Meetings\Pages\EditMeeting;
use App\Models\DistrictBoardMember;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use App\Models\OrgUnit;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MeetingTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_member_is_created(): void
    {
        $this->actingAs($this->adminUser());

        Livewire::test(CreateDistrictBoardMember::class)
            ->fillForm(['name' => 'Ayşe Yılmaz', 'phone' => '5551112233', 'email' => 'ayse@example.test'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('ayse@example.test', DistrictBoardMember::firstWhere('name', 'Ayşe Yılmaz')->email);
    }

    public function test_meeting_with_decisions_assigned_to_several_members(): void
    {
        $a = DistrictBoardMember::create(['name' => 'A Kişi']);
        $b = DistrictBoardMember::create(['name' => 'B Kişi']);

        $this->actingAs($this->adminUser());

        Livewire::test(CreateMeeting::class)
            ->fillForm([
                'org_unit_id' => OrgUnit::create(['name' => 'Başkanlık'])->id,
                'title' => 'Ekim Toplantısı',
                'held_at' => now()->toDateTimeString(),
                'status' => 'planned',
                'agendaItems' => [['title' => 'Açılış'], ['title' => 'Etkinlik planı', 'detail' => 'Not']],
                'decisions' => [
                    ['description' => 'Etkinlik düzenlensin', 'assignees' => [$a->id, $b->id], 'status' => DecisionStatus::Pending->value],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $meeting = Meeting::firstWhere('title', 'Ekim Toplantısı');
        $this->assertSame(['Açılış', 'Etkinlik planı'], $meeting->agendaItems->pluck('title')->all());
        $decision = $meeting->decisions()->first();
        $this->assertEqualsCanonicalizing([$a->id, $b->id], $decision->assignees->pluck('id')->all());
    }

    public function test_pages_open_and_are_manager_only(): void
    {
        $meeting = Meeting::create(['title' => 'T', 'held_at' => now()]);
        MeetingDecision::create(['meeting_id' => $meeting->id, 'description' => 'Karar', 'status' => DecisionStatus::Pending]);

        $this->actingAs($this->adminUser());
        foreach ([DistrictBoardMemberResource::getUrl(), MeetingResource::getUrl(), MeetingResource::getUrl('edit', ['record' => $meeting]), MeetingResource::getUrl('create', ['date' => '2026-11-03']), MeetingCalendar::getUrl(), MeetingDecisionResource::getUrl()] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->adminUser(Role::Editor))->get(MeetingResource::getUrl())->assertForbidden();
    }

    public function test_calendar_shows_meetings_and_open_deadlines_and_navigates_months(): void
    {
        $meeting = Meeting::create(['title' => 'Takvim Toplantısı', 'held_at' => '2026-11-10 19:00']);
        MeetingDecision::create(['meeting_id' => $meeting->id, 'description' => 'Süreli iş', 'due_date' => '2026-11-20', 'status' => DecisionStatus::Pending]);
        MeetingDecision::create(['meeting_id' => $meeting->id, 'description' => 'Biten iş', 'due_date' => '2026-11-21', 'status' => DecisionStatus::Done]);

        $this->actingAs($this->adminUser());

        Livewire::test(MeetingCalendar::class)
            ->set('month', '2026-10')
            ->assertDontSee('Takvim Toplantısı')
            ->call('shift', 1)
            ->assertSet('month', '2026-11')
            ->assertSee('Takvim Toplantısı')
            ->assertSee('Süreli iş')
            ->assertDontSee('Biten iş');
    }

    public function test_decision_can_be_created_from_an_agenda_item(): void
    {
        $meeting = Meeting::create(['org_unit_id' => OrgUnit::create(['name' => 'Başkanlık'])->id, 'title' => 'Plan', 'held_at' => now()->addWeek()]);
        $item = $meeting->agendaItems()->create(['title' => 'Bütçe görüşmesi']);

        $this->actingAs($this->adminUser());

        Livewire::test(EditMeeting::class, ['record' => $meeting->id])
            ->callAction(TestAction::make('createDecision')->schemaComponent('agendaItems')->arguments(['item' => "record-{$item->id}"]))
            ->assertSchemaStateSet(fn (array $state) => collect($state['decisions'])->contains(
                fn ($d) => $d['description'] === 'Bütçe görüşmesi' && $d['agenda_item_id'] === $item->id
            ))
            ->call('save')
            ->assertHasNoFormErrors();

        $decision = $meeting->decisions()->first();
        $this->assertSame('Bütçe görüşmesi', $decision->description);
        $this->assertSame($item->id, $decision->agenda_item_id);
    }
}
