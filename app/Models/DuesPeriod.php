<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DuesPeriod extends Model
{
    protected $fillable = ['name', 'year', 'month', 'amount', 'due_date'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function dues(): HasMany
    {
        return $this->hasMany(Due::class);
    }
}
