<?php

namespace App\Models;

use App\Enums\Commission;
use Illuminate\Database\Eloquent\Model;

/** Lise / ortaokul / üniversite komisyonlarına kayıtlı kişiler (dernek üyesi olmaları gerekmez). */
class CommissionMember extends Model
{
    protected $fillable = ['commission', 'name', 'phone', 'school', 'grade'];

    protected function casts(): array
    {
        return ['commission' => Commission::class];
    }
}
