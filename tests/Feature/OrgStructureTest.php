<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\BoardPosition;
use App\Enums\OrgLevel;
use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Filament\Resources\MeetingDecisions\MeetingDecisionResource;
use App\Filament\Resources\Meetings\MeetingResource;
use App\Filament\Resources\Meetings\Pages\CreateMeeting;
use App\Filament\Resources\Meetings\Pages\EditMeeting;
use App\Filament\Resources\OrgUnits\OrgUnitResource;
use App\Filament\Resources\OrgUnits\RelationManagers\AssignmentsRelationManager;
use App\Filament\Resources\UnitReports\UnitReportResource;
use App\Mail\MeetingReminderMail;
use App\Models\DistrictBoardMember;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use App\Models\OrgAssignment;
use App\Models\OrgUnit;
use App\Models\UnitReport;
use App\Models\User;
use App\Services\MeetingNotifier;
use App\Services\Sms\SmsProvider;
use Database\Seeders\OrgStructureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class OrgStructureTest extends TestCase
{
    use RefreshDatabase;

    private function structure(): array
    {
        $root = OrgUnit::create(['name' => 'İlçe Başkanı']);
        $commission = OrgUnit::create(['name' => 'Liseler Komisyonu', 'parent_id' => $root->id]);
        $unit = OrgUnit::create(['name' => 'Eğitim Birimi', 'parent_id' => $commission->id]);

        return [$root, $commission, $unit];
    }

    private function assign(DistrictBoardMember $person, OrgUnit $unit, BoardPosition $position = BoardPosition::Member): OrgAssignment
    {
        return OrgAssignment::create(['person_id' => $person->id, 'org_unit_id' => $unit->id, 'position' => $position, 'started_on' => now()->subMonth()]);
    }

    public function test_levels_follow_the_parent(): void
    {
        [$root, $commission, $unit] = $this->structure();

        $this->assertSame(OrgLevel::Root, $root->fresh()->level);
        $this->assertSame(OrgLevel::Commission, $commission->fresh()->level);
        $this->assertSame(OrgLevel::Unit, $unit->fresh()->level);
    }

    public function test_seeder_builds_both_branches_and_is_idempotent(): void
    {
        $this->seed(OrgStructureSeeder::class);
        $count = OrgUnit::count();
        $this->seed(OrgStructureSeeder::class);

        $this->assertSame($count, OrgUnit::count());
        $this->assertSame(['İlçe Başkanı', 'Kadın Kolları Başkanı'], OrgUnit::where('level', OrgLevel::Root)->orderBy('sort')->pluck('name')->all());
        $this->assertTrue(OrgUnit::where('name', 'Liseler Komisyonu')->where('level', OrgLevel::Commission)->exists());
        $this->assertTrue(OrgUnit::where('name', 'Teşkilatlanma Birimi')->where('level', OrgLevel::Unit)->exists());
    }

    public function test_replacing_a_person_keeps_the_history(): void
    {
        [, $commission] = $this->structure();
        $old = DistrictBoardMember::create(['name' => 'Eski Başkan']);
        $new = DistrictBoardMember::create(['name' => 'Yeni Başkan']);
        $assignment = $this->assign($old, $commission, BoardPosition::Head);

        $this->actingAs($this->adminUser());

        Livewire::test(AssignmentsRelationManager::class, ['ownerRecord' => $commission, 'pageClass' => \App\Filament\Resources\OrgUnits\Pages\EditOrgUnit::class])
            ->callTableAction('replace', $assignment, ['person_id' => $new->id, 'date' => '2026-10-01'])
            ->assertHasNoTableActionErrors();

        $this->assertSame('2026-10-01', $assignment->fresh()->ended_on->toDateString());
        $current = $commission->activeAssignments()->get();
        $this->assertCount(1, $current);
        $this->assertSame($new->id, $current->first()->person_id);
        $this->assertSame(BoardPosition::Head, $current->first()->position);
        $this->assertSame(2, $commission->assignments()->count());
    }

    public function test_meeting_invites_current_members_and_repeats_weekly(): void
    {
        [, $commission] = $this->structure();
        $a = DistrictBoardMember::create(['name' => 'A']);
        $b = DistrictBoardMember::create(['name' => 'B']);
        $left = DistrictBoardMember::create(['name' => 'Ayrılan']);
        $this->assign($a, $commission);
        $this->assign($b, $commission);
        OrgAssignment::create(['person_id' => $left->id, 'org_unit_id' => $commission->id, 'started_on' => '2025-01-01', 'ended_on' => '2025-06-01']);

        $this->actingAs($this->adminUser());

        $page = Livewire::test(CreateMeeting::class)
            ->fillForm(['title' => 'Haftalık', 'held_at' => '2026-11-02 19:00', 'status' => 'planned', 'repeat_weeks' => 2])
            ->set('data.org_unit_id', $commission->id)
            ->call('create')
            ->assertHasNoFormErrors();

        $meetings = Meeting::where('org_unit_id', $commission->id)->orderBy('held_at')->get();
        $this->assertCount(3, $meetings);
        $this->assertSame(['2026-11-02', '2026-11-09', '2026-11-16'], $meetings->map(fn ($m) => $m->held_at->toDateString())->all());
        foreach ($meetings as $meeting) {
            $this->assertEqualsCanonicalizing([$a->id, $b->id], $meeting->attendees->pluck('person_id')->all());
        }
    }

    public function test_reminder_uses_sms_then_email_and_skips_excused(): void
    {
        [, $commission] = $this->structure();
        $withPhone = DistrictBoardMember::create(['name' => 'Telefonlu', 'phone' => '0555 111 22 33']);
        $withMail = DistrictBoardMember::create(['name' => 'Postalı', 'email' => 'p@example.test']);
        $excused = DistrictBoardMember::create(['name' => 'Mazeretli', 'phone' => '5554443322']);
        $meeting = Meeting::create(['org_unit_id' => $commission->id, 'title' => 'Haftalık', 'held_at' => now()->addDay()]);
        $meeting->agendaItems()->create(['title' => 'Bütçe']);
        $meeting->attendees()->create(['person_id' => $withPhone->id]);
        $meeting->attendees()->create(['person_id' => $withMail->id]);
        $meeting->attendees()->create(['person_id' => $excused->id, 'status' => AttendanceStatus::Excused]);

        $sent = [];
        $this->app->instance(SmsProvider::class, new class($sent) implements SmsProvider
        {
            public function __construct(public array &$sent) {}

            public function send(string $to, string $message): void
            {
                $this->sent[] = [$to, $message];
            }
        });
        Mail::fake();

        $result = app(MeetingNotifier::class)->remind($meeting);

        $this->assertSame(['sent' => 2, 'failed' => 0, 'skipped' => 1], $result);
        $this->assertCount(1, $sent);
        $this->assertSame('5551112233', $sent[0][0]);
        $this->assertStringContainsString('Gündem: Bütçe', $sent[0][1]);
        Mail::assertSent(MeetingReminderMail::class, fn ($mail) => $mail->hasTo('p@example.test'));
        $this->assertNotNull($meeting->fresh()->reminder_sent_at);

        // Zamanlanmış komut aynı toplantıya ikinci kez göndermez.
        $this->artisan('meetings:remind')->assertSuccessful();
        $this->assertCount(1, $sent);
    }

    public function test_unit_lead_only_sees_own_units(): void
    {
        [$root, $commission, $unit] = $this->structure();
        $other = OrgUnit::create(['name' => 'Ortaokullar Komisyonu', 'parent_id' => $root->id]);

        $user = $this->adminUser(Role::UnitLead);
        $lead = DistrictBoardMember::create(['name' => 'Sorumlu', 'user_id' => $user->id]);
        $this->assign($lead, $commission, BoardPosition::Head);

        $own = Meeting::create(['org_unit_id' => $unit->id, 'title' => 'Kendi birim toplantısı', 'held_at' => now()->addDay()]);
        $foreign = Meeting::create(['org_unit_id' => $other->id, 'title' => 'Başka komisyon toplantısı', 'held_at' => now()->addDay()]);
        MeetingDecision::create(['meeting_id' => $own->id, 'description' => 'Kendi kararı']);
        MeetingDecision::create(['meeting_id' => $foreign->id, 'description' => 'Yabancı karar']);
        UnitReport::create(['org_unit_id' => $other->id, 'period_start' => now()->startOfWeek(), 'title' => 'Yabancı rapor']);

        $this->actingAs($user);

        $this->get(MeetingResource::getUrl())->assertOk()->assertSee('Kendi birim toplantısı')->assertDontSee('Başka komisyon toplantısı');
        $this->get(MeetingResource::getUrl('edit', ['record' => $foreign]))->assertNotFound();
        $this->get(MeetingDecisionResource::getUrl())->assertOk()->assertSee('Kendi kararı')->assertDontSee('Yabancı karar');
        $this->get(UnitReportResource::getUrl())->assertOk()->assertDontSee('Yabancı rapor');
        $this->get(OrgUnitResource::getUrl())->assertForbidden();

        $this->assertSame([$commission->id, $unit->id], collect($user->managedOrgUnitIds())->sort()->values()->all());
        $this->assertSame([$commission->id => 'İlçe Başkanı › Liseler Komisyonu', $unit->id => 'İlçe Başkanı › Liseler Komisyonu › Eğitim Birimi'], OrgUnit::selectOptions($user));
    }

    public function test_plain_member_cannot_manage_unit(): void
    {
        [, $commission] = $this->structure();
        $user = $this->adminUser(Role::UnitLead);
        $this->assign(DistrictBoardMember::create(['name' => 'Üye', 'user_id' => $user->id]), $commission, BoardPosition::Member);

        $this->assertSame([], $user->managedOrgUnitIds());
    }

    public function test_report_items_are_saved_and_submission_is_stamped(): void
    {
        [, $commission] = $this->structure();
        $report = UnitReport::create(['org_unit_id' => $commission->id, 'period_start' => '2026-10-05', 'status' => ReportStatus::Draft]);
        $report->items()->createMany([['body' => 'Birinci madde', 'sort' => 1], ['body' => 'İkinci madde', 'sort' => 2]]);

        $this->assertNull($report->submitted_at);
        $report->update(['status' => ReportStatus::Submitted]);
        $this->assertNotNull($report->fresh()->submitted_at);
        $this->assertSame(['Birinci madde', 'İkinci madde'], $report->items->pluck('body')->all());

        $this->actingAs($this->adminUser())->get(UnitReportResource::getUrl('edit', ['record' => $report]))->assertOk()->assertSee('Birinci madde');
    }

    public function test_org_pages_open_for_manager(): void
    {
        [, $commission] = $this->structure();
        $person = DistrictBoardMember::create(['name' => 'Kişi']);
        $this->assign($person, $commission, BoardPosition::Head);

        $this->actingAs($this->adminUser(Role::Manager));

        foreach ([
            OrgUnitResource::getUrl(),
            OrgUnitResource::getUrl('edit', ['record' => $commission]),
            \App\Filament\Resources\DistrictBoardMembers\DistrictBoardMemberResource::getUrl(),
            \App\Filament\Resources\DistrictBoardMembers\DistrictBoardMemberResource::getUrl('edit', ['record' => $person]),
            UnitReportResource::getUrl('create'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
