<?php

namespace App\Models;

use App\Enums\CampaignAudience;
use App\Enums\CampaignStatus;
use App\Enums\Channel;
use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'title', 'channel', 'subject', 'body', 'audience', 'member_ids',
        'status', 'total', 'sent', 'failed', 'dispatched_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'channel' => Channel::class,
            'audience' => CampaignAudience::class,
            'status' => CampaignStatus::class,
            'member_ids' => 'array',
            'dispatched_at' => 'datetime',
        ];
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kampanyanın hedef kitlesindeki, ilgili kanala izin vermiş ve iletişim bilgisi olan üyeler.
     */
    public function audienceQuery(): Builder
    {
        $query = Member::query();

        match ($this->audience) {
            CampaignAudience::All => $query->where('status', '!=', MemberStatus::Left),
            CampaignAudience::Active => $query->where('status', MemberStatus::Active),
            CampaignAudience::Debtors => $query->where('status', '!=', MemberStatus::Left)
                ->whereHas('dues', fn (Builder $q) => $q->whereIn('status', DueStatus::unpaid())),
            CampaignAudience::Selected => $query->whereIn('id', $this->member_ids ?? []),
        };

        return $this->channel === Channel::Sms
            ? $query->where('sms_opt_in', true)->whereNotNull('phone')->where('phone', '!=', '')
            : $query->where('email_opt_in', true)->whereNotNull('email')->where('email', '!=', '');
    }
}
