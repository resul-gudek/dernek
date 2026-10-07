<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Bir sabit giderin belirli bir aya ait ödeme kaydı. */
class FixedExpenseEntry extends Model
{
    protected $fillable = [
        'fixed_expense_id', 'period', 'due_date', 'amount', 'paid_at',
        'transaction_id', 'reminder_sent_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'period' => 'date',
            'due_date' => 'date',
            'amount' => 'decimal:2',
            'paid_at' => 'date',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(FixedExpense::class, 'fixed_expense_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->whereNull('paid_at');
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isPaid() && $this->due_date->lt(today());
    }

    /** Girilmişse gerçek tutar, değilse sabit giderin beklenen tutarı. */
    public function expectedAmount(): ?string
    {
        return $this->amount ?? $this->expense?->expected_amount;
    }

    public function title(): string
    {
        return $this->expense->name.' — '.$this->period->translatedFormat('F Y');
    }
}
