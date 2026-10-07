<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Mail\MeetingReminderMail;
use App\Models\Meeting;
use App\Models\Member;
use App\Services\Sms\SmsProvider;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Toplantı davetlilerine SMS (telefon varsa) veya e-posta ile toplantı bilgisini gönderir. */
class MeetingNotifier
{
    public function __construct(private SmsProvider $sms) {}

    /** Toplantıya bu kadar saat kala hatırlatma gider. */
    public const LEAD_HOURS = 24;

    /**
     * @return array{sent: int, failed: int, skipped: int}
     */
    public function remind(Meeting $meeting): array
    {
        $meeting->loadMissing('unit', 'agendaItems', 'attendees.person');
        $result = ['sent' => 0, 'failed' => 0, 'skipped' => 0];
        $body = $this->message($meeting);

        foreach ($meeting->attendees as $attendee) {
            $person = $attendee->person;

            if (! $person || $attendee->status === AttendanceStatus::Excused || (! $person->phone && ! $person->email)) {
                $result['skipped']++;

                continue;
            }

            try {
                if ($person->phone) {
                    $this->sms->send(Member::normalizePhone($person->phone), $body);
                } else {
                    Mail::to($person->email)->send(new MeetingReminderMail("Toplantı: {$meeting->title}", $body));
                }

                $attendee->update(['notified_at' => now()]);
                $result['sent']++;
            } catch (Throwable $e) {
                report($e);
                $result['failed']++;
            }
        }

        $meeting->update(['reminder_sent_at' => now()]);

        return $result;
    }

    public function message(Meeting $meeting): string
    {
        $lines = [
            "{$meeting->title}".($meeting->unit ? " ({$meeting->unit->name})" : ''),
            'Tarih: '.$meeting->held_at->format('d.m.Y H:i'),
        ];

        if ($meeting->location) {
            $lines[] = "Yer: {$meeting->location}";
        }

        if ($meeting->agendaItems->isNotEmpty()) {
            $lines[] = 'Gündem: '.$meeting->agendaItems->pluck('title')->join('; ');
        }

        return implode("\n", $lines);
    }
}
