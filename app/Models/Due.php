<?php

namespace App\Models;

use App\Enums\DueStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Due extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['member_id', 'dues_period_id', 'description', 'amount', 'due_date', 'status', 'paid_at'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'status' => DueStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(DuesPeriod::class, 'dues_period_id');
    }

    public function payments(): BelongsToMany
    {
        return $this->belongsToMany(Payment::class)->withPivot('amount');
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->whereIn('status', DueStatus::unpaid());
    }

    public function isPaid(): bool
    {
        return $this->status === DueStatus::Paid;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['amount', 'status', 'due_date'])->logOnlyDirty();
    }
}
