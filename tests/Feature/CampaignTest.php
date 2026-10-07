<?php

namespace Tests\Feature;

use App\Enums\CampaignAudience;
use App\Enums\CampaignStatus;
use App\Enums\Channel;
use App\Enums\MemberStatus;
use App\Jobs\SendCampaign;
use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\Due;
use App\Models\Member;
use App\Services\Sms\SmsException;
use App\Services\Sms\SmsProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CampaignTest extends TestCase
{
    use RefreshDatabase;

    public function test_audience_respects_status_opt_in_and_debt(): void
    {
        $active = Member::factory()->create();
        Member::factory()->create(['sms_opt_in' => false]);
        Member::factory()->create(['status' => MemberStatus::Left]);
        $debtor = Member::factory()->create(['status' => MemberStatus::Passive]);
        Due::factory()->for($debtor)->create();

        $sms = fn (CampaignAudience $audience) => (new Campaign(['channel' => Channel::Sms, 'audience' => $audience]))
            ->audienceQuery()->pluck('id')->all();

        $this->assertEqualsCanonicalizing([$active->id], $sms(CampaignAudience::Active));
        $this->assertEqualsCanonicalizing([$active->id, $debtor->id], $sms(CampaignAudience::All));
        $this->assertEqualsCanonicalizing([$debtor->id], $sms(CampaignAudience::Debtors));
    }

    public function test_email_campaign_is_sent_with_personalized_body(): void
    {
        Mail::fake();
        $member = Member::factory()->create(['first_name' => 'Ayşe']);
        Member::factory()->create(['email' => null]);

        $campaign = Campaign::create([
            'title' => 'Test', 'channel' => Channel::Email, 'subject' => 'Merhaba {ad}',
            'body' => 'Sayın {ad_soyad}', 'audience' => CampaignAudience::Active,
        ]);

        SendCampaign::dispatchSync($campaign);

        $campaign->refresh();
        $this->assertSame(CampaignStatus::Completed, $campaign->status);
        $this->assertSame(1, $campaign->total);
        $this->assertSame(1, $campaign->sent);
        Mail::assertSent(CampaignMail::class, fn (CampaignMail $mail) => $mail->hasTo($member->email)
            && $mail->mailSubject === 'Merhaba Ayşe'
            && str_contains($mail->body, $member->full_name));
    }

    public function test_sms_failures_are_recorded(): void
    {
        $this->app->bind(SmsProvider::class, fn () => new class implements SmsProvider
        {
            public function send(string $to, string $message): void
            {
                throw new SmsException('Kredi yetersiz');
            }
        });

        Member::factory()->count(2)->create();
        $campaign = Campaign::create(['title' => 'SMS', 'channel' => Channel::Sms, 'body' => 'Merhaba {ad}', 'audience' => CampaignAudience::All]);

        SendCampaign::dispatchSync($campaign);

        $campaign->refresh();
        $this->assertSame(2, $campaign->failed);
        $this->assertSame('Kredi yetersiz', $campaign->recipients()->first()->error);
    }
}
