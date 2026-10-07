<?php

namespace App\Models;

use App\Enums\StudentGroupType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Lise komisyonunun karavan grupları ve ortaokul komisyonunun kâşif grupları. */
class StudentGroup extends Model
{
    protected $fillable = ['type', 'name'];

    protected function casts(): array
    {
        return ['type' => StudentGroupType::class];
    }

    public function students(): HasMany
    {
        return $this->hasMany(GroupStudent::class);
    }
}
