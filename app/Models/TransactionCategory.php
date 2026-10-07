<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransactionCategory extends Model
{
    public const DUES = 'Aidat';

    public const DEBT_PAYMENT = 'Borç Ödemesi';

    protected $fillable = ['name', 'type', 'is_system'];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'is_system' => 'boolean',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /** Sistem kategorisini (aidat, borç ödemesi) bulur, yoksa oluşturur. */
    public static function system(string $name, TransactionType $type): self
    {
        return static::firstOrCreate(['name' => $name, 'type' => $type->value], ['is_system' => true]);
    }
}
