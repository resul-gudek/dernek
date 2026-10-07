<?php

namespace App\Jobs;

use App\Enums\Channel;
use App\Mail\CampaignMail;
use App\Models\CampaignRecipient;
use App\Services\MessageRenderer;
use App\Services\Sms\SmsProvider;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendCampaignMessage implements ShouldQueue
{
    use Batchable, Queueable;

    public function __construct(public CampaignRecipient $recipient) {}

    public function handle(MessageRenderer $renderer, SmsProvider $sms): void
    {
        $recipient = $this->recipient->loadMissing('campaign', 'member');
        $campaign = $recipient->campaign;

        if ($recipient->status !== 'pending' || ! $recipient->member) {
            return;
        }

        try {
            $body = $renderer->render($campaign->body, $recipient->member);

            if ($campaign->channel === Channel::Sms) {
                $sms->send($recipient->to, $body);
            } else {
                $subject = $renderer->render((string) $campaign->subject, $recipient->member);
                Mail::to($recipient->to)->send(new CampaignMail($subject, $body));
            }

            $recipient->update(['status' => 'sent', 'sent_at' => now()]);
            $campaign->increment('sent');
        } catch (Throwable $e) {
            $recipient->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 250)]);
            $campaign->increment('failed');
            report($e);
        }
    }
}
