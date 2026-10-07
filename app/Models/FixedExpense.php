<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/** Her ay tekrarlayan sabit gider tanımı (kira, elektrik, su, doğalgaz…). */
class FixedExpense extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name', 'transaction_category_id', 'payee', 'expected_amount',
        'due_day', 'remind_days_before', 'is_active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'expected_amount' => 'decimal:2',
            'due_day' => 'integer',
            'remind_days_before' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TransactionCategory::class, 'transaction_category_id');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(FixedExpenseEntry::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'expected_amount', 'due_day', 'is_active'])->logOnlyDirty();
    }
}
