<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * İlçe teşkilatında görev alan kişi. Görevleri OrgAssignment kayıtlarında tutulur;
 * bir panel kullanıcısına bağlanırsa kendi birimini panelden yönetebilir.
 */
class DistrictBoardMember extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrgAssignment::class, 'person_id');
    }

    public function activeAssignments(): HasMany
    {
        return $this->assignments()->active();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(MeetingAttendee::class, 'person_id');
    }

    public function decisions(): BelongsToMany
    {
        return $this->belongsToMany(MeetingDecision::class, 'decision_assignments', 'board_member_id', 'decision_id');
    }
}
