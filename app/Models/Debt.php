<?php

namespace App\Models;

use App\Enums\DebtUnit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Debt extends Model
{
    use LogsActivity;

    protected $attributes = ['unit' => 'try'];

    protected $fillable = ['creditor', 'description', 'amount', 'unit', 'incurred_at', 'due_date', 'notes', 'created_by'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:3',
            'unit' => DebtUnit::class,
            'incurred_at' => 'date',
            'due_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (Debt $debt) => $debt->created_by ??= auth()->id());
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Kalan borç; sorguda `withSum('payments as paid_total', 'amount')` yüklüyse ek sorgu atmaz. */
    public function remaining(): Attribute
    {
        return Attribute::get(function () {
            $paid = $this->paid_total ?? $this->payments()->sum('amount');

            return max(0, round((float) $this->amount - (float) $paid, 3));
        });
    }

    public function format(float|int|string|null $amount): string
    {
        return ($this->unit ?? DebtUnit::Try)->format($amount);
    }

    public function isPaidOff(): bool
    {
        return $this->remaining <= 0;
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereRaw('amount > coalesce((select sum(amount) from debt_payments where debt_payments.debt_id = debts.id), 0)');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['creditor', 'amount', 'due_date'])->logOnlyDirty();
    }
}
