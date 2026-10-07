<?php

namespace App\Models;

use App\Enums\BoardPosition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bir kişinin bir komisyon/birimdeki görev dönemi; bitiş tarihi boşsa görev sürüyordur. */
class OrgAssignment extends Model
{
    protected $fillable = ['person_id', 'org_unit_id', 'position', 'started_on', 'ended_on', 'note'];

    protected function casts(): array
    {
        return ['position' => BoardPosition::class, 'started_on' => 'date', 'ended_on' => 'date'];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(DistrictBoardMember::class, 'person_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q->whereNull('ended_on')->orWhere('ended_on', '>', today()));
    }

    public function isActive(): bool
    {
        return $this->ended_on === null || $this->ended_on->isFuture();
    }

    /** Görevi bitirir; isteğe bağlı olarak aynı görevde yerine başka bir kişiyi başlatır. */
    public function end(\DateTimeInterface|string $on, ?int $replacementPersonId = null): ?self
    {
        $this->update(['ended_on' => $on]);

        if (! $replacementPersonId) {
            return null;
        }

        return static::create([
            'person_id' => $replacementPersonId,
            'org_unit_id' => $this->org_unit_id,
            'position' => $this->position,
            'started_on' => $on,
        ]);
    }
}
