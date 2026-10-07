<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Transaction extends Model
{
    use LogsActivity;

    protected $fillable = [
        'type', 'transaction_category_id', 'date', 'amount', 'description',
        'handed_by', 'received_by', 'payment_id', 'debt_payment_id', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (Transaction $t) => $t->created_by ??= auth()->id());
        static::saving(fn (Transaction $t) => $t->updated_by = auth()->id() ?? $t->updated_by);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TransactionCategory::class, 'transaction_category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Aidat / borç ödemesinden otomatik oluşan kayıtlar elle değiştirilmez. */
    public function isAutomatic(): bool
    {
        return $this->payment_id !== null || $this->debt_payment_id !== null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['type', 'date', 'amount', 'description'])->logOnlyDirty();
    }
}
