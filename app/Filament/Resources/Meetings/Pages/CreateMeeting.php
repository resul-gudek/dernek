<?php

namespace App\Filament\Resources\Meetings\Pages;

use App\Filament\Resources\Meetings\MeetingResource;
use App\Models\Meeting;
use Filament\Resources\Pages\CreateRecord;

class CreateMeeting extends CreateRecord
{
    protected static string $resource = MeetingResource::class;

    /** "Haftalık tekrar" seçildiyse aynı gün/saatte sonraki haftalar için aynı davetlilerle birer toplantı daha oluşturur. */
    protected function afterCreate(): void
    {
        /** @var Meeting $meeting */
        $meeting = $this->record;
        $weeks = (int) ($this->data['repeat_weeks'] ?? 0);
        $attendeeIds = $meeting->attendees()->pluck('person_id');

        for ($i = 1; $i <= $weeks; $i++) {
            $copy = $meeting->replicate(['reminder_sent_at']);
            $copy->held_at = $meeting->held_at->addWeeks($i);
            $copy->save();

            foreach ($attendeeIds as $personId) {
                $copy->attendees()->create(['person_id' => $personId]);
            }
        }
    }
}
