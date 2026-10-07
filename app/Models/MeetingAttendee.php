<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingAttendee extends Model
{
    protected $fillable = ['meeting_id', 'person_id', 'status', 'notified_at'];

    protected function casts(): array
    {
        return ['status' => AttendanceStatus::class, 'notified_at' => 'datetime'];
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(DistrictBoardMember::class, 'person_id');
    }
}
