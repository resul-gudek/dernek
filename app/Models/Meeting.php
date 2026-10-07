<?php

namespace App\Models;

use App\Enums\BoardPosition;
use App\Enums\MeetingStatus;
use App\Enums\OrgLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meeting extends Model
{
    protected $fillable = ['org_unit_id', 'title', 'held_at', 'location', 'status', 'reminder_sent_at'];

    protected function casts(): array
    {
        return ['held_at' => 'datetime', 'status' => MeetingStatus::class, 'reminder_sent_at' => 'datetime'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id');
    }

    public function agendaItems(): HasMany
    {
        return $this->hasMany(MeetingAgendaItem::class)->orderBy('sort');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(MeetingDecision::class)->orderBy('sort');
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(MeetingAttendee::class);
    }

    /**
     * Toplantıya çağrılması gereken kişiler: birimin güncel görevlileri;
     * başkanlık toplantısında ayrıca komisyonların güncel başkanları.
     *
     * @return list<int>
     */
    public static function defaultInviteeIds(OrgUnit $unit): array
    {
        $query = OrgAssignment::active();

        if ($unit->level === OrgLevel::Root) {
            $query->where(fn ($q) => $q
                ->where('org_unit_id', $unit->id)
                ->orWhere(fn ($q) => $q->where('position', BoardPosition::Head)
                    ->whereIn('org_unit_id', $unit->children()->pluck('id'))));
        } else {
            $query->where('org_unit_id', $unit->id);
        }

        return $query->pluck('person_id')->unique()->values()->all();
    }

    /** Eksik davetlileri ekler (var olanlara dokunmaz); eklenen sayıyı döndürür. */
    public function inviteDefaultMembers(): int
    {
        if (! $this->unit) {
            return 0;
        }

        $existing = $this->attendees()->pluck('person_id')->all();
        $missing = array_diff(static::defaultInviteeIds($this->unit), $existing);

        foreach ($missing as $personId) {
            $this->attendees()->create(['person_id' => $personId]);
        }

        return count($missing);
    }
}
