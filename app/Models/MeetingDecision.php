<?php

namespace App\Models;

use App\Enums\DecisionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Toplantıda alınan karar; bir veya birden fazla ilçe yönetimi üyesine görev olarak atanır. */
class MeetingDecision extends Model
{
    protected $fillable = ['meeting_id', 'agenda_item_id', 'description', 'due_date', 'status', 'sort'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'status' => DecisionStatus::class];
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function agendaItem(): BelongsTo
    {
        return $this->belongsTo(MeetingAgendaItem::class);
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(DistrictBoardMember::class, 'decision_assignments', 'decision_id', 'board_member_id');
    }
}
