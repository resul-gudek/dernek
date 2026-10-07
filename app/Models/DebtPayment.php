<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DebtPayment extends Model
{
    protected $fillable = ['debt_id', 'amount', 'try_amount', 'paid_at', 'notes', 'created_by'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:3', 'try_amount' => 'decimal:2', 'paid_at' => 'date'];
    }

    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}
