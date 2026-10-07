<?php

namespace App\Jobs;

use App\Enums\CampaignStatus;
use App\Enums\Channel;
use App\Models\Campaign;
use App\Models\Member;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Bus;

/**
 * Kampanyanın alıcı listesini oluşturur ve her alıcı için bir gönderim işi kuyruğa atar.
 */
class SendCampaign implements ShouldQueue
{
    use Queueable;

    public function __construct(public Campaign $campaign) {}

    public function handle(): void
    {
        $campaign = $this->campaign;

        if ($campaign->status !== CampaignStatus::Draft) {
            return;
        }

        $jobs = [];

        $campaign->audienceQuery()->each(function (Member $member) use ($campaign, &$jobs) {
            $recipient = $campaign->recipients()->create([
                'member_id' => $member->id,
                'to' => $campaign->channel === Channel::Sms ? $member->phone : $member->email,
            ]);

            $jobs[] = new SendCampaignMessage($recipient);
        });

        $campaign->update([
            'status' => $jobs ? CampaignStatus::Sending : CampaignStatus::Completed,
            'total' => count($jobs),
            'dispatched_at' => now(),
        ]);

        if (! $jobs) {
            return;
        }

        $campaignId = $campaign->id;

        Bus::batch($jobs)
            ->name("Kampanya #{$campaignId}")
            ->allowFailures()
            ->finally(fn (Batch $batch) => Campaign::whereKey($campaignId)->update(['status' => CampaignStatus::Completed]))
            ->dispatch();
    }
}
