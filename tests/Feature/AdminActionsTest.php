<?php

namespace Tests\Feature;

use App\Enums\CampaignStatus;
use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Filament\Pages\Settings\ManagePaytr;
use App\Filament\Resources\Campaigns\Pages\CreateCampaign;
use App\Filament\Resources\Campaigns\Pages\ViewCampaign;
use App\Filament\Resources\Dues\Pages\ManageDues;
use App\Filament\Resources\DuesPeriods\Pages\ManageDuesPeriods;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\Due;
use App\Models\DuesPeriod;
use App\Models\Member;
use App\Notifications\MemberResetPassword;
use App\Settings\PaytrSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminActionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs($this->adminUser());
    }

    public function test_create_member_without_national_id(): void
    {
        Livewire::test(CreateMember::class)
            ->fillForm(['first_name' => 'Ali', 'last_name' => 'Kaya', 'status' => MemberStatus::Active, 'monthly_dues_amount' => 150])
            ->call('create')
            ->assertHasNoFormErrors();

        $member = Member::where('first_name', 'Ali')->firstOrFail();
        $this->assertNull($member->national_id);
        $this->assertTrue($member->dues_tracking);
        $this->assertEquals(150, $member->monthly_dues_amount);
    }

    public function test_approving_candidate_activates_and_invites(): void
    {
        Notification::fake();
        $candidate = Member::factory()->create(['status' => MemberStatus::Candidate, 'joined_at' => null]);

        Livewire::test(ListMembers::class)->callTableAction('approve', $candidate);

        $candidate->refresh();
        $this->assertSame(MemberStatus::Active, $candidate->status);
        $this->assertNotNull($candidate->joined_at);
        Notification::assertSentTo($candidate, MemberResetPassword::class);
    }

    public function test_period_generation_and_bulk_cash_payment(): void
    {
        Member::factory()->count(2)->create();
        $period = DuesPeriod::create(['name' => '2026', 'year' => 2026, 'amount' => 400, 'due_date' => now()->addMonth()]);

        Livewire::test(ManageDuesPeriods::class)->callTableAction('generate', $period);
        $this->assertSame(2, Due::count());

        Livewire::test(ManageDues::class)
            ->callTableBulkAction('recordPayment', Due::all(), data: ['method' => 'cash', 'reference' => 'MKB-9']);

        $this->assertSame(2, Due::where('status', DueStatus::Paid)->count());
        $this->assertSame(2, DB::table('payments')->where('reference', 'MKB-9')->count());
    }

    public function test_campaign_can_be_created_and_sent(): void
    {
        Mail::fake();
        Member::factory()->count(3)->create();

        Livewire::test(CreateCampaign::class)
            ->fillForm([
                'title' => 'Genel kurul', 'channel' => 'email', 'subject' => 'Davet',
                'body' => 'Sayın {ad_soyad}', 'audience' => 'active',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $campaign = Campaign::sole();
        $this->assertSame(CampaignStatus::Draft, $campaign->status);

        Livewire::test(ViewCampaign::class, ['record' => $campaign->getRouteKey()])->callAction('send');

        $campaign->refresh();
        $this->assertSame(CampaignStatus::Completed, $campaign->status);
        $this->assertSame(3, $campaign->sent);
        Mail::assertSent(CampaignMail::class, 3);
    }

    public function test_paytr_settings_are_saved_encrypted(): void
    {
        Livewire::test(ManagePaytr::class)
            ->fillForm(['enabled' => true, 'test_mode' => true, 'merchant_id' => '999', 'merchant_key' => 'gizli-key', 'merchant_salt' => 'gizli-salt', 'max_installment' => 0])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(app(PaytrSettings::class)->isConfigured());
        $raw = DB::table('settings')->where('group', 'paytr')->where('name', 'merchant_key')->value('payload');
        $this->assertStringNotContainsString('gizli-key', $raw);
    }
}
